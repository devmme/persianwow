<?php
if (!defined('init_engine'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

class PaymentOrders
{
	public static function create($accountId, $gateway, $coins, $amount, $currency = 'USD')
	{
		global $DB, $CORE;

		$time = $CORE->getTime();
		$status = PAYMENT_ORDER_PENDING;

		$insert = $DB->prepare("INSERT INTO `payment_orders`
			(`account`, `gateway`, `coins`, `amount`, `currency`, `status`, `created_at`)
			VALUES (:account, :gateway, :coins, :amount, :currency, :status, :created_at);");
		$insert->bindParam(':account', $accountId, PDO::PARAM_INT);
		$insert->bindParam(':gateway', $gateway, PDO::PARAM_STR);
		$insert->bindParam(':coins', $coins, PDO::PARAM_INT);
		$insert->bindParam(':amount', $amount);
		$insert->bindParam(':currency', $currency, PDO::PARAM_STR);
		$insert->bindParam(':status', $status, PDO::PARAM_INT);
		$insert->bindParam(':created_at', $time, PDO::PARAM_STR);
		$insert->execute();

		return (int)$DB->lastInsertId();
	}

	public static function setAuthority($orderId, $authority)
	{
		global $DB;

		$update = $DB->prepare("UPDATE `payment_orders` SET `authority` = :authority WHERE `id` = :id AND `status` = :status LIMIT 1;");
		$status = PAYMENT_ORDER_PENDING;
		$update->bindParam(':authority', $authority, PDO::PARAM_STR);
		$update->bindParam(':id', $orderId, PDO::PARAM_INT);
		$update->bindParam(':status', $status, PDO::PARAM_INT);
		$update->execute();

		return $update->rowCount() > 0;
	}

	public static function getById($orderId)
	{
		global $DB;

		$select = $DB->prepare("SELECT * FROM `payment_orders` WHERE `id` = :id LIMIT 1;");
		$select->bindParam(':id', $orderId, PDO::PARAM_INT);
		$select->execute();

		return $select->fetch(PDO::FETCH_ASSOC);
	}

	public static function getByAuthority($authority)
	{
		global $DB;

		$select = $DB->prepare("SELECT * FROM `payment_orders` WHERE `authority` = :authority LIMIT 1;");
		$select->bindParam(':authority', $authority, PDO::PARAM_STR);
		$select->execute();

		return $select->fetch(PDO::FETCH_ASSOC);
	}

	public static function markCompleted($orderId, $refId = null)
	{
		global $DB, $CORE;

		$time = $CORE->getTime();
		$status = PAYMENT_ORDER_COMPLETED;

		$update = $DB->prepare("UPDATE `payment_orders`
			SET `status` = :status, `ref_id` = :ref_id, `completed_at` = :completed_at
			WHERE `id` = :id AND `status` = :pending LIMIT 1;");
		$pending = PAYMENT_ORDER_PENDING;
		$update->bindParam(':status', $status, PDO::PARAM_INT);
		$update->bindParam(':ref_id', $refId, PDO::PARAM_STR);
		$update->bindParam(':completed_at', $time, PDO::PARAM_STR);
		$update->bindParam(':id', $orderId, PDO::PARAM_INT);
		$update->bindParam(':pending', $pending, PDO::PARAM_INT);
		$update->execute();

		return $update->rowCount() > 0;
	}

	public static function markFailed($orderId)
	{
		global $DB;

		$status = PAYMENT_ORDER_FAILED;

		$update = $DB->prepare("UPDATE `payment_orders` SET `status` = :status WHERE `id` = :id AND `status` = :pending LIMIT 1;");
		$pending = PAYMENT_ORDER_PENDING;
		$update->bindParam(':status', $status, PDO::PARAM_INT);
		$update->bindParam(':id', $orderId, PDO::PARAM_INT);
		$update->bindParam(':pending', $pending, PDO::PARAM_INT);
		$update->execute();

		return $update->rowCount() > 0;
	}

	public static function isCompleted($orderId)
	{
		$order = self::getById($orderId);

		return ($order && (int)$order['status'] === PAYMENT_ORDER_COMPLETED);
	}

	public static function completeAndCredit($order, $refId = null)
	{
		global $CORE;

		if (!$order || (int)$order['status'] !== PAYMENT_ORDER_PENDING)
		{
			return false;
		}

		if (!PaymentOrders::markCompleted($order['id'], $refId))
		{
			return false;
		}

		$CORE->load_CoreModule('accounts.finances');
		$CORE->load_CoreModule('transaction.logging');

		$finance = new AccountFinances();
		$finance->SetAccount((int)$order['account']);
		$finance->SetCurrency(CURRENCY_GOLD);
		$finance->SetAmount((int)$order['coins']);

		$reward = $finance->Reward('Purchased Gold Coins via ' . $order['gateway'], CA_SOURCE_TYPE_PURCHASE);

		$Logs = new TransactionLogging_Iranian($order['gateway']);
		$Logs->SetVariables(array(
			'account' => (int)$order['account'],
			'order_id' => (int)$order['id'],
			'amount' => $order['amount'],
			'ref_id' => $refId,
		));

		if ($reward)
		{
			$Logs->SetLogType(TRANSACTION_LOG_TYPE_NORMAL);
			$Logs->append('Payment verified and coins credited.');
		}
		else
		{
			$Logs->SetLogType(TRANSACTION_LOG_TYPE_URGENT);
			$Logs->append('Payment verified but crediting failed: ' . $reward);
		}

		$Logs->save();

		return (bool)$reward;
	}
}
