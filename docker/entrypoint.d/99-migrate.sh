#!/bin/sh
set -e

php artisan migrate --force
php artisan tinker --execute="\App\Models\User::where('email', 'adolemichael001@example.com')->update(['is_admin' => true]);"
