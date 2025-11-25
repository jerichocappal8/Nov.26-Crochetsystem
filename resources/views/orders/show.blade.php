<h1>Order Details</h1>

<p>Order ID: {{ $order->id }}</p>
<p>Customer: {{ $order->customer->name }}</p>
<p>Status: {{ $statuses[$order->status] }}</p>
<p>Shipping Address: {{ $order->shipping_address }}</p>

<h2>Order Items</h2>
<ul>
    @foreach ($order->items as $item)
        <li>{{ $item->product->name }} - {{ $item->quantity }} x ₱{{ number_format($item->price_cents / 100, 2) }}</li>
    @endforeach
</ul>

<p>Total: ₱{{ number_format($order->total_cents / 100, 2) }}</p>