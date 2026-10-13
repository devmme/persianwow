#!/bin/bash
# Post an in-game 60s restart countdown (every 20s), then wait. Exit 0 only if
# players were notified (or world is already down). Call BEFORE any ac-world
# recreate/restart/stop.
set -euo pipefail

REASON="${*:-maintenance}"
REASON="${REASON//$'\n'/ }"

TOTAL_SECS=60
STEP_SECS=20

if ! docker ps --format '{{.Names}}' | grep -qx 'ac-world'; then
  echo "ac-world is not running; skip announce"
  exit 0
fi

REALM_PHP="${REALM_PHP:-/var/www/warcry/configuration/realms.custom.php}"
SOAP_URL="${SOAP_URL:-http://127.0.0.1:7878/}"

read_soap() {
  python3 - "$REALM_PHP" <<'PY'
import re, sys
path = sys.argv[1]
text = open(path, encoding="utf-8", errors="replace").read()
def grab(key):
    m = re.search(r"['\"]" + key + r"['\"]\s*=>\s*['\"]([^'\"]*)['\"]", text)
    return m.group(1) if m else ""
user, pw = grab("soap_user"), grab("soap_pass")
if not user or not pw:
    sys.exit(2)
print(user)
print(pw)
PY
}

soap_cmd() {
  local cmd="$1"
  python3 - "$SOAP_URL" "$SOAP_USER" "$SOAP_PASS" "$cmd" <<'PY'
import sys, urllib.request, base64
url, user, password, command = sys.argv[1:5]
body = (
    '<?xml version="1.0" encoding="utf-8"?>'
    '<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ns1="urn:AC">'
    '<SOAP-ENV:Body><ns1:executeCommand><command>'
    + command.replace("&", "&amp;").replace("<", "&lt;").replace(">", "&gt;")
    + '</command></ns1:executeCommand></SOAP-ENV:Body></SOAP-ENV:Envelope>'
).encode()
req = urllib.request.Request(url, data=body, method="POST")
req.add_header("Content-Type", "text/xml; charset=utf-8")
tok = base64.b64encode(f"{user}:{password}".encode()).decode()
req.add_header("Authorization", "Basic " + tok)
try:
    with urllib.request.urlopen(req, timeout=8) as resp:
        data = resp.read().decode("utf-8", "replace")
        if "SOAP-ENV:Fault" in data or "faultstring" in data:
            sys.stderr.write(data + "\n")
            sys.exit(1)
        sys.exit(0)
except Exception as e:
    sys.stderr.write(str(e) + "\n")
    sys.exit(1)
PY
}

announce_once() {
  local msg="$1"
  local ok=0
  for raw in "announce ${msg}" ".announce ${msg}" "notify ${msg}" ".notify ${msg}"; do
    if soap_cmd "$raw"; then
      echo "sent: $raw"
      ok=1
    fi
  done
  return $((1 - ok))
}

soap_up_check() {
  python3 - <<'PY'
import socket, sys
s = socket.socket()
s.settimeout(2)
try:
    s.connect(("127.0.0.1", 7878))
except Exception:
    sys.exit(1)
finally:
    s.close()
sys.exit(0)
PY
}

if [[ ! -f "$REALM_PHP" ]]; then
  echo "missing $REALM_PHP (SOAP login)" >&2
  exit 1
fi

mapfile -t SOAP_CREDS < <(read_soap) || true
if [[ ${#SOAP_CREDS[@]} -lt 2 ]]; then
  echo "could not read soap_user / soap_pass from $REALM_PHP" >&2
  exit 1
fi
SOAP_USER="${SOAP_CREDS[0]}"
SOAP_PASS="${SOAP_CREDS[1]}"

# Probe SOAP with the first tick before starting the countdown.
PROBE_MSG="Server restart in ${TOTAL_SECS} seconds due to ${REASON}."
if ! announce_once "$PROBE_MSG"; then
  if soap_up_check; then
    echo "SOAP is up but announce failed. Check SOAPCMS login / GM level. Do not restart." >&2
    exit 1
  fi
  if grep -qE '^SOAP\.Enabled *= *1' /root/Wowserver/data/worldserver.conf 2>/dev/null; then
    echo "SOAP not listening yet (config enabled; world still old). One-time bring-up wait ${TOTAL_SECS}s, then restart is allowed."
    sleep "$TOTAL_SECS"
    echo "announce done"
    exit 0
  fi
  echo "SOAP announce failed. Set SOAP.Enabled = 1 in /root/Wowserver/data/worldserver.conf and retry." >&2
  exit 1
fi

# Countdown: already announced TOTAL_SECS. Then every STEP_SECS until 0.
# e.g. 60 announced → wait 20 → announce 40 → wait 20 → announce 20 → wait 20 → done.
remaining=$((TOTAL_SECS - STEP_SECS))
while [[ "$remaining" -gt 0 ]]; do
  echo "Waiting ${STEP_SECS}s (next warning at ${remaining}s)..."
  sleep "$STEP_SECS"
  MSG="Server restart in ${remaining} seconds due to ${REASON}."
  announce_once "$MSG" || echo "WARN: tick at ${remaining}s failed (continuing countdown)" >&2
  remaining=$((remaining - STEP_SECS))
done

echo "Waiting final ${STEP_SECS}s before restart..."
sleep "$STEP_SECS"
echo "announce done"
