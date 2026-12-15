#!/usr/bin/env bash
set -euo pipefail

source_db="${1:-database/database.sqlite}"
test_db="${2:-/tmp/portalmu-restore-test.sqlite}"

cp "$source_db" "$test_db"
php -r '$pdo = new PDO("sqlite:".$argv[1]); echo $pdo->query("PRAGMA integrity_check;")->fetchColumn(), PHP_EOL;' "$test_db"
