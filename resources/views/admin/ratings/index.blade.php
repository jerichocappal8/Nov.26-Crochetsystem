{{-- resources/views/admin/ratings/index.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Ratings — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    :root{
      --sidebar-bg:#2d3438;
      --accent:#2d9cdb;
      --muted:#8f98a1;
      --card:#ffffff;
      --radius:12px;
      --shadow:0 10px 30px rgba(20,20,30,0.06);
      --danger:#ef4444;
      --bar-bg:#eef2f7;
      --bar-fill:#2d9cdb;
    }

    *{box-sizing:border-box;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial}
    html,body{height:100%;margin:0;background:#f6f7f9;color:#111;-webkit-font-smoothing:antialiased}
    a{color:var(--accent);text-decoration:none}

    /* Layout + sidebar (same system used elsewhere) */
    .layout{display:flex;min-height:100vh;align-items:stretch}
    aside.side{width:260px;background:var(--sidebar-bg);color:#fff;padding:22px 18px;display:flex;flex-direction:column;gap:18px;transition:width .28s}
    aside.side.collapsed{width:72px}
    .brand{display:flex;gap:12px;align-items:center}
    .brand-logo img{width:46px;height:46px;border-radius:10px;object-fit:cover;border:2px solid rgba(255,255,255,0.05)}
    .brand strong{font-size:16px}
    .brand-sub{font-size:12px;color:rgba(255,255,255,0.75)}

    nav.nav{display:flex;flex-direction:column;gap:6px;margin-top:6px}
    .nav a, .nav form.logout-inline{display:flex;gap:12px;align-items:center;padding:10px;border-radius:10px;color:rgba(255,255,255,0.92);text-decoration:none;border:0;cursor:pointer}
    .nav a .icon{width:18px;height:18px;opacity:0.95}
    .nav a span{font-size:14px}
    .nav a:hover{background:rgba(255,255,255,0.03)}
    .nav a.active{background:rgba(255,255,255,0.06)}
    .separator{height:1px;background:rgba(255,255,255,0.04);margin:10px 0;border-radius:2px}
    .spacer{flex:1}
    .logout-inline button{background:transparent;border:0;color:inherit;padding:0;margin:0;display:flex;align-items:center;gap:10px;width:100%;text-align:left}
    .btn-text{font-size:13px;opacity:0.95}

    /* Main */
    main.main{flex:1;display:flex;flex-direction:column;min-height:100vh}
    header.topbar{display:flex;align-items:center;gap:14px;padding:18px 24px;background:transparent;border-bottom:1px solid rgba(0,0,0,0.04)}
    .hamburger{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;border:1px solid rgba(0,0,0,0.04);background:#fff;cursor:pointer}
    .page-title{margin:0;font-size:18px;font-weight:600}
    .shell{padding:24px;flex:1;display:flex;flex-direction:column;gap:18px}

    /* two-column area: left summary card + right reviews card */
    .two-col { display:grid; grid-template-columns: 360px 1fr; gap:18px; align-items:start; }

    .card {
      background:var(--card);
      border-radius:12px;
      padding:18px;
      box-shadow:var(--shadow);
      border:1px solid rgba(15,20,25,0.03);
      display:flex;
      flex-direction:column;
      overflow:hidden;
    }

    .summary-top { display:flex; gap:18px; align-items:center; }
    .summary-left { min-width:0; } /* soften flex overflow */
    .big { font-size:40px; font-weight:800; }
    .muted { color:var(--muted); }
    .filter .pill{padding:8px 12px;border-radius:999px;border:1px solid #eef1f4;background:#fff}

    /* distribution bars in summary */
    .dist-row { display:grid; grid-template-columns:72px 1fr 44px; gap:12px; align-items:center; margin:8px 0; }
    .bar { height:10px; background:var(--bar-bg); border-radius:999px; overflow:hidden; }
    .bar span { display:block; height:100%; background:var(--bar-fill); border-radius:999px; }

    /* reviews card: header + scrollable body */
    .reviews-card { display:flex; flex-direction:column; height: 620px; } /* fixed-ish card height */
    .reviews-head { padding-bottom:12px; border-bottom:1px solid #f1f3f5; display:flex; justify-content:space-between; align-items:center; }
    .reviews-body { padding-top:12px; overflow:auto; flex:1; } /* scrollable container */

    /* each review item */
    .review-item { display:flex; justify-content:space-between; gap:12px; padding:12px; border-radius:8px; border:1px solid #eef2f7; margin-bottom:10px; background:#fff; }
    .review-left { min-width:0; } /* allow content to shrink */
    .review-name { font-weight:700; }
    .stars { color:#f59e0b; margin-top:6px; }

    /* ✅ rating photos */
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

    /* pagination inside reviews card (kept at bottom, not sticky) */
    .reviews-footer { padding-top:10px; border-top:1px solid #f3f4f6; margin-top:8px; }

    /* smaller webkit scrollbars for reviews-body */
    .reviews-body::-webkit-scrollbar { width:10px; height:10px; }
    .reviews-body::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.12); border-radius:8px; border: 2px solid rgba(255,255,255,0.6); }
    .reviews-body::-webkit-scrollbar-track { background: transparent; }

    /* responsive: stack columns on small screens and remove fixed height */
    @media (max-width:980px) {
      .two-col { grid-template-columns:1fr; }
      .reviews-card { height: auto; }
    }

    /* defensive pagination styles */
    .pagination { display:flex; gap:8px; list-style:none; padding:0; margin:12px 0; align-items:center; }
    .pagination a, .pagination span { display:inline-flex; align-items:center; justify-content:center; padding:6px 10px; border-radius:8px; border:1px solid #eef1f4; background:#fff; color:#374151; text-decoration:none; font-size:14px; min-width:38px; height:36px; box-sizing:border-box; }
    .big-arrow,.arrow-large{display:none!important;max-width:0!important;max-height:0!important;overflow:hidden!important}

    /* ✅ Lightbox for full image preview */
    .image-lightbox {
      position:fixed;
      inset:0;
      background:rgba(0,0,0,0.75);
      display:flex;
      justify-content:center;
      align-items:center;
      z-index:9999;
    }
    .image-lightbox.hidden {
      display:none;
    }
    .image-lightbox-inner {
      position:relative;
      max-width:90%;
      max-height:90%;
    }
    .image-lightbox-img {
      max-width:100%;
      max-height:90vh;
      border-radius:12px;
      box-shadow:0 18px 50px rgba(0,0,0,0.45);
      background:#fff;
      display:block;
    }
    .image-lightbox-close {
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
</head>
<body>
  @php
      use Illuminate\Support\Facades\Storage;
  @endphp

  <div class="layout">
    {{-- Sidebar --}}
    <aside class="side" id="sidebar" aria-label="Main sidebar">
      <div class="brand" role="banner">
        <div class="brand-logo"><img src="{{ asset('/images/things/Logo1.png') }}" alt="Brand Logo"></div>
        <div>
          <strong>CrochetByRea</strong>
          <div class="brand-sub">Admin</div>
        </div>
      </div>

      <nav class="nav" role="navigation">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url()->current() }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><path d="M3 3h8v8H3V3zM13 3h8v5h-8V3zM13 10h8v11h-8V10zM3 13h8v8H3v-8z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Dashboard</span>
        </a>

        <a href="{{ Route::has('admin.inventory.index') ? route('admin.inventory.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><path d="M3 7l9-4 9 4v10l-9 4-9-4V7z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Inventory</span>
        </a>

        <a href="{{ Route::has('admin.sales.index') ? route('admin.sales.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><path d="M3 17l6-6 4 4 7-7" stroke="currentColor" stroke-width="2"/></svg>
          <span>Sales</span>
        </a>

        <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Orders</span>
        </a>

        <a href="{{ Route::has('admin.customers.index') ? route('admin.customers.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/></svg>
          <span>Customers</span>
        </a>

        <a href="{{ Route::has('admin.ratings.index') ? route('admin.ratings.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><path d="M12 3l2.5 5.1 5.6.8-4 4 1 5.8-5-2.6-5 2.6 1-5.8-4-4 5.6-.8L12 3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Ratings</span>
        </a>

        <a href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Reports</span>
        </a>
        <a href="{{ url('/admin/payment-methods/gcash/edit') }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none">
          <path d="M12 3l9 4v10l-9 4-9-4V7l9-4z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>QR Setup</span>
        </a>

        <div class="separator" aria-hidden="true"></div>

        <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : url()->current() }}" class="logout-inline" aria-label="Logout form">
          @csrf
          <button type="submit" title="Logout" aria-label="Log out">
            <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2"/><path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2"/></svg>
            <span class="btn-text">Logout</span>
          </button>
        </form>

        <div class="spacer" aria-hidden="true"></div>
      </nav>
    </aside>

    <main class="main" id="main">
      <header class="topbar" role="banner">
        <button id="sidebar-toggle" class="hamburger" aria-label="Toggle sidebar" aria-expanded="true" title="Toggle sidebar">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg>
        </button>

        <h1 class="page-title">Customer Ratings</h1>
      </header>

      <div class="shell">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <h2 style="margin:0">Customer Ratings</h2>
          <form class="filter" method="get">
            <select class="pill" name="stars" onchange="this.form.submit()">
              <option value="0" @selected((int)($stars ?? 0) === 0)>Filter: All</option>
              @for($i=5;$i>=1;$i--)
                <option value="{{ $i }}" @selected((int)($stars ?? 0) === $i)>{{ $i }} star{{ $i>1?'s':'' }}</option>
              @endfor
            </select>
          </form>
        </div>

        <div class="two-col" role="region" aria-label="Ratings overview and reviews">
          {{-- LEFT: Summary card --}}
          <aside class="card" aria-label="Ratings summary">
            <div class="summary-top">
              <div class="summary-left">
                <div class="big" aria-hidden="true">{{ number_format($avg ?? 0, 1) }}</div>
                <div class="muted">/ 5</div>
                <div class="muted" style="margin-top:8px">{{ number_format($totalReviews ?? 0) }} reviews</div>
              </div>
            </div>

            <div style="margin-top:14px">
              @foreach($dist ?? [] as $d)
                <div class="dist-row" role="group" aria-label="{{ $d['stars'] }} star distribution">
                  <div class="muted" style="font-weight:600">{{ $d['stars'] }}★</div>
                  <div class="bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int)($d['percent'] ?? 0) }}">
                    <span style="width:{{ max(0,min(100, (int)($d['percent'] ?? 0))) }}%"></span>
                  </div>
                  <div class="muted" style="text-align:right">{{ $d['count'] ?? 0 }}</div>
                </div>
              @endforeach
            </div>
          </aside>

          {{-- RIGHT: Reviews card (scrollable) --}}
          <section class="reviews-card card" aria-label="Reviews">
            <div class="reviews-head">
              <div style="font-weight:700">Reviews</div>
              <div class="muted" aria-hidden="true">{{ number_format($reviews->total() ?? (count($reviews) ?? 0)) }} shown</div>
            </div>

            <div class="reviews-body" id="reviews-body" role="list">
              @forelse($reviews as $r)
                <div class="review-item" role="listitem" aria-label="Review by {{ $r->customer->name ?? 'Anonymous' }}">
                  <div class="review-left">
                    <div class="review-name">{{ $r->customer->name ?? 'Anonymous' }}</div>
                    <div class="muted" style="margin-top:4px">{{ $r->product->name ?? '—' }}</div>
                    <div class="stars" aria-hidden="true" style="margin-top:8px">
                      @for($i=1;$i<=5;$i++)
                        {!! $i <= (int)$r->rating ? '★' : '☆' !!}
                      @endfor
                    </div>

                    @if($r->comment)
                      <div class="muted" style="margin-top:8px">{{ $r->comment }}</div>
                    @endif

                    {{-- ✅ Rating photos --}}
                    @if($r->photos && $r->photos->count())
                      <div class="review-photos">
                        @foreach($r->photos as $photo)
                          <img
                            src="{{ Storage::url($photo->file_path) }}"
                            alt="Review photo"
                            class="review-photo-thumb"
                            loading="lazy"
                            data-full="{{ Storage::url($photo->file_path) }}"
                          >
                        @endforeach
                      </div>
                    @endif
                  </div>

                  <div style="text-align:right;min-width:96px">
                    <div class="muted" style="font-size:13px">{{ optional($r->created_at)->toFormattedDateString() }}</div>
                    <div class="rating-num" style="font-weight:800;font-size:18px;margin-top:8px">
                      {{ (int)$r->rating }}
                      <span class="muted" style="font-weight:600">/ 5</span>
                    </div>
                  </div>
                </div>
              @empty
                <div class="review-item">No reviews.</div>
              @endforelse
            </div>

            <div class="reviews-footer">
              {{-- safe pagination --}}
              @if(method_exists($reviews, 'links'))
                {{ $reviews->appends(request()->only(['stars']))->links() }}
              @endif
            </div>
          </section>
        </div>
      </div>
    </main>
  </div>

  {{-- ✅ LIGHTBOX OVERLAY FOR REVIEW PHOTOS --}}
  <div id="image-lightbox" class="image-lightbox hidden">
    <div class="image-lightbox-inner">
      <button type="button" class="image-lightbox-close" aria-label="Close preview">✕</button>
      <img id="lightbox-img" class="image-lightbox-img" src="" alt="Review photo preview">
    </div>
  </div>

  <script>
    (function(){
      // Sidebar toggle
      const sidebar = document.getElementById('sidebar');
      const toggle = document.getElementById('sidebar-toggle');
      toggle?.addEventListener('click', () => {
        const collapsed = sidebar.classList.toggle('collapsed');
        toggle.setAttribute('aria-expanded', (!collapsed).toString());
      });

      // Defensive: remove any accidentally injected huge arrow elements
      document.querySelectorAll('.big-arrow, .arrow-large').forEach(el => el.remove());

      // ✅ Image lightbox logic
      const lightbox = document.getElementById('image-lightbox');
      const lightboxImg = document.getElementById('lightbox-img');
      const closeBtn = lightbox.querySelector('.image-lightbox-close');

      function openLightbox(src) {
        if (!src) return;
        lightboxImg.src = src;
        lightbox.classList.remove('hidden');
      }

      function closeLightbox() {
        lightbox.classList.add('hidden');
        lightboxImg.src = '';
      }

      document.querySelectorAll('.review-photo-thumb').forEach(img => {
        img.addEventListener('click', () => {
          const full = img.getAttribute('data-full') || img.src;
          openLightbox(full);
        });
      });

      closeBtn.addEventListener('click', closeLightbox);

      // click outside image closes
      lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) {
          closeLightbox();
        }
      });

      // ESC to close
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
          closeLightbox();
        }
      });
    })();
  </script>
</body>
</html>
