#!/bin/sh
set -eu
umask 077
cd "$(dirname "$0")/.."
[ ! -e .env.deploy ] || { echo ".env.deploy already exists; refusing to replace secrets." >&2; exit 1; }
printf "Public domain (DNS must point to the server): "
read -r domain
printf "Administrator email: "
read -r email
case "$domain" in *[!a-zA-Z0-9.-]*|'') echo "Invalid domain"; exit 1;; esac
case "$email" in *[!a-zA-Z0-9@._+-]*|'') echo "Invalid email"; exit 1;; esac
command -v openssl >/dev/null
(
printf 'NAMSPE_DOMAIN=%s\nNAMSPE_ADMIN_EMAIL=%s\n' "$domain" "$email"
printf 'APP_KEY=base64:%s\n' "$(openssl rand -base64 32)"
printf 'MYSQL_PASSWORD=%s\n' "$(openssl rand -hex 32)"
printf 'MYSQL_ROOT_PASSWORD=%s\n' "$(openssl rand -hex 32)"
printf 'NAMSPE_ADMIN_PASSWORD=%s\n' "$(openssl rand -hex 24)"
) > .env.deploy
echo "Secrets created in .env.deploy (private). Keep a secure backup. Use the generated admin password from this file."
echo "Run: docker compose --env-file .env.deploy up -d --build"
