@extends('layouts.app')

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
@endpush

@php
  use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="shop-wrap">
  <h1 class="shop-title">All Products</h1>

  <div class="shop-grid">
    {{-- Sidebar: keep structure but add data-url and id for JS --}}
    <aside class="sidebar" id="shopSidebar" aria-label="Product categories">
      <h3>Browse by</h3>
      <a href="{{ route('shop.index') }}"
         data-url="{{ route('shop.index') }}"
         class="{{ request('category') ? '' : 'active' }}">All products</a>

      @foreach($categories as $c)
        <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category'=>$c])) }}"
           data-url="{{ route('shop.index', array_merge(request()->except('page'), ['category'=>$c])) }}"
           class="{{ $category===$c ? 'active' : '' }}">{{ $c }}</a>
      @endforeach
    </aside>

    <main id="shopMain">
      {{-- Filters remain unchanged (server-side fallback still works) --}}
      <form class="filters" method="get" action="{{ route('shop.index') }}">
        <input type="search" name="q" placeholder="Search products…" value="{{ $q }}">
        <select name="sort">
          <option value="new" @selected($sort==='new')>Newest</option>
          <option value="price_asc" @selected($sort==='price_asc')>Price: Low → High</option>
          <option value="price_desc" @selected($sort==='price_desc')>Price: High → Low</option>
        </select>
        <input type="hidden" name="category" value="{{ $category }}">
        <button type="submit">Apply</button>
        @if(request()->hasAny(['q','category','sort']))
          <a class="btn-reset" href="{{ route('shop.index') }}">Reset</a>
        @endif
      </form>

      {{-- Product container: JS will replace innerHTML of this element on category click --}}
      <div id="productContainer">
        @if($products->count() === 0)
          <div class="card"><p>No products found.</p></div>
        @else
          <div class="grid" id="productGrid">
            @foreach($products as $p)
              @php
                $inv = $p->inventory;
                $stock = $inv->stock_level ?? 0;
                $price = number_format(($p->price_cents ?? 0) / 100, 2);

                if ($stock <= 0) {
                    $status = 'out_of_stock';
                    $badgeClass = 'badge-out';
                    $badgeLabel = 'Out of Stock';
                } elseif ($stock <= 5) {
                    $status = 'low';
                    $badgeClass = 'badge-warn';
                    $badgeLabel = 'Low Stock';
                } else {
                    $status = 'in_stock';
                    $badgeClass = 'badge-in';
                    $badgeLabel = 'In Stock';
                }

                $firstImage = $p->images->firstWhere('is_primary', true) ?? $p->images->first();
                if ($firstImage && !empty($firstImage->path)) {
                    $img = preg_match('~^https?://~', $firstImage->path) ? $firstImage->path : Storage::url($firstImage->path);
                } elseif (!empty($p->image_url)) {
                    $img = preg_match('~^https?://~', $p->image_url) ? $p->image_url : Storage::url($p->image_url);
                } else {
                    $img = 'https://picsum.photos/seed/'.$p->id.'/600/600';
                }

                // Determine product average rating (1) prefer loaded relation, (2) fallback to DB query
                $avgRating = null;
                $reviewsCount = 0;

                if (isset($p->reviews) && $p->reviews instanceof \Illuminate\Support\Collection) {
                    $reviewsCount = $p->reviews->count();
                    $avgRating = $reviewsCount ? round($p->reviews->avg('rating'), 1) : null;
                } else {
                    // fallback: small DB query per product (ok for small catalog)
                    $avg = \App\Models\Review::where('product_id', $p->id)->avg('rating');
                    if ($avg !== null) {
                        $avgRating = round($avg, 1);
                        $reviewsCount = \App\Models\Review::where('product_id', $p->id)->count();
                    }
                }

                // stars to render: round to nearest integer for star icons
                $roundedStars = $avgRating ? (int) round($avgRating) : 0;
              @endphp

              @if($stock > 0)
                <a class="card" href="{{ route('shop.show', $p) }}">
              @else
                <div class="card disabled" aria-disabled="true">
              @endif

                <img class="img"
                     src="{{ $img }}"
                     alt="{{ $p->name }}"
                     onerror="this.onerror=null;this.src='https://picsum.photos/seed/{{ $p->id }}/600/600';">

                <div class="top">
                  <div class="name">{{ $p->name }}</div>
                  <div class="price">₱{{ $price }}</div>
                </div>

                <div class="muted">Category: {{ $p->category ?? '—' }}</div>

                <div class="muted">
                  Stock:
                  @if($stock > 0)
                    {{ $stock }}
                  @else
                    <span class="out-text">Out of Stock</span>
                  @endif
                </div>

                {{-- Average rating display --}}
                <div style="margin-top:8px;display:flex;align-items:center;gap:8px;">
                  <div class="stars" aria-hidden="true" style="font-size:14px;line-height:1;">
                    @for ($i = 1; $i <= 5; $i++)
                      @if ($i <= $roundedStars)
                        <span style="color:#f5b50a;">★</span>
                      @else
                        <span style="color:#e6e9ee;">☆</span>
                      @endif
                    @endfor
                  </div>

                  <div style="font-size:13px;color:#374151;">
                    @if($avgRating)
                      <strong style="font-weight:700;">{{ number_format($avgRating, 1) }}</strong>
                      <span class="muted" style="margin-left:6px;">({{ $reviewsCount }} review{{ $reviewsCount > 1 ? 's' : '' }})</span>
                    @else
                      <span class="muted">No ratings yet</span>
                    @endif
                  </div>
                </div>

                <div class="badge {{ $badgeClass }}">{{ $badgeLabel }}</div>

              @if($stock > 0)
                </a>
              @else
                </div>
              @endif
            @endforeach
          </div>

          {{-- Pagination: keep it in productContainer so AJAX can replace it too --}}
          <nav class="pagination">
            {{ $products->links() }}
          </nav>
        @endif
      </div>
    </main>
  </div>
</div>

{{-- ⭐ Ratings Carousel Section (unchanged) --}}
@if($totalReviews > 0)
  <section class="ratings-carousel-wrap" aria-label="Customer reviews" style="margin-top:4rem;padding:2rem 0;background:#fafafa;">
    <div style="text-align:center;margin-bottom:1rem;">
      <h2 class="mb-3">Customer Reviews</h2>
      <p>
        <strong style="font-size:1.3rem;">⭐ {{ number_format($average,1) }}</strong>
        <span style="color:#777;">average from {{ $totalReviews }} reviews</span>
      </p>
    </div>

    <div class="review-carousel">
      <button class="carousel-btn prev" aria-label="Previous review">‹</button>

      <div class="carousel-viewport" aria-live="polite">
        <div class="carousel-track">
          @foreach($reviews as $rev)
            <article class="review-card" role="group" aria-roledescription="slide" aria-label="Review by {{ $rev->customer->name ?? 'Anonymous' }}">
              <div class="review-stars" aria-hidden="true">
                @for($i=1;$i<=5;$i++)
                  {!! $i <= $rev->rating ? '★' : '☆' !!}
                @endfor
              </div>
              <div class="review-meta">
                <strong class="review-author">{{ $rev->customer->name ?? 'Anonymous' }}</strong>
                @if($rev->product)
                  <div class="review-product"><em>on {{ $rev->product->name }}</em></div>
                @endif
              </div>
              <p class="review-body">{{ $rev->comment ? e($rev->comment) : 'No comment left.' }}</p>
            </article>
          @endforeach
        </div>
      </div>

      <button class="carousel-btn next" aria-label="Next review">›</button>
    </div>

    <div class="carousel-dots" aria-hidden="false" style="text-align:center;margin-top:1rem;">
      @for($i=0;$i < ceil($reviews->count() / 3); $i++)
        <button class="dot" data-index="{{ $i }}" aria-label="Go to review group {{ $i + 1 }}"></button>
      @endfor
    </div>
  </section>
@endif

<section class="thanks">
  <div class="thanks__inner">
    <h2 class="thanks__title">THANK YOU FOR SHOPPING</h2>

    <p class="thanks__intro">
      Crochetbyrea, we are dedicated to making your experience with us exceptional.
      Your feedback and satisfaction are at the core of everything we do. If there’s ever anything we can do to better serve you, please don’t hesitate to reach out.
    </p>

    <p class="thanks__quote">
      “Thank you once again for being a valued member of the Crochetbyrea community.
      We look forward to continuing to serve you with style, quality, and care.”  
    </p>

    <div class="thanks__follow">
      <div class="thanks__follow-text">Follow Us @</div>
      <div class="thanks__icons">
        <a href="https://www.instagram.com/crochetbyrea/" target="_blank" aria-label="Instagram">
          <img src="/images/things/instagram.png" alt="Instagram" class="thanks__icon">
        </a>
        <a href="https://www.facebook.com/profile.php?id=61555743067727" target="_blank" aria-label="Facebook">
          <img src="/images/things/facebook.png" alt="Messenger" class="thanks__icon">
        </a>
      </div>
    </div>
  </div>
</section>

@push('scripts')
  {{-- AJAX category loader (create public/js/shop.js as shown below) --}}
  <script src="{{ asset('js/shop.js') }}" defer></script>
  <script src="{{ asset('js/shop-carousel.js') }}" defer></script>
@endpush

@endsection
