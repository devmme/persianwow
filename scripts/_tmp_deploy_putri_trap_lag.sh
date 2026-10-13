#!/bin/bash
# Fix Putricide trap insect overspawn lag (hallway cockroaches).
set -euo pipefail
ROOT=/root/Wowserver
CUSTOM=$ROOT/custom-server
ICC=$CUSTOM/src/server/scripts/Northrend/IcecrownCitadel

sed -i 's/\r$//' /tmp/_icecrown_citadel.cpp /tmp/_icecrown_citadel.h
cp -f /tmp/_icecrown_citadel.cpp "$ICC/icecrown_citadel.cpp"
cp -f /tmp/_icecrown_citadel.h "$ICC/icecrown_citadel.h"
sed -i 's/\r$//' "$ICC/icecrown_citadel.cpp" "$ICC/icecrown_citadel.h"

echo '=== sanity grep ==='
grep -n 'MAX_INSECTS_ALIVE\|SpawnInsectWave\|AliveInsectCount\|INSECT_LIFETIME\|EngagePlayerInHall\|TEMPSUMMON_TIMED_DESPAWN' \
  "$ICC/icecrown_citadel.cpp" "$ICC/icecrown_citadel.h" | head -40

if ! grep -q 'MAX_INSECTS_ALIVE' "$ICC/icecrown_citadel.h"; then
  echo 'ERROR: patch markers missing'
  exit 1
fi

echo '=== build ac-world ==='
cd "$ROOT"
docker-compose build ac-world

echo '=== announce + recreate ==='
if docker ps --format '{{.Names}}' | grep -qx ac-world; then
  if [[ -f /tmp/announce-restart.sh ]]; then
    bash /tmp/announce-restart.sh "Putricide trap lag fix"
  elif [[ -f /root/doctorwow/scripts/announce-restart.sh ]]; then
    bash /root/doctorwow/scripts/announce-restart.sh "Putricide trap lag fix"
  else
    echo 'ERROR: announce-restart.sh missing — refusing silent restart'
    exit 1
  fi
  docker-compose up -d --no-deps --force-recreate ac-world
else
  docker-compose up -d --no-deps ac-world
fi

echo '=== wait ready ==='
for i in $(seq 1 90); do
  if docker logs ac-world --tail 40 2>&1 | sed 's/\x1b\[[0-9;]*m//g' | grep -qE 'World initialized|AzerothCore ready'; then
    echo "ready after ~$((i*5))s"
    break
  fi
  sleep 5
done
docker logs ac-world --tail 25 2>&1 | sed 's/\x1b\[[0-9;]*m//g'
echo DONE
