# 🚀 Midtrans Payment Gateway Setup Guide

## Quick Start (5 Minutes)

### Step 1: Get Midtrans Account
1. Visit https://dashboard.midtrans.com
2. Click "Sign Up" (or "Daftar")
3. Fill in your business information
4. Verify your email
5. Complete KYC (for production)

### Step 2: Get API Keys
1. Login to Midtrans Dashboard
2. Go to **Settings** → **Access Keys**
3. Copy your keys:
   - **Server Key** (starts with `SB-Mid-server-` for sandbox)
   - **Client Key** (starts with `SB-Mid-client-` for sandbox)

### Step 3: Configure Laravel
Add to your `.env` file:

```env
# Midtrans Configuration
MIDTRANS_SERVER_KEY=SB-Mid-server-YOUR_SERVER_KEY_HERE
MIDTRANS_CLIENT_KEY=SB-Mid-client-YOUR_CLIENT_KEY_HERE
MIDTRANS_MERCHANT_ID=G123456789
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

### Step 4: Configure Webhook URL
1. In Midtrans Dashboard, go to **Settings** → **Configuration**
2. Set **Payment Notification URL**:
   ```
   https://yourdomain.com/api/midtrans/notification
   ```
3. For local testing, use ngrok:
   ```bash
   ngrok http 8000
   # Use the ngrok URL: https://abc123.ngrok.io/api/midtrans/notification
   ```

### Step 5: Test Payment
```bash
php artisan serve
# Visit: http://localhost:8000/shop
# Add products, checkout, and test payment
```

---

## 🧪 Testing with Sandbox

### Test Credit Cards

| Card Number | Result | CVV | Expiry |
|-------------|--------|-----|--------|
| 4811 1111 1111 1114 | Success | 123 | Any future |
| 4411 1111 1111 1118 | Challenge (3DS) | 123 | Any future |
| 4911 1111 1111 1113 | Failure | 123 | Any future |

**OTP for 3DS**: 112233

### Test E-Wallets

#### GoPay
1. Select GoPay in payment popup
2. Scan QR code with GoPay sandbox app
3. Or use deeplink in sandbox

#### ShopeePay
1. Select ShopeePay
2. Use sandbox credentials
3. Complete payment

### Test Virtual Accounts

All virtual accounts in sandbox will auto-approve any amount.

**Example VA Numbers**:
- BCA: Will be generated
- BNI: Will be generated
- BRI: Will be generated
- Permata: Will be generated

---

## 🔧 Configuration Options

### Payment Methods

Enable/disable in `config/midtrans.php`:

```php
'enabled_payments' => [
    'credit_card',      // Credit/Debit Cards
    'gopay',            // GoPay
    'shopeepay',        // ShopeePay
    'other_qris',       // QRIS
    'bca_va',           // BCA Virtual Account
    'bni_va',           // BNI Virtual Account
    'bri_va',           // BRI Virtual Account
    'permata_va',       // Permata Virtual Account
    'other_va',         // Other VAs
    'echannel',         // Mandiri Bill
    'alfamart',         // Alfamart
    'indomaret',        // Indomaret
],
```

### Credit Card Installments

Configure in `config/midtrans.php`:

```php
'credit_card' => [
    'secure' => true,
    'installment' => [
        'required' => false,
        'terms' => [
            'bni' => [3, 6, 12],
            'mandiri' => [3, 6, 12],
            'bca' => [3, 6, 12],
        ],
    ],
],
```

### Payment Expiry

Set expiry time in `config/midtrans.php`:

```php
'expiry' => [
    'duration' => 24,  // hours
    'unit' => 'hour',
],
```

---

## 🔄 Payment Flow Diagram

```
Customer                    Your App                    Midtrans
   |                           |                            |
   |-- Add to Cart ----------->|                            |
   |                           |                            |
   |-- Checkout -------------->|                            |
   |                           |                            |
   |                           |-- Create Transaction ----->|
   |                           |<-- Snap Token -------------|
   |                           |                            |
   |<-- Payment Page ----------|                            |
   |                           |                            |
   |-- Click Pay Now --------->|                            |
   |                           |                            |
   |<------------------------- Snap Popup ------------------|
   |                           |                            |
   |-- Select Payment Method ->|                            |
   |                           |                            |
   |-- Complete Payment ------>|                            |
   |                           |                            |
   |                           |<-- Notification (Webhook)--|
   |                           |                            |
   |                           |-- Update Status ---------->|
   |                           |                            |
   |<-- Success Page ----------|                            |
```

---

## 📱 Mobile Integration

### For Mobile Apps

Use the same Snap token with Midtrans Mobile SDK:

**Android**:
```java
MidtransSDK.getInstance().startPaymentUiFlow(
    this,
    snapToken
);
```

**iOS**:
```swift
MidtransMobileSDK.shared().paymentUsingUI(
    snapToken: snapToken,
    controller: self
)
```

---

## 🔐 Security Best Practices

### 1. Never Expose Server Key
```php
// ❌ Bad
$serverKey = 'SB-Mid-server-abc123';

// ✅ Good
$serverKey = config('midtrans.server_key');
```

### 2. Always Verify Signature
```php
// Already implemented in MidtransService
protected function verifySignature(array $notification): bool
{
    $signatureKey = hash('sha512', 
        $orderId . $statusCode . $grossAmount . $serverKey
    );
    return $signatureKey === $notification['signature_key'];
}
```

### 3. Use HTTPS in Production
```env
APP_URL=https://yourdomain.com
MIDTRANS_IS_PRODUCTION=true
```

### 4. Validate Webhook Source
```php
// Check IP whitelist (optional)
$allowedIPs = [
    '103.208.23.0/24',
    '103.208.23.6',
    // Midtrans IPs
];
```

---

## 🐛 Troubleshooting

### Issue: "Invalid Signature"
**Cause**: Server key mismatch or incorrect signature calculation
**Solution**:
1. Verify server key in `.env`
2. Check signature calculation in logs
3. Ensure order_id, status_code, gross_amount match

### Issue: "Transaction Not Found"
**Cause**: Order number doesn't exist
**Solution**:
1. Check order_number in database
2. Verify order creation before payment
3. Check logs for order creation errors

### Issue: Webhook Not Received
**Cause**: URL not accessible or incorrect
**Solution**:
1. Verify notification URL in Midtrans Dashboard
2. Use ngrok for local testing
3. Check firewall/security settings
4. Test with Postman

### Issue: Snap Popup Not Opening
**Cause**: Client key or Snap URL incorrect
**Solution**:
1. Check client key in `.env`
2. Verify Snap.js loaded (check browser console)
3. Check for JavaScript errors

### Issue: Payment Status Not Updating
**Cause**: Webhook processing failed
**Solution**:
1. Check webhook logs: `tail -f storage/logs/laravel.log`
2. Verify signature validation
3. Check database connection
4. Review error messages

---

## 📊 Monitoring & Logs

### Check Payment Logs
```bash
# Laravel logs
tail -f storage/logs/laravel.log | grep Midtrans

# Look for:
# - "Midtrans notification received"
# - "Midtrans create transaction"
# - Transaction status updates
```

### Monitor in Midtrans Dashboard
1. Go to **Transactions**
2. View all transactions
3. Check status and details
4. Download reports

### Database Queries
```sql
-- Check payment status
SELECT order_number, payment_status, status, total 
FROM orders 
WHERE payment_status = 'pending';

-- Check payment records
SELECT o.order_number, p.status, p.paid_at, p.metadata
FROM orders o
JOIN payments p ON o.id = p.order_id
ORDER BY o.created_at DESC
LIMIT 10;
```

---

## 🎯 Production Checklist

Before going live:

- [ ] Get production API keys
- [ ] Update `.env` with production keys
- [ ] Set `MIDTRANS_IS_PRODUCTION=true`
- [ ] Configure production webhook URL
- [ ] Test all payment methods
- [ ] Verify webhook processing
- [ ] Check SSL certificate
- [ ] Review security settings
- [ ] Test refund process
- [ ] Monitor first transactions
- [ ] Setup error alerts
- [ ] Document support process

---

## 💰 Pricing & Fees

### Midtrans Fees (Indonesia)

| Payment Method | Fee |
|----------------|-----|
| Credit Card | 2.9% + Rp 2,000 |
| GoPay | 2% |
| QRIS | 0.7% |
| Virtual Account | Rp 4,000 |
| Over Counter | Rp 4,500 |

*Fees may vary, check Midtrans website for latest pricing*

---

## 📞 Support

### Midtrans Support
- Email: support@midtrans.com
- Phone: +62 21 2963 4603
- Documentation: https://docs.midtrans.com
- Status Page: https://status.midtrans.com

### Community
- Slack: Midtrans Community
- GitHub: https://github.com/Midtrans
- Stack Overflow: Tag `midtrans`

---

## 🎓 Additional Resources

- [Midtrans Documentation](https://docs.midtrans.com)
- [Snap Integration Guide](https://snap-docs.midtrans.com)
- [API Reference](https://api-docs.midtrans.com)
- [Webhook Guide](https://docs.midtrans.com/en/after-payment/http-notification)
- [Testing Guide](https://docs.midtrans.com/en/technical-reference/sandbox-test)
- [Security Guide](https://docs.midtrans.com/en/technical-reference/security)

---

## ✅ Quick Test Checklist

- [ ] Midtrans account created
- [ ] API keys obtained
- [ ] `.env` configured
- [ ] Webhook URL set
- [ ] Test credit card payment
- [ ] Test GoPay payment
- [ ] Test Virtual Account
- [ ] Webhook received and processed
- [ ] Payment status updated
- [ ] Order status updated
- [ ] Success page displayed

---

**Setup Time**: ~5 minutes
**Testing Time**: ~10 minutes
**Total Time**: ~15 minutes

**You're ready to accept payments!** 💳🎉
