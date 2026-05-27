<?php
if (!defined('init_pages'))
{
	exit;
}

$teleporterFormModern = !empty($teleporterFormModern);
$teleporterRealmId = isset($teleporterRealmId) ? (int)$teleporterRealmId : 0;
?>
<div class="complete-tele-form<?php echo $teleporterFormModern ? ' wc-teleporter-form' : ' active-tele-form'; ?>" style="display:none;<?php echo $teleporterFormModern ? '' : ' margin:6px 0 0 0;'; ?>" align="left">

	<form action="<?php echo $config['BaseURL']; ?>/execute.php?take=teleport" method="post" onsubmit="return OnTeleportSubmit(this);">
		<?php
		$CORE->load_ServerModule('character');
		$chars = new server_Character();

		if ($chars->setRealm($teleporterRealmId))
		{
			if ($res = $chars->getAccountCharacters())
			{
				$selectOptions = '';

				while ($arr = $res->fetch())
				{
					$ClassSimple = str_replace(' ', '', strtolower($chars->getClassString($arr['class'])));
					$iconUrl = 'http://wow.zamimg.com/images/wow/icons/medium/class_' . $ClassSimple . '.jpg';
					$gender = ($arr['gender'] == 0 ? 'Male' : 'Female');

					echo '
					<div id="character-option-', (int)$arr['guid'], '" style="display:none;">
						<div class="character-holder">
							<div class="s-class-icon ', htmlspecialchars($ClassSimple, ENT_QUOTES, 'UTF-8'), '" style="background-image:url(', htmlspecialchars($iconUrl, ENT_QUOTES, 'UTF-8'), ');"></div>
							<p>', htmlspecialchars($arr['name'], ENT_QUOTES, 'UTF-8'), '</p>
							<span>Level ', (int)$arr['level'], ' ', htmlspecialchars($chars->getRaceString($arr['race']), ENT_QUOTES, 'UTF-8'), ' ', $gender, '</span>
						</div>
					</div>';

					$selectOptions .= '<option value="' . htmlspecialchars($arr['name'], ENT_QUOTES, 'UTF-8') . '" getHtmlFrom="#character-option-' . (int)$arr['guid'] . '"></option>';
					unset($ClassSimple);
				}
				unset($arr);

				$selectLabel = $teleporterFormModern
					? __('teleporter.select_character')
					: 'Select character';

				echo '
				<div id="select-charcater-selected" style="display:none;">
					<p class="select-charcater-selected">' . htmlspecialchars($selectLabel, ENT_QUOTES, 'UTF-8') . '</p>
				</div>';

				if ($teleporterFormModern)
				{
					echo '
					<div class="wc-teleporter-form__inner">
						<label class="wc-teleporter-form__label" for="character-select">' . htmlspecialchars(__('teleporter.select_character'), ENT_QUOTES, 'UTF-8') . '</label>
						<div class="wc-teleporter-form__select-wrap select-charcater-s">
							<select styled="true" id="character-select" name="character" onchange="return OnCharacterSelect(this);">
								<option selected="selected" disabled="disabled" getHtmlFrom="#select-charcater-selected"></option>
								' . $selectOptions . '
							</select>
						</div>
						<div class="wc-teleporter-form__actions">
							<button class="wc-teleporter-btn" type="submit">' . htmlspecialchars(__('teleporter.submit'), ENT_QUOTES, 'UTF-8') . '</button>
							<p class="wc-teleporter-form__hint">' . htmlspecialchars(__('teleporter.submit_hint'), ENT_QUOTES, 'UTF-8') . '</p>
						</div>
					</div>';
				}
				else
				{
					echo '
					<div style="display:inline-block; margin: 0 10px 0 4px;">
						<select styled="true" id="character-select" name="character" onchange="return OnCharacterSelect(this);">
							<option selected="selected" disabled="disabled" getHtmlFrom="#select-charcater-selected"></option>
							' . $selectOptions . '
						</select>
					</div>
					<input type="submit" value="teleport"/>';
				}

				unset($selectOptions, $selectLabel);
			}
			else
			{
				$emptyMsg = $teleporterFormModern ? __('teleporter.no_characters') : 'There are no characters.';
				echo '<p class="' . ($teleporterFormModern ? 'wc-teleporter-empty' : 'there-are-no-chars') . '">' . htmlspecialchars($emptyMsg, ENT_QUOTES, 'UTF-8') . '</p>';
			}
			unset($res);
		}
		else
		{
			$errMsg = $teleporterFormModern ? __('teleporter.load_error') : 'Error: Failed to load your characters.';
			echo '<p class="' . ($teleporterFormModern ? 'wc-teleporter-empty' : 'there-are-no-chars') . '">' . htmlspecialchars($errMsg, ENT_QUOTES, 'UTF-8') . '</p>';
		}

		unset($chars);
		?>
	</form>

</div>
