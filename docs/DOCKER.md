# Docker

Copy `.env.example` to `.env`, run `docker compose up -d --build`, then `bash scripts/bootstrap.sh`. Source folders are bind-mounted while WordPress and MariaDB data use named volumes. Mail is captured by Mailpit. Local credentials and the MU plugin are development-only. Use `docker compose down -v` to destroy local data.
