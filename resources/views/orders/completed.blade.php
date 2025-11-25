@extends('layouts.app')

@section('title', 'Order Completed')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/customer/orders/order-completed.css') }}">
@endpush

@section('content')
<div class="order-completed-wrap">
  <div class="hero" role="region" aria-labelledby="completedTitle">
    <div class="check-wrap" aria-hidden="true">
      <svg class="check-svg" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" role="img" aria-hidden="true">
        <circle cx="32" cy="32" r="26" class="check-circle"></circle>
        <path d="M20 34 L28 42 L44 24" class="check-tick"></path>
      </svg>
    </div>

    <div class="hero-body">
      <h1 id="completedTitle">Thank you — your order is confirmed!</h1>
      <p class="muted">We've received your order and sent a confirmation to your email. We'll notify you when it ships.</p>

      <div class="meta" aria-hidden="false">
        <span class="chip">Secure payment</span>
        <span class="chip">Fast delivery</span>
      </div>

      <div class="actions" style="margin-top:12px;">
        <a href="{{ route('shop.index') }}" class="btn primary" rel="nofollow">Continue shopping</a>
        <a href="{{ route('orders.index') }}" class="btn ghost">View my orders</a>
      </div>
    </div>
  </div>

  <div class="content" aria-live="polite">
    <section class="card order-info" aria-label="Order information">
      <h3>Order details</h3>

      @php
        $orderNumber = $order->number ?? session('order_number') ?? null;
        $orderTotal = $order->total ?? null;
        $orderDate = isset($order->created_at) ? $order->created_at->format('F j, Y') : (\Carbon\Carbon::now()->format('F j, Y'));
      @endphp

      @if($orderNumber)
        <div class="order-number" style="margin-top:8px">
          <div class="order-code" id="orderCode">{{ $orderNumber }}</div>
          <button id="copyBtn" class="btn ghost" type="button" aria-describedby="copyHint">Copy order #</button>
          <span id="copyNotice" class="copied-notice" role="status" aria-live="polite">Copied!</span>
        </div>
      @endif

      <div class="muted" style="margin-top:12px">
        <div><strong>Date:</strong> {{ $orderDate }}</div>
        @if($orderTotal)
          <div><strong>Total:</strong> ₱{{ number_format($orderTotal/100, 2) }}</div>
        @endif
      </div>

      <p class="support muted" style="margin-top:12px">
        Questions? Contact us on
        <a href="https://www.instagram.com/crochetbyrea/" target="_blank" rel="noopener noreferrer" class="link-accent">Instagram</a>
        or message us directly in your
        <a href="{{ isset($order) ? route('orders.chat.show', $order) : route('orders.index') }}" class="link-accent">order chat</a>
        for updates.
      </p>
    </section>

    <aside class="card" aria-label="Next steps">
      <h3>What's next</h3>
      <ol class="next-list">
        <li>We'll process your order and prepare it for shipment.</li>
        <li>If you need help, reply to your order confirmation email or contact support.</li>
      </ol>

      <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap">
        <a href="{{ route('orders.index') }}" class="btn ghost">Track order</a>
        <a href="{{ route('shop.index') }}" class="btn primary">Keep shopping</a>
      </div>
    </aside>
  </div>
</div>

<!-- Confetti canvas -->
<canvas id="confettiCanvas" aria-hidden="true"></canvas>
@endsection

@push('scripts')
<script src="{{ asset('js/order-completed.js') }}" defer></script>
@endpush
