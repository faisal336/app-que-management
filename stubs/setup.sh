#!/bin/bash
###############################################
# Master Setup Script
# Appointment & Queue Management System
# Run: bash stubs/setup.sh
###############################################

set -e

echo ""
echo "╔══════════════════════════════════════════════╗"
echo "║  QueuePro - Appointment & Queue Management   ║"
echo "║  Setup Script                                 ║"
echo "╚══════════════════════════════════════════════╝"
echo ""

cd "$(dirname "$0")/.."

# ─── Step 1: Run Generators ───
echo "▸ Step 1: Running file generators..."
echo ""

php stubs/generate_migrations.php
php stubs/generate_models.php
php stubs/generate_app_layer.php
php stubs/generate_controllers.php
php stubs/generate_views.php
php stubs/generate_views_part2.php
php stubs/generate_routes_seeders.php

echo ""
echo "✅ All files generated!"
echo ""

# ─── Step 2: Publish Spatie config ───
echo "▸ Step 2: Publishing package configs..."
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider" --force 2>/dev/null || true
php artisan vendor:publish --provider="Yajra\DataTables\DataTablesServiceProvider" --force 2>/dev/null || true
echo "✅ Configs published!"
echo ""

# ─── Step 3: Run migrations ───
echo "▸ Step 3: Running migrations..."
php artisan migrate:fresh --force
echo "✅ Migrations complete!"
echo ""

# ─── Step 4: Run seeders ───
echo "▸ Step 4: Seeding database..."
php artisan db:seed --force
echo "✅ Database seeded!"
echo ""

# ─── Step 5: Generate time slots ───
echo "▸ Step 5: Generating time slots..."
php artisan slots:generate --days=14
echo ""

# ─── Step 6: Clear caches ───
echo "▸ Step 6: Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo "✅ Caches cleared!"
echo ""

echo "╔══════════════════════════════════════════════╗"
echo "║            ✅ SETUP COMPLETE!                 ║"
echo "╠══════════════════════════════════════════════╣"
echo "║                                               ║"
echo "║  Login Credentials:                           ║"
echo "║  ─────────────────                            ║"
echo "║  Super Admin:                                 ║"
echo "║    Email: admin@queuepro.com                  ║"
echo "║    Pass:  password                             ║"
echo "║                                               ║"
echo "║  Staff (sample):                              ║"
echo "║    Email: sarah@queuepro.com                  ║"
echo "║    Pass:  password                             ║"
echo "║                                               ║"
echo "║  Customer:                                    ║"
echo "║    Email: customer@queuepro.com               ║"
echo "║    Pass:  password                             ║"
echo "║                                               ║"
echo "║  Start server: php artisan serve               ║"
echo "║                                               ║"
echo "╚══════════════════════════════════════════════╝"
echo ""
