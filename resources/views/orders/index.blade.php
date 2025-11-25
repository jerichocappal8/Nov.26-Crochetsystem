@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/orders/orders.css') }}">
@endpush

@php
  use Illuminate\Support\Facades\Storage;
  use Illuminate\Support\Str;
@endphp

@section('content')
<div class="orders-page container">
    <div class="orders-header">
        <div class="orders-header-content">
            <div class="orders-icon">
                <img src="{{ asset('images/things/Logo1.png') }}" alt="Orders Icon">
            </div>
            <div>
                <h2 class="orders-title">My Orders</h2>
                <p class="orders-sub">Keep track of your crochet creations — pending, completed, or cancelled.</p>
            </div>
        </div>
        <div class="orders-divider"></div>
    </div>

    @if($orders->isEmpty())
        <div class="orders-empty">You have no orders yet.</div>
    @else
        <div class="orders-list">
            @foreach($orders as $order)
                @php
                    $items = $order->items ?? collect();
                    $computedTotal = $items->reduce(
                        fn($sum, $it) => $sum + ((($it->price_cents ?? 0)/100) * (int)$it->quantity),
                        0.0
                    );
                @endphp

                <article class="order-card" id="order-{{ $order->id }}" tabindex="0" data-order-id="{{ $order->id }}">
                    <header class="order-card-head">
                        <div class="order-head-left">
                            <span class="order-label">Order</span>
                            <span class="order-number">#{{ $order->id }}</span>
                            <span class="order-date">Order placed: {{ optional($order->created_at)->format('M j, Y') }}</span>
                        </div>
                        <div class="order-head-right">
                        </div>
                    </header>

                    <div class="order-card-body">
                        <div class="order-items">
                            @foreach($items as $it)
                                @php
                                    // ---------- image ----------
                                    $imgUrl = null;

                                    if (!empty($it->product)) {
                                        $images = $it->product->images->sortByDesc('is_primary')->values();
                                        $firstImage = $images->first();
                                        if ($firstImage && !empty($firstImage->path)) {
                                            $imgUrl = preg_match('~^https?://~', $firstImage->path)
                                                ? $firstImage->path
                                                : Storage::url($firstImage->path);
                                        } elseif (!empty($it->product->image_url)) {
                                            $imgUrl = preg_match('~^https?://~', $it->product->image_url)
                                                ? $it->product->image_url
                                                : Storage::url($it->product->image_url);
                                        }
                                    }

                                    if (!$imgUrl && !empty($it->product_thumbnail)) {
                                        $imgUrl = preg_match('~^https?://~', $it->product_thumbnail)
                                            ? $it->product_thumbnail
                                            : asset($it->product_thumbnail);
                                    }

                                    if (!$imgUrl) {
                                        $imgUrl = 'https://picsum.photos/seed/'.$it->id.'/200/200';
                                    }

                                    // ---------- name ----------
                                    $product    = $it->product ?? null;
                                    $productName = $product->name
                                        ?? ($it->name ?? ('Item #'.$it->id));

                                    // ---------- color (name + hex) ----------
                                    $colorName = null;
                                    $colorHex  = null;

                                    // 1) prefer explicit color_id with product colors
                                    if (!empty($it->color_id) && $product) {
                                        $byId = $product->colors->firstWhere('id', $it->color_id);
                                        if ($byId) {
                                            $colorName = $byId->name;
                                            $colorHex  = $byId->hex ?: null;
                                        }
                                    }

                                    // 2) if still empty, try direct fields on order item
                                    if (!$colorName) {
                                        if (!empty($it->color)) {
                                            $colorName = $it->color;
                                        } elseif (!empty($it->color_name)) {
                                            $colorName = $it->color_name;
                                        }
                                    }

                                    // 3) hex directly on order item
                                    if (!empty($it->color_hex)) {
                                        $colorHex = $it->color_hex;
                                    }

                                    // 4) if we have a colorName but no hex, try matching by name on product
                                    if ($colorName && !$colorHex && $product) {
                                        $found = $product->colors->firstWhere('name', $colorName)
                                              ?: $product->colors->firstWhere('name', ucfirst($colorName));
                                        if ($found) {
                                            $colorHex = $found->hex ?: null;
                                        }
                                    }

                                    // 5) final fallback: if still nothing, use first attached product color
                                    if (!$colorName && $product && $product->colors->isNotEmpty()) {
                                        $firstColor = $product->colors->first();
                                        $colorName  = $firstColor->name;
                                        $colorHex   = $firstColor->hex ?: null;
                                    }
                                @endphp

                                <div class="order-item">
                                    <div class="item-thumb">
                                        <img src="{{ $imgUrl }}" alt="{{ $productName }}">
                                    </div>
                                    <div class="item-meta">
                                        <div class="item-title">{{ $productName }}</div>
                                        <div class="item-sub">By: {{ $it->vendor_name ?? 'CrochetByRea' }}</div>

                                        <div class="item-opts">
                                            Qty: {{ $it->quantity }}
                                            @if($colorName)
                                                <span class="item-color">
                                                    • Color:
                                                    @if($colorHex)
                                                        <span class="color-swatch"
                                                              style="display:inline-block;width:14px;height:14px;border-radius:4px;margin:0 4px;border:1px solid rgba(0,0,0,0.1);background:{{ $colorHex }};">
                                                        </span>
                                                    @endif
                                                    <span>{{ $colorName }}</span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="order-summary">
                            <div class="order-status">
                                <small class="status-label">Status</small>
                                <div class="status-value {{ Str::slug($order->status ?? 'unknown') }}">
                                    {{ $order->status_label ?? ucfirst($order->status) }}
                                </div>
                            </div>

                            <div class="order-total">
                                <small class="total-label">Total</small>
                                <div class="total-value">₱{{ number_format($computedTotal, 2) }}</div>
                            </div>
                        </div>
                    </div>

                    <footer class="order-card-foot">
                        <div class="foot-left">
                            <a href="{{ route('orders.chat.show', $order) }}" class="btn btn-outline">Open Chat</a>
                        </div>

                        <div class="foot-right">
                            @if($order->status === \App\Models\Order::COMPLETED)
                                <a href="{{ route('customer.ratings.create', $order) }}" class="btn btn-primary">Rate</a>
                            @endif
                        </div>
                    </footer>
                </article>
            @endforeach
        </div>

        <div class="orders-pagination">
            {{ $orders->onEachSide(1)->links('vendor.pagination.simple-links') }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/hover-order.js') }}"></script>
@endpush
