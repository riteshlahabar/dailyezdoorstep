<!DOCTYPE html>
<html>
<head>
    <title>New Order Received {{ $order->id }}</title>
</head>
<body>
    <p>Hello Admin,</p>

    <p>An order has been received with the following details:</p>
    <p><strong>Order ID:</strong> {{ $order->id }}</p>
    <p><strong>Customer Name:</strong> {{ $customer->name }}</p>
    <p><strong>Date and Time:</strong> {{ $order->created_at }}</p>
    <p><strong>Order Total:</strong> ${{ $order->final_amount }}</p>

    <a class="button" href="{{ route('orders.show', $order->id) }}" style="background-color: #4CAF50;
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 8px;">Go to Order</a>

    <p>Thanks,</p>
    <p>{{ config('app.name') }}</p>
</body>
</html>

