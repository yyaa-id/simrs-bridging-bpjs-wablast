#!/usr/bin/env bash
php artisan config:clear
php artisan migrate --force
php artisan db:seed --force || true
php artisan tinker --execute="\App\Models\User::updateOrCreate(['email' => 'admin@queenlatifa.id'], ['name' => 'Admin IT Queen Latifa', 'password' => bcrypt('queenlatifa2026'), 'role' => 'admin', 'phone' => '6282178253252', 'is_active' => true, 'two_factor_enabled' => true]);"
apache2-foreground