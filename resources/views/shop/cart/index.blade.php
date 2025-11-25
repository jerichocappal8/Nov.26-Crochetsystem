@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/shop/cart.css') }}">
@endpush

@php
  use Illuminate\Support\Facades\Storage;

  // subtotal
  $subtotalCents = $cartItems->sum(fn($item) => $item->quantity * ($item->product->price_cents ?? 0));
  $subtotal      = $subtotalCents / 100;

  // shipping (from controller)
  $shippingFeeCents = $shippingFeeCents ?? 0;
  $shippingFee      = $shippingFeeCents / 100;

  if (($shippingType ?? 'pickup') === 'pickup') {
      $shippingText = 'Pickup (Free)';
  } else {
      $shippingText = 'Delivery: ₱' . number_format($shippingFee, 2);
  }

  $total = $subtotal + $shippingFee;
@endphp

@section('content')
<div class="cart-page">
  <div class="cart-wrap">
      <h1 class="cart-title">Cart</h1>

      <div class="cart-grid">
          <div class="cart-items">
              @forelse($cartItems as $cartItem)
                  @php
                      $product    = $cartItem->product;
                      $firstImage = $product->images->firstWhere('is_primary', true) ?? $product->images->first();

                      if ($firstImage && !empty($firstImage->path)) {
                          $img = preg_match('~^https?://~', $firstImage->path)
                              ? $firstImage->path
                              : Storage::url($firstImage->path);
                      } elseif (!empty($product->image_url)) {
                          $img = preg_match('~^https?://~', $product->image_url)
                              ? $product->image_url
                              : Storage::url($product->image_url);
                      } else {
                          $img = 'https://picsum.photos/seed/'.$product->id.'/600/600';
                      }

                      $unitPrice = ($product->price_cents ?? 0) / 100;
                      $itemTotal = ($product->price_cents ?? 0) * $cartItem->quantity / 100;

                      $stockLevel = optional($product->inventory)->stock_level ?? 0;
                      $maxQty     = max(1, $stockLevel);
                  @endphp

                  <div class="cart-item" data-product-id="{{ $product->id }}">
                      <div class="left">
                          <img class="thumb" src="{{ $img }}" alt="{{ $product->name }}">
                          <div class="meta">
                              <p class="name">{{ $product->name }}</p>
                              <p class="small-price">₱{{ number_format($unitPrice, 2) }}</p>
                              @if(!empty($cartItem->color))
                                  <p class="color">Color: <span>{{ $cartItem->color }}</span></p>
                              @endif
                          </div>
                      </div>

                      <div class="center">
                          {{-- UPDATE QUANTITY --}}
                          <form action="{{ route('cart.update', $product->id) }}"
                                method="POST"
                                class="update-quantity-form">
                              @csrf
                              @method('PUT')

                              <label class="qty-label" for="quantity-{{ $product->id }}">Quantity</label>

                              <select name="quantity"
                                      id="quantity-{{ $product->id }}"
                                      class="qty-select">
                                  @for($i = 1; $i <= $maxQty; $i++)
                                      <option value="{{ $i }}"
                                          @if($i == $cartItem->quantity) selected @endif>
                                          {{ $i }}
                                      </option>
                                  @endfor
                              </select>

                              @if(!empty($cartItem->color))
                                  <input type="hidden" name="color" value="{{ $cartItem->color }}">
                              @endif

                              <button type="submit" class="update-btn">Update</button>
                          </form>
                      </div>

                      <div class="right">
                          <p class="price">₱{{ number_format($itemTotal, 2) }}</p>

                          {{-- REMOVE ITEM --}}
                          <form action="{{ route('cart.remove', $cartItem->id) }}"
      method="POST"
      class="remove-form">
    @csrf
    @method('DELETE')
    <button type="submit" class="remove-btn">
        <span>Remove</span>
    </button>
</form>
                      </div>
                  </div>
              @empty
                  <p class="empty">Your cart is empty.</p>
              @endforelse
          </div>

          <aside class="summary">
              <div class="summary-card">
                  <h3>Summary</h3>

                  {{-- ITEMS LIST IN SUMMARY --}}
                  @if($cartItems->count())
                      <ul class="summary-items">
                          @foreach($cartItems as $item)
                              @php
                                  $lineUnit  = ($item->product->price_cents ?? 0) / 100;
                                  $lineTotal = $lineUnit * $item->quantity;
                              @endphp
                              <li class="summary-item-row">
                                  <span class="summary-item-name">
                                      {{ $item->product->name }} × {{ $item->quantity }}
                                  </span>
                                  <span class="summary-item-amount">
                                      ₱{{ number_format($lineTotal, 2) }}
                                  </span>
                              </li>
                          @endforeach
                      </ul>
                      <div class="summary-divider"></div>
                  @endif

                  <div class="summary-line">
                      <span>Subtotal</span>
                      <span id="summary-subtotal">₱{{ number_format($subtotal, 2) }}</span>
                  </div>

                  <div class="summary-line">
                      <span>Shipping</span>
                      <span class="muted" id="shipping-text">{{ $shippingText }}</span>
                  </div>

                  {{-- SHIPPING OPTION FORM --}}
                  <form action="{{ route('cart.shipping') }}" method="POST" class="shipping-form">
                      @csrf

                      <div class="summary-divider"></div>

                      <div class="summary-line">
                          <label>
                              <input type="radio"
                                     name="shipping_type"
                                     value="pickup"
                                     {{ ($shippingType ?? 'pickup') === 'pickup' ? 'checked' : '' }}>
                              Pick up
                          </label>
                      </div>

                      <div class="summary-line">
                          <label>
                              <input type="radio"
                                     name="shipping_type"
                                     value="delivery"
                                     {{ ($shippingType ?? 'pickup') === 'delivery' ? 'checked' : '' }}>
                              Deliver
                          </label>
                      </div>


                  </form>

                  <div class="summary-divider"></div>

                  <div class="summary-total">
                      <span>Total</span>
                      <span class="total-amount" id="summary-total">₱{{ number_format($total, 2) }}</span>
                  </div>

                  <form action="{{ route('cart.checkout') }}" method="GET" class="checkout-form">
                      <button type="submit" class="checkout-btn">Check out</button>
                  </form>
              </div>
          </aside>
      </div>
  </div>

  <div class="mobile-summary-bar" role="region" aria-label="Cart summary (mobile)">
      <div class="mobile-summary-left">
          <div class="mobile-summary-text">
              <div class="mobile-sub">Total</div>
              <div class="mobile-amount" id="mobile-total">₱{{ number_format($total ?? 0, 2) }}</div>
          </div>
      </div>
      <div class="mobile-summary-right">
          <form action="{{ route('cart.checkout') }}" method="GET">
              <button type="submit" class="mobile-checkout-btn">Check out</button>
          </form>
      </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/cart.js') }}"></script>
<script src="{{ asset('js/remove.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form           = document.querySelector('.shipping-form');
    const radios         = document.querySelectorAll('input[name="shipping_type"]');
    const shippingTextEl = document.getElementById('shipping-text');
    const totalEl        = document.getElementById('summary-total');
    const mobileTotalEl  = document.getElementById('mobile-total');
    const subtotalEl     = document.getElementById('summary-subtotal');

    async function updateShipping(type) {
        try {
            const res = await fetch("{{ route('cart.shipping') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ shipping_type: type })
            });

            if (!res.ok) return;

            const data = await res.json();

            if (data.shipping_text && shippingTextEl) {
                shippingTextEl.textContent = data.shipping_text;
            }
            if (data.total_formatted && totalEl) {
                totalEl.textContent = data.total_formatted;
            }
            if (data.total_formatted && mobileTotalEl) {
                mobileTotalEl.textContent = data.total_formatted;
            }
            if (data.subtotal_formatted && subtotalEl) {
                subtotalEl.textContent = data.subtotal_formatted;
            }
        } catch (e) {
            console.error('Failed to update shipping', e);
        }
    }

    // prevent full form submit (for JS users)
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const checked = document.querySelector('input[name="shipping_type"]:checked');
            if (checked) {
                updateShipping(checked.value);
            }
        });
    }

    // change immediately when radio switches
    radios.forEach(radio => {
        radio.addEventListener('change', function () {
            updateShipping(this.value);
        });
    });
});
</script>
@endpush
