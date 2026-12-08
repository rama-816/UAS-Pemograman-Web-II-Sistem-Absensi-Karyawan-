#!/bin/sh
set -e

PORT="${PORT:-80}"

# Railway memberikan port dinamis lewat environment variable PORT.
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Import database.sql hanya bila database Railway masih kosong.
php /usr/local/bin/init-db.php

exec "$@"
