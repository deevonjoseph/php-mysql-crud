#!/usr/bin/env bash
# ---------------------------------------------------------------------------
# Container entrypoint.
#
# Managed platforms (Render, Railway, Fly.io, …) inject a $PORT environment
# variable and expect the process to listen on it. Apache hard-codes port 80,
# so we rewrite its config to the requested port before starting it.
# Locally (docker-compose) $PORT is unset and we fall back to 80.
# ---------------------------------------------------------------------------
set -euo pipefail

PORT="${PORT:-80}"

sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
