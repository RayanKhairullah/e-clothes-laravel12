# 🚀 E-CLOTHES Installation Guide

## Prerequisites

Before you begin, ensure you have:
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL 8.0 or higher
- Git

## Step-by-Step Installation

### 1. Clone or Setup Project

If you already have the project:
```bash
cd starter-tall
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Install Node Dependencies

```bash
npm install
```

### 4. Configure Environment

Copy the example environment file:
```bash
copy .env.example .env
```

Or on Linux/Mac:
```bash
cp .env.example .env
```

### 5. Configure Database

Edit `.env` file and update database settings:

```env
APP_NAME="E-CLOTHES"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eclothes_db
DB_USERNAME=root
DB_PASSWORD=your_password_here
```

### 6. Create Database

Open MySQL and create the database:

```sql
CREATE DATABASE eclothes_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use command line:
```bash
mysql -u root -p -e "CREATE DATABASE eclothes_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7. Generate Application Key

```bash
php artisan key:generate
```

### 8. Run Migrations

This will create all database tables:

```bash
php artisan migrate:fresh
```

Expected output:
```
Migration table created successfully.
Migrating: 0001_01_01_000000_create_users_table
Migrated:  0001_01_01_000000_create_users_table
...
Migrating: 2026_01_24_020550_add_variant_to_order_items_table
Migrated:  2026_01_24_020550_add_variant_to_order_items_table
```

### 9. Seed Database

This will populate the database with sample data:

```bash
php artisan db:seed
```

Expected output:
```
Seeding: Database\Seeders\PermissionSeeder
Seeded:  Database\Seeders\PermissionSeeder
Seeding: Database\Seeders\RoleSeeder
Seeded:  Database\Seeders\RoleSeeder
Seeding: Database\Seeders\UserSeeder
Seeded:  Database\Seeders\UserSeeder
Seeding: Database\Seeders\CategorySeeder
Seeded:  Database\Seeders\CategorySeeder
Seeding: Database\Seeders\ClothingProductSeeder
Seeded:  Database\Seeders\ClothingProductSeeder
Seeding: Database\Seeders\CustomerSeeder
Seeded:  Database\Seeders\CustomerSeeder
```

### 10. Create Storage Link

```bash
php artisan storage:link
```

### 11. Build Frontend Assets

```bash
npm run build
```

For development with hot reload:
```bash
npm run dev
```

### 12. Start Development Server

```bash
php artisan serve
```

The application will be available at: `http://localhost:8000`

## 🎉 Installation Complete!

### Test Your Installation

#### 1. Access the Application
Open your browser and go to: `http://localhost:8000`

#### 2. Login as Super Admin
```
URL: http://localhost:8000/login
Email: admin@example.com
Password: password
```

#### 3. Login as Cashier
```
URL: http://localhost:8000/login
Email: cashier@example.com
Password: password
```

#### 4. Access POS System
```
URL: http://localhost:8000/cashier/pos
```

#### 5. View Orders
```
URL: http://localhost:8000/cashier/orders
```

#### 6. Access Admin Panel
```
URL: http://localhost:8000/admin
```

## 📊 Verify Sample Data

After seeding, you should have:

### Users (2)
- Super Admin (admin@example.com)
- Cashier (cashier@example.com)

### Categories (5)
- Men's Clothing
- Women's Clothing
- Kids Clothing
- Accessories
- Footwear

### Products (10+)
- Classic White T-Shirt
- Slim Fit Jeans
- Formal Dress Shirt
- Floral Summer Dress
- Casual Blouse
- High-Waist Jeans
- Kids Graphic T-Shirt
- Leather Belt
- Canvas Sneakers
- And more...

### Product Variants (50+)
Each product has multiple size/color combinations with unique barcodes

### Customers (5)
- John Doe (250 loyalty points)
- Jane Smith (180 loyalty points)
- Ahmad Rizki (320 loyalty points)
- Siti Nurhaliza (150 loyalty points)
- Budi Santoso (420 loyalty points)

## 🔧 Troubleshooting

### Issue: Database Connection Failed

**Solution:**
1. Check MySQL is running
2. Verify database credentials in `.env`
3. Ensure database exists
4. Check MySQL port (default: 3306)

```bash
# Test MySQL connection
mysql -u root -p -e "SHOW DATABASES;"
```

### Issue: Migration Failed

**Solution:**
1. Drop and recreate database:
```bash
php artisan db:wipe
php artisan migrate:fresh
```

2. If still failing, check MySQL version:
```bash
mysql --version
```

### Issue: Seeder Failed

**Solution:**
1. Run seeders individually:
```bash
php artisan db:seed --class=PermissionSeeder
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=ClothingProductSeeder
php artisan db:seed --class=CustomerSeeder
```

### Issue: NPM Install Failed

**Solution:**
1. Clear npm cache:
```bash
npm cache clean --force
```

2. Delete node_modules and reinstall:
```bash
rmdir /s /q node_modules
del package-lock.json
npm install
```

### Issue: Permission Denied (Linux/Mac)

**Solution:**
```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R $USER:www-data storage bootstrap/cache
```

### Issue: Port 8000 Already in Use

**Solution:**
Use a different port:
```bash
php artisan serve --port=8001
```

## 🔄 Reset Everything

If you want to start fresh:

```bash
# Drop all tables and reseed
php artisan migrate:fresh --seed

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📦 Optional: Install Additional Packages

### For Payment Gateway (Midtrans)
```bash
composer require midtrans/midtrans-php
```

Configure in `.env`:
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### For Shipping API (RajaOngkir)
```bash
composer require rajaongkir/rajaongkir-php
```

Configure in `.env`:
```env
RAJAONGKIR_API_KEY=your_api_key
RAJAONGKIR_TYPE=starter
```

## 🎯 Next Steps After Installation

1. **Explore the POS System**
   - Login as Cashier
   - Try creating an order
   - Test different payment methods

2. **Check Admin Panel**
   - Login as Super Admin
   - View users, roles, permissions
   - Explore order management

3. **Review Sample Data**
   - Browse products and variants
   - Check customer profiles
   - View loyalty points

4. **Read Documentation**
   - E-CLOTHES_COMPLETE_GUIDE.md
   - FEATURES_CHECKLIST.md
   - IMPLEMENTATION_SUMMARY.md

5. **Start Development**
   - Build e-commerce frontend
   - Integrate payment gateway
   - Add shipping calculator

## 📞 Need Help?

### Check Documentation
- README_E-CLOTHES.md - Overview
- E-CLOTHES_COMPLETE_GUIDE.md - Complete guide
- FEATURES_CHECKLIST.md - Feature status
- IMPLEMENTATION_SUMMARY.md - What's built

### Common Commands

```bash
# View routes
php artisan route:list

# View database tables
php artisan db:show

# Run specific migration
php artisan migrate --path=/database/migrations/2026_01_24_020524_create_customers_table.php

# Rollback last migration
php artisan migrate:rollback

# Check application status
php artisan about

# Clear everything
php artisan optimize:clear
```

## ✅ Installation Checklist

- [ ] PHP 8.2+ installed
- [ ] Composer installed
- [ ] Node.js & NPM installed
- [ ] MySQL installed and running
- [ ] Database created
- [ ] .env configured
- [ ] Dependencies installed (composer & npm)
- [ ] Application key generated
- [ ] Migrations run successfully
- [ ] Database seeded successfully
- [ ] Storage linked
- [ ] Assets built
- [ ] Server running
- [ ] Can login as Super Admin
- [ ] Can login as Cashier
- [ ] POS system accessible
- [ ] Sample data visible

## 🎉 Success!

If all steps completed successfully, you now have:
- ✅ Complete E-CLOTHES system running
- ✅ 10+ products with 50+ variants
- ✅ 5 sample customers
- ✅ 2 user accounts ready
- ✅ POS system functional
- ✅ Order management working
- ✅ Loyalty points system active

**You're ready to start building the e-commerce frontend!** 🚀

---

**Installation Time**: ~10-15 minutes
**Difficulty**: Easy
**Support**: Check documentation files for detailed guides
