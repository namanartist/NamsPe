# Full-stack deployment on a Docker VPS

This is an alternative to the Render setup-only service, not a change to its hosting plan. Requires a Linux VPS with Docker Compose v2, OpenSSL, sufficient resources, DNS pointed to the VPS and inbound ports 80/443. No database port is exposed publicly.

1. Clone this repository on the VPS.
2. Run `sh deploy/init-secrets.sh` and enter your domain and administrator email. It generates private random secrets locally; do not send or commit them.
3. Run `docker compose --env-file .env.deploy config --quiet`.
4. Run `docker compose --env-file .env.deploy up -d --build`.
5. Check `docker compose --env-file .env.deploy ps` and inspect logs for migration and worker errors.
6. Sign in using the administrator details stored in the private .env.deploy file. Configure an approved payment provider and test sandbox transactions before accepting funds.

The composition includes persistent MySQL 8 and app storage, Caddy automatic TLS, a web container, queue worker and scheduler. The existing Laravel installation guard and authorization are retained. Back up the database, uploads and encryption key separately; never run `docker compose down -v` on a live system. Review subnet conflicts and server security before release. AutoPay remains test-only. This composition is authored but has not been executed against a VPS in this session.
