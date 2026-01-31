# 🧪 E-Commerce Testing Guide

## Quick Start Testing

### Prerequisites
```bash
# Ensure database is migrated and seeded
php artisan migrate:fresh --seed

# Start server
php artisan serve

# In another terminal, start Vite
npm run dev
```

---

## 🛍️ Test Scenarios

### Scenario 1: Browse and Filter Products

**Steps**:
1. Visit `http://localhost:8000/shop`
2. You should see 10+ clothing products
3. Click on different categories (Men's, Women's, Kids, etc.)
4. Try size filters (S, M, L, XL)
5. Try color filters (White, Black, Blue, etc.)
6. Enter price range (Min: 100000, Max: 500000)
7. Use search box (try "shirt" or "jeans")
8. Change sort order (Newest, Popular, Price)

**Expected Results**:
- Products filter correctly
- Product count updates
- Images display
- Prices show in Rupiah format
- Stock status visible

---

### Scenario 2: View Product Detail and Add to Cart

**Steps**:
1. Click on "Classic White T-Shirt"
2. View product details
3. Click "Size Chart" button
4. Select Size: M
5. Select Color: White
6. Check stock availability (should show "In Stock")
7. Adjust quantity to 2
8. Click "Add to Cart"
9. Check cart icon (should show "2")

**Expected Results**:
- Product details display correctly
- Size chart modal opens
- Only available variants selectable
- Stock count shows
- Success alert appears
- Cart counter updates

---

### Scenario 3: Manage Shopping Cart

**Steps**:
1. Click cart icon in navigation
2. View cart items
3. Increase quantity of an item
4. Decrease quantity of an item
5. Try to exceed stock (should fail)
6. Remove an item
7. Add more products from shop
8. View updated totals

**Expected Results**:
- Cart items display with images
- Quantity controls work
- Stock validation prevents overselling
- Subtotal and tax calculate correctly
- Remove item works
- Cart counter updates

---

### Scenario 4: Complete Checkout Process

**Steps**:
1. In cart, click "Proceed to Checkout"
2. Fill in customer information:
   - Name: John Doe
   - Email: john@example.com
   - Phone: 081234567890
3. Fill in shipping address:
   - Address: Jl. Sudirman No. 123
   - City: Jakarta
   - Postal Code: 12190
4. Select payment method: GoPay
5. If customer exists, try using loyalty points
6. Review order summary
7. Click "Place Order"

**Expected Results**:
- Form validation works
- Customer info pre-fills if exists
- Payment methods selectable
- Loyalty points apply discount
- Order summary shows all costs
- Order creates successfully

---

### Scenario 5: View Order Confirmation

**Steps**:
1. After placing order, view confirmation page
2. Note the order number
3. Check order details
4. View shipping information
5. Read payment instructions
6. See loyalty points earned
7. Click "Continue Shopping"

**Expected Results**:
- Success message displays
- Order number shows
- All order details correct
- Shipping info displays
- Payment instructions show
- Loyalty points earned shown
- Links work correctly

---

## 🔍 Detailed Test Cases

### Product Catalog Tests

| Test | Steps | Expected Result |
|------|-------|-----------------|
| Load catalog | Visit /shop | 10+ products display |
| Category filter | Click "Men's Clothing" | Only men's products show |
| Size filter | Click "M" | Only products with M size show |
| Color filter | Click "White" | Only products with white variants show |
| Price filter | Set min=100000, max=300000 | Products in range show |
| Search | Type "shirt" | Matching products show |
| Sort by price | Select "Price: Low to High" | Products sorted ascending |
| Pagination | Click page 2 | Next page loads |
| Clear filters | Click "Clear" | All filters reset |

### Product Detail Tests

| Test | Steps | Expected Result |
|------|-------|-----------------|
| View product | Click product | Detail page loads |
| Select size | Click "M" | Size selected |
| Select color | Click "White" | Color selected |
| Check stock | View stock status | Shows "In Stock (X available)" |
| Size chart | Click "Size Chart" | Modal opens with chart |
| Increase quantity | Click + button | Quantity increases |
| Decrease quantity | Click - button | Quantity decreases |
| Max quantity | Try to exceed stock | Prevented |
| Add to cart | Click "Add to Cart" | Success alert, cart updates |
| Out of stock | Select unavailable variant | "Out of Stock" shows |

### Shopping Cart Tests

| Test | Steps | Expected Result |
|------|-------|-----------------|
| View cart | Click cart icon | Cart page loads |
| Empty cart | View with no items | "Cart is empty" shows |
| Cart items | Add items | Items display with images |
| Increase qty | Click + | Quantity increases |
| Decrease qty | Click - | Quantity decreases |
| Remove item | Click × | Item removed |
| Clear cart | Click "Clear Cart" | All items removed |
| Subtotal | Check calculation | Correct sum |
| Tax | Check calculation | 10% of subtotal |
| Total | Check calculation | Subtotal + tax |

### Checkout Tests

| Test | Steps | Expected Result |
|------|-------|-----------------|
| Access checkout | Click "Proceed to Checkout" | Checkout page loads |
| Empty cart | Try with empty cart | Redirects to cart |
| Required fields | Submit without filling | Validation errors show |
| Email validation | Enter invalid email | Error shows |
| Payment selection | Select payment method | Method selected |
| Loyalty points | Enter points to use | Discount applies |
| Order summary | Check totals | All costs correct |
| Place order | Submit form | Order creates |
| Stock reduction | Check variant stock | Stock reduced |
| Customer update | Check customer record | Stats updated |

### Order Confirmation Tests

| Test | Steps | Expected Result |
|------|-------|-----------------|
| View confirmation | After order | Confirmation page loads |
| Order number | Check order number | Unique number shows |
| Order items | View items | All items listed |
| Totals | Check calculations | All correct |
| Shipping info | View address | Address displays |
| Payment info | View instructions | Instructions show |
| Loyalty points | Check earned points | Points shown |
| Continue shopping | Click button | Redirects to shop |

---

## 🐛 Common Issues & Solutions

### Issue: Products Not Showing
**Solution**: 
```bash
php artisan db:seed --class=ClothingProductSeeder
```

### Issue: Cart Not Working
**Solution**: Check session configuration in `.env`:
```env
SESSION_DRIVER=file
```

### Issue: Images Not Displaying
**Solution**: 
```bash
php artisan storage:link
```

### Issue: Variants Not Available
**Solution**: Check stock in database:
```sql
SELECT * FROM product_variants WHERE stock > 0;
```

### Issue: Checkout Fails
**Solution**: Check database transaction and error logs:
```bash
tail -f storage/logs/laravel.log
```

---

## 📊 Test Data

### Sample Products
1. Classic White T-Shirt (Rp 150,000)
2. Slim Fit Jeans (Rp 450,000)
3. Formal Dress Shirt (Rp 350,000)
4. Floral Summer Dress (Rp 550,000)
5. Casual Blouse (Rp 280,000)

### Sample Customers
- john.doe@example.com (250 points)
- jane.smith@example.com (180 points)
- ahmad.rizki@example.com (320 points)

### Sample Variants
- MEN-TSH-001-WHI-M (Barcode: 8901234560101)
- MEN-JNS-001-BLU-32 (Barcode: 8901234560200)
- WMN-DRS-001-PIN-M (Barcode: 8901234560300)

---

## ✅ Testing Checklist

### Functionality
- [ ] Product catalog loads
- [ ] Filters work correctly
- [ ] Search returns results
- [ ] Product detail displays
- [ ] Variant selection works
- [ ] Add to cart succeeds
- [ ] Cart displays items
- [ ] Quantity adjustment works
- [ ] Checkout form validates
- [ ] Order creates successfully
- [ ] Stock reduces correctly
- [ ] Confirmation page shows

### UI/UX
- [ ] Responsive on mobile
- [ ] Images load properly
- [ ] Buttons are clickable
- [ ] Forms are user-friendly
- [ ] Alerts show correctly
- [ ] Navigation works
- [ ] Cart counter updates
- [ ] Loading states show

### Data Integrity
- [ ] Stock doesn't go negative
- [ ] Prices calculate correctly
- [ ] Tax applies properly
- [ ] Loyalty points work
- [ ] Customer stats update
- [ ] Orders save correctly
- [ ] Payments record
- [ ] Shipments create

---

## 🎯 Performance Tests

### Page Load Times
- Product Catalog: < 2 seconds
- Product Detail: < 1 second
- Shopping Cart: < 1 second
- Checkout: < 1 second

### Database Queries
- Product Catalog: < 10 queries
- Product Detail: < 5 queries
- Checkout: < 20 queries (with transaction)

---

## 📝 Test Report Template

```
Test Date: ___________
Tester: ___________

Scenario 1: Browse Products
- Status: [ ] Pass [ ] Fail
- Notes: ___________

Scenario 2: Product Detail
- Status: [ ] Pass [ ] Fail
- Notes: ___________

Scenario 3: Shopping Cart
- Status: [ ] Pass [ ] Fail
- Notes: ___________

Scenario 4: Checkout
- Status: [ ] Pass [ ] Fail
- Notes: ___________

Scenario 5: Order Confirmation
- Status: [ ] Pass [ ] Fail
- Notes: ___________

Issues Found:
1. ___________
2. ___________

Overall Status: [ ] Pass [ ] Fail
```

---

## 🚀 Ready to Test!

Start with Scenario 1 and work through each scenario. Report any issues found and verify all expected results match actual results.

**Happy Testing!** 🧪
