<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body>
    <h1>Thank you for your order!</h1>
    <p>Your order #{{ $order->id }} has been placed successfully.</p>
    <p>Total Price: ${{ number_format($order->total_price, 2) }}</p>
    
    <h2>Order Details:</h2>
    <ul>
        @foreach($order->items as $item)
            <li>{{ $item->product->name }} x {{ $item->quantity }} - ${{ number_format($item->price * $item->quantity, 2) }}</li>
        @endforeach
    </ul>

    <p>We will notify you when your order is shipped.</p>
</body>
</html>
