<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $order->order_number }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 10px;
            width: 80mm; /* Standard thermal printer width */
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 10px 0; }
        .item { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; }
        @media print {
            body { padding: 0; }
            @page { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="text-center">
        <h2 style="margin: 0;">E-CLOTHES</h2>
        <p style="margin: 5px 0;">Premium Apparel Store<br>Jl. Example No. 123, Indonesia</p>
    </div>

    <div class="divider"></div>

    <div>
        <p style="margin: 2px 0;">Order: {{ $order->order_number }}</p>
        <p style="margin: 2px 0;">Date: {{ $order->created_at->format('d/m/Y H:i') }}</p>
        <p style="margin: 2px 0;">Cashier: {{ $order->user->name }}</p>
        <p style="margin: 2px 0;">Customer: {{ $order->customer_name ?? 'Walk-in' }}</p>
    </div>

    <div class="divider"></div>

    <div class="font-bold">Items</div>
    @foreach($order->items as $item)
        <div style="margin-top: 5px;">
            <div>{{ $item->product_name }}</div>
            <div class="item">
                <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($item->variant_details)
                <div style="font-size: 10px; color: #666;">
                    {{ $item->variant_details['variant'] ?? '' }}
                </div>
            @endif
        </div>
    @endforeach

    <div class="divider"></div>

    <div class="item">
        <span>Subtotal</span>
        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
    </div>
    <div class="item">
        <span>Tax (10%)</span>
        <span>Rp {{ number_format($order->tax, 0, ',', '.') }}</span>
    </div>
    @if($order->discount > 0)
        <div class="item">
            <span>Discount</span>
            <span>-Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
        </div>
    @endif
    
    <div class="divider"></div>

    <div class="total-row" style="font-size: 14px;">
        <span>TOTAL</span>
        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
    </div>

    <div class="divider"></div>

    <div class="text-center">
        <p>Payment: {{ ucfirst($order->payment_method) }}</p>
        <p>Thank you for shopping!</p>
        <p style="font-size: 10px;">Please keep this receipt for returns/exchanges.</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
