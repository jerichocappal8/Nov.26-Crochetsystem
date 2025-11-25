@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Rate Your Completed Orders</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($orders->isEmpty())
        <div class="alert alert-info">You currently have no completed orders to rate.</div>
    @else
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                    @php
                        $items = $order->items ?? collect();
                        $computedTotal = $items->reduce(fn($sum,$it) => 
                            $sum + ((($it->price_cents ?? 0)/100) * (int)$it->quantity), 0.0);
                    @endphp
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ optional($order->created_at)->format('Y-m-d H:i') }}</td>
                        <td>₱{{ number_format($computedTotal, 2) }}</td>
                        <td>
                            <a href="{{ route('customer.ratings.create', $order) }}" class="btn btn-sm btn-primary">
                                Rate Now
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
