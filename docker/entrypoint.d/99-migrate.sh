#!/bin/sh
set -e

php artisan migrate --force
if [ -n "$ADMIN_EMAIL" ]; then
    php artisan tinker --execute="\App\Models\User::where('email', getenv('ADMIN_EMAIL'))->update(['is_admin' => true]);"
fi
