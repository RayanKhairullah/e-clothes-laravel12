# Quick Start Guide - POS System

## 🚀 Setup (3 Steps)

### 1. Configure Database (.env)
```env
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 2. Run Migrations & Seed
```bash
php artisan migrate:fresh --seed
```

### 3. Login & Use
```
Super Admin: admin@example.com / password
Cashier: cashier@example.com / password
```

## 📍 URLs
- **POS**: `/cashier/pos`
- **Orders**: `/cashier/orders`
- **Admin**: `/admin`

## 👥 User Accounts Created

| Email | Password | Role | Permissions |
|-------|----------|------|-------------|
| admin@example.com | password | Super Admin | All permissions |
| cashier@example.com | password | Cashier | POS access only |

## 📦 Sample Data Seeded

### Categories (5)
- Beverages
- Food
- Snacks
- Desserts
- Coffee

### Products (16)
All products have realistic pricing, stock levels, and are ready to use.

## 🎯 Key Features

### POS System
✅ Product grid with categories
✅ Real-time search
✅ Shopping cart
✅ Multiple payment methods
✅ Discount support
✅ Tax calculation (10%)
✅ Stock management

### Order Management
✅ Order history
✅ Order details
✅ Search functionality
✅ Status tracking

## 🔐 New Permissions

**POS Permissions:**
- access pos
- view orders
- create orders
- update orders
- delete orders
- refund orders

**Product Permissions:**
- view products
- create products
- update products
- delete products

**Category Permissions:**
- view categories
- create categories
- update categories
- delete categories

## 💡 Usage Tips

1. **Login as Cashier** to test POS functionality
2. **Login as Super Admin** to manage users, roles, and permissions
3. **Stock automatically decrements** when orders are completed
4. **Tax is calculated at 10%** of subtotal
5. **Customer name is optional** (defaults to "Walk-in Customer")

## 🛠️ Development Commands

```bash
# Fresh migration with seed
php artisan migrate:fresh --seed

# Run only seeders
php artisan db:seed

# Run specific seeder
php artisan db:seed --class=ProductSeeder

# Clear cache
php artisan cache:clear
php artisan config:clear
```

## 📊 Database Tables Created

- `categories` - Product categories
- `products` - Products with inventory
- `orders` - Customer orders
- `order_items` - Order line items

## 🎨 Tech Stack

- **Backend**: Laravel 12 + Livewire 3
- **Frontend**: Tailwind CSS 4 + Alpine.js
- **UI Components**: Flux UI
- **Permissions**: Spatie Laravel Permission
- **Alerts**: Livewire Alert

---

**Ready to go!** 🎉 Just run the migrations and start using the POS system.
