{{-- resources/views/shop/show.blade.php --}}
@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/show.css') }}">
  <style>
    /* swatch styles */
    .swatches { display:flex; gap:12px; align-items:center; margin-top:8px; flex-wrap:wrap; }
    .swatch { display:inline-flex; align-items:center; gap:8px; cursor:pointer; border-radius:8px; padding:6px 10px; border:1px solid transparent; background:transparent; transition:box-shadow .12s, border-color .12s; }
    .swatch input { display:none; }
    .swatch .dot { width:28px; height:28px; border-radius:8px; border:1px solid rgba(0,0,0,0.06); box-shadow: inset 0 1px 0 rgba(255,255,255,0.2); display:block; }
    .swatch.selected { border-color: #2d9cdb; box-shadow: 0 6px 20px rgba(45,156,219,0.06); background: linear-gradient(180deg, rgba(45,156,219,0.03), #fff); }
    .muted { color:#6b7280; }
    .label { font-weight:600; margin-bottom:6px; }
    .actions { display:flex; gap:12px; margin-top:14px; }
    .btn-ghost { background:transparent; border:1px solid #e6e9ee; padding:8px 12px; border-radius:8px; cursor:pointer; }
    .btn { padding:10px 16px; border-radius:10px; cursor:pointer; }
    .btn-primary { background:#111; color:#fff; border:none; }

    /* card look for description to match reviews */
    .info-card { margin-top:18px; padding:18px; border-radius:12px; background:#fff; box-shadow: 0 6px 20px rgba(15,23,42,0.03); }
    .info-card h3 { margin:0 0 8px 0; }
    .info-card hr { margin:12px 0 14px 0; border-color:#f1f5f9; }
    .product-desc { color:#374151; line-height:1.6; white-space:pre-wrap; }
    @media (max-width:720px) {
      .swatches { gap:8px; }
      .thumb-img { width:64px;height:64px; }
    }

    /* ===== Product reviews list ===== */
    .reviews-list { max-height: 270px; overflow-y: auto; padding-right: 6px; -webkit-overflow-scrolling: touch; }
    .reviews-list::-webkit-scrollbar { width: 10px; }
    .reviews-list::-webkit-scrollbar-thumb { background: rgba(15,23,42,0.06); border-radius: 8px; }
    @media (max-width: 480px) { .reviews-list { max-height: 220px; } }

    /* ✅ review photos (same style as admin ratings) */
    .review-photos {
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      margin-top:8px;
    }
    .review-photo-thumb {
      width:64px;
      height:64px;
      border-radius:8px;
      border:1px solid #e5e7eb;
      object-fit:cover;
      background:#f9fafb;
      cursor:pointer;
      transition:transform .15s ease, box-shadow .15s ease;
    }
    .review-photo-thumb:hover {
      transform:scale(1.05);
      box-shadow:0 4px 12px rgba(0,0,0,0.12);
    }

    /* ✅ Lightbox for full review photo preview */
    .review-image-lightbox {
      position:fixed;
      inset:0;
      background:rgba(0,0,0,0.75);
      display:flex;
      justify-content:center;
      align-items:center;
      z-index:9999;
    }
    .review-image-lightbox.hidden {
      display:none;
    }
    .review-image-lightbox-inner {
      position:relative;
      max-width:90%;
      max-height:90%;
    }
    .review-image-lightbox-img {
      max-width:100%;
      max-height:90vh;
      border-radius:12px;
      box-shadow:0 18px 50px rgba(0,0,0,0.45);
      background:#fff;
      display:block;
    }
    .review-image-lightbox-close {
      position:absolute;
      top:-10px;
      right:-10px;
      width:32px;
      height:32px;
      border-radius:999px;
      background:rgba(0,0,0,0.8);
      color:#fff;
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:18px;
      cursor:pointer;
      border:none;
    }
  </style>
@endpush

@php
  use Illuminate\Support\Facades\Storage;

  // Split product images into "general" (no color_id) and "color-specific" (has color_id)
  $allImages    = $product->images;
  $baseImages   = $allImages->whereNull('color_id')->values();
  $colorImages  = $allImages->whereNotNull('color_id')->values();

  // initial main image: prefer primary general, then any general, then any image, then fallback picsum
  $firstGeneral = $baseImages->sortByDesc('is_primary')->first();
  if ($firstGeneral && !empty($firstGeneral->path)) {
      $initialImg = preg_match('~^https?://~', $firstGeneral->path)
        ? $firstGeneral->path
        : Storage::url($firstGeneral->path);
  } else {
      $fallback = $allImages->sortByDesc('is_primary')->first();
      if ($fallback && !empty($fallback->path)) {
          $initialImg = preg_match('~^https?://~', $fallback->path)
            ? $fallback->path
            : Storage::url($fallback->path);
      } elseif (!empty($product->image_url)) {
          $initialImg = preg_match('~^https?://~', $product->image_url)
            ? $product->image_url
            : Storage::url($product->image_url);
      } else {
          $initialImg = 'https://picsum.photos/seed/'.$product->id.'/800/800';
      }
  }

  // Colors prepared for the frontend
  $colorItems = $product->colors->map(function($c) {
      return [
          'id'   => $c->id ?? null,
          'name' => (string) ($c->name ?? ($c->hex ?? '')),
          'hex'  => $c->hex ? $c->hex : null,
      ];
  })->values()->all();

  $stockLevel = optional($product->inventory)->stock_level;

  // Map: color name => [image URLs] using product_images.color_id
  $colorImageMap = [];
  if ($colorImages->isNotEmpty()) {
      $colorImages->loadMissing('color');
      foreach ($colorImages as $img) {
          $colorName = null;

          if ($img->color && $img->color->name) {
              $colorName = $img->color->name;
          } elseif ($img->color_id) {
              $match = $product->colors->firstWhere('id', $img->color_id);
              if ($match) $colorName = $match->name;
          }

          if (!$colorName) continue;

          $url = preg_match('~^https?://~', $img->path)
              ? $img->path
              : Storage::url($img->path);

          $colorImageMap[$colorName][] = $url;
      }
  }

  $hasColors = count($colorItems) > 0;
@endphp

@section('content')
<div class="wrap">
  <a class="back" href="{{ route('shop.index') }}">← Back to Shop</a>

  <div class="card">
    <div class="grid">
      <div>
        <!-- Main Image -->
        <div class="main-image" style="text-align:center;">
          <img id="main-product-img"
               src="{{ $initialImg }}"
               alt="{{ $product->name }}"
               class="img"
               style="max-width:100%;height:auto;border-radius:10px;object-fit:cover;cursor:pointer;">
          <div class="caption" style="margin-top:8px;">Can vary in color.</div>
        </div>

        <!-- Thumbnails = ONLY GENERAL IMAGES (never change on color select) -->
        @if($baseImages->isNotEmpty())
          <div class="thumbnails" id="product-thumbnails"
               style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap;justify-content:center;">
            @foreach($baseImages as $img)
              @php
                $url = preg_match('~^https?://~', $img->path) ? $img->path : Storage::url($img->path);
              @endphp
              <img src="{{ $url }}"
                   alt="Thumbnail {{ $loop->iteration }}"
                   class="thumb-img"
                   data-src="{{ $url }}"
                   style="width:80px;height:80px;object-fit:cover;border-radius:6px;cursor:pointer;border:2px solid {{ $loop->first ? '#2563eb' : 'transparent' }};">
            @endforeach
          </div>
        @endif

        {{-- Product description card (under image) --}}
        @if(!empty($product->description))
          <div class="info-card">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
              <h3 style="margin:0;">Product description</h3>
              <div class="muted" style="font-size:13px;">Details</div>
            </div>

            <hr>

            <div class="product-desc">
              {!! nl2br(e($product->description)) !!}
            </div>
          </div>
        @endif

      </div>

      <div>
        <h1>{{ $product->name }}</h1>
        <div class="muted" style="margin-bottom:6px">
          Stock: {{ $stockLevel ?? '—' }}
        </div>
        <div class="price">₱{{ number_format(($product->price_cents ?? 0)/100, 2) }}</div>

        <div class="row" style="margin-top:12px">
          <div style="min-width:72px">
            <div class="label">Color*</div>
          </div>

          <div style="flex:1">
            @if($hasColors)
              <div class="swatches" id="product-swatches" role="radiogroup" aria-label="Choose a color">
                @foreach($colorItems as $i => $c)
                  @php $hex = $c['hex'] ?: ''; @endphp
                  <label class="swatch"
                         data-id="{{ $c['id'] }}"
                         data-name="{{ e($c['name']) }}"
                         data-hex="{{ $hex }}">
                    <input type="radio"
                           name="color_local"
                           value="{{ e($c['name']) }}"
                           aria-label="{{ e($c['name']) }}">
                    <span class="dot" style="background: {{ $hex ?: 'transparent' }}; {{ $hex ? '' : 'border:1px dashed #cbd5e1' }}"></span>
                    <span class="muted" style="font-size:13px">{{ $c['name'] }}</span>
                  </label>
                @endforeach
              </div>
              <div class="muted" style="font-size:12px;margin-top:4px;">Please choose a color before adding to cart.</div>
            @else
              <div class="muted">No color options for this product.</div>
            @endif
          </div>
        </div>

        <div class="row" style="margin-top:12px">
          <label class="label" for="qty">Quantity*</label>
          <input
            id="qty"
            class="qty"
            type="number"
            min="1"
            @if($stockLevel) max="{{ $stockLevel }}" @endif
            step="1"
            value="1"
            inputmode="numeric"
            style="width:84px;padding:8px;border-radius:8px;border:1px solid #e6eef6;"
          >
        </div>

        {{-- Add to cart / buy now form --}}
        <form action="{{ route('cart.add') }}" method="POST" id="add-to-cart-form">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">
          <input type="hidden" name="color" id="selectedColor" value="">
          <input type="hidden" name="color_id" id="selectedColorId" value="">
          <input type="hidden" name="color_hex" id="selectedColorHex" value="">
          <input type="hidden" name="quantity" id="selectedQuantity" value="1">
          <input type="hidden" name="buy_now" id="buyNowFlag" value="0">

          <div class="actions">
            <button class="btn btn-primary" type="submit">Add to Cart</button>
            <button class="btn btn-ghost" type="button" id="buy-now">Buy Now</button>
          </div>
        </form>

        <details style="margin-top:18px">
          <summary>No Return and Refund Policy</summary>
          <div class="policy">
            At On The Thread, each piece is handmade. We don’t accept returns or refunds once an order is placed.
            Minor color differences may occur. Same-day cancellations only; message before midnight of your order date.
          </div>
        </details>

        <details>
          <summary>Shipping Info</summary>
          <div class="policy">
            Standard shipping timelines apply. Add your address at checkout to see options and rates.
          </div>
        </details>

        {{-- Reviews --}}
        @php
          $reviewsToShow = $filteredReviews ?? ($product->reviews ?? collect());
          $productAvgLocal = $productAvg ?? ($reviewsToShow->count() ? round($reviewsToShow->avg('rating'), 2) : null);
          $productReviewsCountLocal = $productReviewsCount ?? $reviewsToShow->count();
        @endphp

        <div class="card" style="margin-top:18px;padding:18px;">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
            <h3 style="margin:0;">Customer reviews</h3>

            <div style="text-align:right;">
              @if($productReviewsCountLocal)
                <div style="font-weight:700;font-size:16px;">
                  {{ $productAvgLocal ?? '—' }} / 5
                </div>
                <div class="muted" style="font-size:13px;">
                  {{ $productReviewsCountLocal }} review{{ $productReviewsCountLocal > 1 ? 's' : '' }}
                </div>
              @else
                <div class="muted">No reviews yet.</div>
              @endif
            </div>
          </div>

          <hr style="margin:12px 0 14px 0;border-color:#f1f5f9;">

          <div class="reviews-list" role="region" aria-label="Product reviews">
            @forelse($reviewsToShow as $rev)
              <div style="border-top:1px solid #f1f5f9;padding:12px 0;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                  <div style="display:flex;align-items:center;gap:10px;">
                    <div style="font-weight:600;">{{ optional($rev->customer)->name ?? 'Anonymous' }}</div>
                    <div class="muted" style="font-size:13px;">• {{ $rev->created_at->diffForHumans() }}</div>
                  </div>

                  <div style="font-size:14px;">
                    @for ($i = 1; $i <= 5; $i++)
                      @if($i <= $rev->rating)
                        <span style="font-weight:700;">★</span>
                      @else
                        <span style="color:#e6e9ee;">★</span>
                      @endif
                    @endfor
                    <span class="muted" style="margin-left:8px;font-size:13px;">{{ $rev->rating }}/5</span>
                  </div>
                </div>

                @if($rev->comment)
                  <div style="margin-top:8px;white-space:pre-wrap;">{{ $rev->comment }}</div>
                @endif

                {{-- ✅ Review photos on product page --}}
                @if($rev->photos && $rev->photos->count())
                  <div class="review-photos">
                    @foreach($rev->photos as $photo)
                      @php
                        $photoUrl = Storage::url($photo->file_path);
                      @endphp
                      <img
                        src="{{ $photoUrl }}"
                        alt="Customer review photo"
                        class="review-photo-thumb"
                        loading="lazy"
                        data-full="{{ $photoUrl }}"
                      >
                    @endforeach
                  </div>
                @endif
              </div>
            @empty
              <div class="muted">No reviews yet.</div>
            @endforelse
          </div>
        </div>
        {{-- end reviews block --}}

      </div>
    </div>
  </div>
</div>

{{-- ✅ Lightbox overlay for product review photos --}}
<div id="prod-review-lightbox" class="review-image-lightbox hidden">
  <div class="review-image-lightbox-inner">
    <button type="button" class="review-image-lightbox-close" aria-label="Close preview">✕</button>
    <img id="prod-review-lightbox-img" class="review-image-lightbox-img" src="" alt="Review photo preview">
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const hasColors            = @json($hasColors);
  const swatchesContainer     = document.getElementById('product-swatches');
  const selectedColorInput    = document.getElementById('selectedColor');
  const selectedColorIdInput  = document.getElementById('selectedColorId');
  const selectedColorHexInput = document.getElementById('selectedColorHex');
  const qtyInput              = document.getElementById('qty');
  const selectedQuantityInput = document.getElementById('selectedQuantity');
  const addToCartForm         = document.getElementById('add-to-cart-form');
  const buyNowBtn             = document.getElementById('buy-now');
  const buyNowFlag            = document.getElementById('buyNowFlag');

  const mainImg         = document.getElementById('main-product-img');
  const thumbsContainer = document.getElementById('product-thumbnails');

  // color => [image URLs] from server
  const colorImageMap   = @json($colorImageMap ?? []);

  // base (general) main image + thumb urls
  const baseMainSrc = mainImg ? mainImg.src : null;
  const baseThumbUrls = [];

  // Wire up existing thumbnails (only general ones)
  if (thumbsContainer) {
    const thumbEls = Array.from(thumbsContainer.querySelectorAll('.thumb-img'));
    thumbEls.forEach((img, idx) => {
      const url = img.dataset.src || img.src;
      if (url) baseThumbUrls.push(url);

      img.addEventListener('click', function () {
        if (mainImg) mainImg.src = url;
        thumbEls.forEach(t => t.style.border = '2px solid transparent');
        img.style.border = '2px solid #2563eb';
      });
    });
  }

  function stringToColor(str){
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
      hash = str.charCodeAt(i) + ((hash << 5) - hash);
    }
    let color = '#';
    for (let i = 0; i < 3; i++) {
      const value = (hash >> (i * 8)) & 0xFF;
      color += ('00' + value.toString(16)).slice(-2);
    }
    return color;
  }

  // swatches behaviour
  if (swatchesContainer) {
    const swatches = Array.from(swatchesContainer.querySelectorAll('.swatch'));
    swatches.forEach((label) => {
      const dot    = label.querySelector('.dot');
      const dataHex= (label.dataset.hex || '').trim();
      const name   = (label.dataset.name || '').trim();

      const colorVal = dataHex || (name ? stringToColor(name) : '#ddd');
      if (dot) {
        dot.style.background = colorVal;
        dot.style.border = dataHex ? '1px solid rgba(0,0,0,0.06)' : '1px dashed #cbd5e1';
      }

      label.addEventListener('click', function () {
        swatches.forEach(s => s.classList.remove('selected'));
        label.classList.add('selected');

        const radio = label.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;

        const id  = label.dataset.id || '';
        const nm  = label.dataset.name || (radio ? radio.value : '');
        const hex = label.dataset.hex || '';

        if (selectedColorInput)    selectedColorInput.value    = nm;
        if (selectedColorIdInput)  selectedColorIdInput.value  = id;
        if (selectedColorHexInput) selectedColorHexInput.value = hex;

        // swap ONLY the main image; thumbnails stay as general images
        const imgs = (nm && colorImageMap[nm]) ? colorImageMap[nm] : [];
        if (mainImg) {
          if (imgs && imgs.length) {
            mainImg.src = imgs[0];
          } else if (baseMainSrc) {
            mainImg.src = baseMainSrc;
          } else if (baseThumbUrls.length) {
            mainImg.src = baseThumbUrls[0];
          }
        }
      });
    });

    // pre-checked radio (if any)
    const checked = swatchesContainer.querySelector('input[type="radio"]:checked');
    if (checked) {
      const parent = checked.closest('.swatch');
      if (parent) {
        parent.classList.add('selected');
        const nm  = parent.dataset.name || checked.value || '';
        const id  = parent.dataset.id || '';
        const hex = parent.dataset.hex || '';

        if (selectedColorInput)    selectedColorInput.value    = nm;
        if (selectedColorIdInput)  selectedColorIdInput.value  = id;
        if (selectedColorHexInput) selectedColorHexInput.value = hex;

        const imgs = (nm && colorImageMap[nm]) ? colorImageMap[nm] : [];
        if (imgs && imgs.length && mainImg) {
          mainImg.src = imgs[0];
        }
      }
    }
  } else {
    if (selectedColorInput)    selectedColorInput.value    = '';
    if (selectedColorIdInput)  selectedColorIdInput.value  = '';
    if (selectedColorHexInput) selectedColorHexInput.value = '';
  }

  // Keep quantity in sync + never exceed stock
  if (qtyInput && selectedQuantityInput) {
    const maxStock = parseInt(qtyInput.getAttribute('max'), 10) || null;

    function normalizeQty() {
      let v = parseInt(qtyInput.value, 10) || 1;
      if (v < 1) v = 1;
      if (maxStock && v > maxStock) v = maxStock;

      qtyInput.value = v;
      selectedQuantityInput.value = v;
      return v;
    }

    qtyInput.addEventListener('input', normalizeQty);
    normalizeQty();
  }

  // Form submit: ensure latest values, quantity, and color (if required)
  if (addToCartForm) {
    addToCartForm.addEventListener('submit', function (e) {
      if (hasColors && selectedColorInput && !selectedColorInput.value) {
        e.preventDefault();
        alert('Please choose a color first.');
        return false;
      }

      if (qtyInput && selectedQuantityInput) {
        let v = parseInt(qtyInput.value, 10) || 1;
        const maxStock = parseInt(qtyInput.getAttribute('max'), 10) || null;
        if (v < 1) v = 1;
        if (maxStock && v > maxStock) v = maxStock;
        qtyInput.value = v;
        selectedQuantityInput.value = v;
      }
      if (selectedColorIdInput && (selectedColorIdInput.value === null || selectedColorIdInput.value === undefined)) {
        selectedColorIdInput.value = '';
      }
      if (selectedColorHexInput && (selectedColorHexInput.value === null || selectedColorHexInput.value === undefined)) {
        selectedColorHexInput.value = '';
      }
      if (buyNowFlag) {
        if (buyNowFlag.value !== '1') {
          buyNowFlag.value = '0';
        }
      }
    });
  }

  // Buy Now
  if (buyNowBtn) {
    buyNowBtn.addEventListener('click', function () {
      if (!addToCartForm) return;

      if (hasColors && selectedColorInput && !selectedColorInput.value) {
        alert('Please choose a color first.');
        return;
      }

      if (buyNowFlag) buyNowFlag.value = '1';

      if (typeof addToCartForm.requestSubmit === 'function') {
        addToCartForm.requestSubmit();
      } else {
        addToCartForm.submit();
      }
    });
  }

  // ✅ Review image lightbox on product page
  const reviewLightbox     = document.getElementById('prod-review-lightbox');
  const reviewLightboxImg  = document.getElementById('prod-review-lightbox-img');
  const reviewLightboxClose= reviewLightbox ? reviewLightbox.querySelector('.review-image-lightbox-close') : null;

  function openReviewLightbox(src) {
    if (!reviewLightbox || !reviewLightboxImg || !src) return;
    reviewLightboxImg.src = src;
    reviewLightbox.classList.remove('hidden');
  }

  function closeReviewLightbox() {
    if (!reviewLightbox || !reviewLightboxImg) return;
    reviewLightbox.classList.add('hidden');
    reviewLightboxImg.src = '';
  }

  document.querySelectorAll('.review-photo-thumb').forEach(img => {
    img.addEventListener('click', () => {
      const full = img.getAttribute('data-full') || img.src;
      openReviewLightbox(full);
    });
  });

  if (reviewLightboxClose) {
    reviewLightboxClose.addEventListener('click', closeReviewLightbox);
  }
  if (reviewLightbox) {
    reviewLightbox.addEventListener('click', (e) => {
      if (e.target === reviewLightbox) {
        closeReviewLightbox();
      }
    });
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && reviewLightbox && !reviewLightbox.classList.contains('hidden')) {
      closeReviewLightbox();
    }
  });

});
</script>
@endpush

@push('scripts')
<script src="{{ asset('js/image.js') }}" defer></script>
@endpush
@push('scripts')
<script src="{{ asset('js/cart-notice.js') }}" defer></script>
@endpush
