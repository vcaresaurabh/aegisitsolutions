#!/usr/bin/env bash
# ============================================================
# Aegis It Solutions — deploy helper
# RUN THIS FROM A MACHINE THAT CAN REACH THE HOST
# (the cloud dev environment is firewalled from it).
# Usage:  ./deploy.sh            # rsync over SSH (recommended)
#         ./deploy.sh ftp        # FTP mirror via lftp
# ============================================================
set -euo pipefail

HOST="82.197.83.179"
SSH_PORT="65002"
FTP_PORT="21"
USER="u601215983"
PASS="${DEPLOY_PASS:?Set DEPLOY_PASS env var with your SSH/FTP password}"   # never hard-code secrets
LOCAL="$(cd "$(dirname "${BASH_SOURCE[0]}")/public_html" && pwd)"
REMOTE="public_html"                    # relative to the SSH/FTP home

MODE="${1:-ssh}"

if [[ "$MODE" == "ssh" ]]; then
  command -v sshpass >/dev/null || { echo "Install sshpass (or remove sshpass and enter the password)."; exit 1; }
  echo "→ rsync ${LOCAL}/ → ${USER}@${HOST}:~/${REMOTE}/ (config.php preserved)"
  sshpass -p "$PASS" rsync -avz --delete \
    --exclude 'config/config.php' \
    --exclude 'dev-router.php' \
    --exclude '.DS_Store' \
    -e "ssh -p ${SSH_PORT} -o StrictHostKeyChecking=no" \
    "${LOCAL}/" "${USER}@${HOST}:~/${REMOTE}/"
  echo "✓ rsync done"

elif [[ "$MODE" == "ftp" ]]; then
  command -v lftp >/dev/null || { echo "Install lftp first (sudo apt install lftp / brew install lftp)."; exit 1; }
  echo "→ lftp mirror ${LOCAL} → ftp://${HOST}/${REMOTE} (config.php preserved)"
  lftp -u "${USER},${PASS}" -p "${FTP_PORT}" "ftp://${HOST}" <<EOF
set ftp:ssl-allow true
set ssl:verify-certificate no
mirror -R --delete --verbose \
  --exclude config/config.php \
  --exclude dev-router.php \
  "${LOCAL}" "${REMOTE}"
bye
EOF
  echo "✓ ftp mirror done"
else
  echo "Unknown mode: $MODE (use 'ssh' or 'ftp')"; exit 1
fi

echo
echo "Now verify:  curl -sI https://aegisitsolutions.org/"
