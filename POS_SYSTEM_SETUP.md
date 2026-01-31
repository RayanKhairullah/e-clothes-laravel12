# POS System Setup Guide

## Overview
A complete Point of Sale (POS) system has been created for this Laravel Tallstarter project with the following features:

## What Was Created

### 1. Database Models
- **Product** - Products with SKU, price, cost, stock, category
- **Category** - Product categories
- **Order** - Customer orders with payment details
- **OrderItem** - Individual items in each order

### 2. Database Migrations
- `create_categories_table` - Categories for products
- `create_products_table` - Products with pricing and inventory
- `create_orders_table` - Orders with payment and status tracking
- `create_order_items_table` - Line items for each order

### 3. Factories (for dummy data)
- **CategoryFactory** - Generates sample categories
- **ProductFactory** - Generates sample products with realistic pricing
- **OrderFactory** - Generates sample orders with calculations

### 4. Seeders
- **CategorySeeder** - Seeds 5 default categories (Beverages, Food, Snacks, Desserts, Coffee)
- **ProductSeeder** - Seeds 16 sample products across all categories
- **UserSeeder** - Creates 2 dummy accounts:
  - **Super Admin**: admin@example.com / password
  - **Cashier**: cashier@example.com / password
- **PermissionSeeder** - Updated with POS permissions
- **RoleSeeder** - Updated with Cashier role

### 5. Permissions Added
```
- access pos
- view orders
- create orders
- update orders
- delete orders
- refund orders
- view products
- create products
- update products
- delete products
- view categories
- create categories
- update categories
- delete categories
```

### 6. Roles Updated
- **Super Admin** - All permissions
- **Cashier** - Limited permissions:
  - access pos
  - view orders
  - create orders
  - view products
  - view categories

### 7. Livewire Components
- **Cashier/Pos.php** - Main POS interface with cart functionality
- **Cashier/Orders.php** - Order history and management
- **Cashier/OrderDetail.php** - Detailed order view

### 8. Views (Blade Templates)
- `resources/views/livewire/cashier/pos.blade.php` - POS interface
- `resources/views/livewire/cashier/orders.blade.php` - Orders list
- `resources/views/livewire/cashier/order-detail.blade.php` - Order details

### 9. Routes Added
```php
// Cashier / POS Routes
Route::prefix('cashier')->as('cashier.')->group(function () {
    Route::get('/pos', Pos::class)->name('pos');
    Route::get('/orders', Orders::class)->name('orders');
    Route::get('/orders/{order}', OrderDetail::class)->name('orders.show');
});
```

### 10. Translation Files
- `lang/en/pos.php` - English translations
- `lang/id/pos.php` - Indonesian translations

## Installation Steps

### 1. Configure Database
Edit your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 2. Run Migrations
```bash
php artisan migrate:fresh
```

### 3. Seed Database
```bash
php artisan db:seed
```

This will create:
- All permissions and roles
- 2 user accounts (Super Admin and Cashier)
- 5 product categories
- 16 sample products

### 4. Access the System

**Login Credentials:**

**Super Admin Account:**
- Email: admin@example.com
- Password: password
- Access: Full system access including admin panel

**Cashier Account:**
- Email: cashier@example.com
- Password: password
- Access: POS system only

### 5. Access URLs
- POS System: `/cashier/pos`
- Orders List: `/cashier/orders`
- Order Detail: `/cashier/orders/{id}`

## Features

### POS Interface
- Product grid with category filtering
- Real-time search
- Shopping cart with quantity management
- Customer name input (optional)
- Multiple payment methods (Cash, Card, E-Wallet, Bank Transfer)
- Discount support
- Tax calculation (10%)
- Order completion with stock management

### Order Management
- View all orders
- Search by order number or customer name
- Order details with line items
- Payment status tracking
- Order status (Completed, Cancelled, Refunded)

### Product Management
- Products organized by categories
- SKU tracking
- Stock management
- Cost and price tracking
- Active/inactive status

## Sample Data

### Categories
1. Beverages
2. Food
3. Snacks
4. Desserts
5. Coffee

### Sample Products (16 total)
- Beverages: Mineral Water, Orange Juice, Iced Tea
- Coffee: Espresso, Cappuccino, Latte, Americano
- Food: Chicken Sandwich, Beef Burger, Caesar Salad
- Snacks: French Fries, Onion Rings, Nachos
- Desserts: Chocolate Cake, Ice Cream, Cheesecake

## Technical Details

### Order Calculation
- Subtotal = Sum of (Price × Quantity)
- Tax = Subtotal × 10%
- Total = Subtotal + Tax - Discount

### Stock Management
- Stock is automatically decremented when order is completed
- Cart validates stock availability before adding items
- Prevents overselling

### Payment Methods
- Cash
- Card
- E-Wallet
- Bank Transfer

### Order Statuses
- Completed
- Cancelled
- Refunded

### Payment Statuses
- Pending
- Paid
- Refunded

## Next Steps

To extend the POS system, you can:
1. Add product management UI (CRUD operations)
2. Add category management UI
3. Implement order refund functionality
4. Add sales reports and analytics
5. Implement receipt printing
6. Add barcode scanning support
7. Implement inventory alerts for low stock
8. Add customer management system
9. Implement loyalty programs
10. Add multi-location support

## File Structure
```
app/
├── Models/
│   ├── Category.php
│   ├── Product.php
│   ├── Order.php
│   └── OrderItem.php
├── Livewire/
│   └── Cashier/
│       ├── Pos.php
│       ├── Orders.php
│       └── OrderDetail.php
database/
├── factories/
│   ├── CategoryFactory.php
│   ├── ProductFactory.php
│   └── OrderFactory.php
├── migrations/
│   ├── create_categories_table.php
│   ├── create_products_table.php
│   ├── create_orders_table.php
│   └── create_order_items_table.php
└── seeders/
    ├── CategorySeeder.php
    ├── ProductSeeder.php
    ├── UserSeeder.php
    ├── PermissionSeeder.php
    └── RoleSeeder.php
resources/
└── views/
    └── livewire/
        └── cashier/
            ├── pos.blade.php
            ├── orders.blade.php
            └── order-detail.blade.php
lang/
├── en/
│   └── pos.php
└── id/
    └── pos.php
```

## Support
For issues or questions, refer to the Laravel and Livewire documentation.
