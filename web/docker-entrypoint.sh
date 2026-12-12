#!/bin/sh
# Make the uploads directory writable by Apache (www-data) on every boot,
# then hand off to the real command.
mkdir -p /var/www/html/uploads
chmod -R 0777 /var/www/html/uploads 2>/dev/null || true
exec "$@"
