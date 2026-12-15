#!/usr/bin/env bash
set -euo pipefail

if php -m | grep -qi '^gd$'; then
    exec php "$@"
fi

GD_SO="/tmp/php-gd-local/root/usr/lib/php/20250925/gd.so"
GD_LIBS="/tmp/php-gd-local/root/usr/lib/x86_64-linux-gnu"

if [[ -f "$GD_SO" && -d "$GD_LIBS" ]]; then
    LD_LIBRARY_PATH="$GD_LIBS" exec php -d "extension=$GD_SO" "$@"
fi

printf 'GD tidak tersedia. Instal paket php-gd pada PHP yang dipakai server, misalnya: sudo apt install php8.5-gd\n' >&2
exit 1
