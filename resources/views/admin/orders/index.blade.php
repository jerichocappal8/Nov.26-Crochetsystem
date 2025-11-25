{{-- resources/views/admin/orders-singlefile.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Orders — CrochetByRea Admin</title>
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
    }
    *{box-sizing:border-box;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial}
    html,body{height:100%;margin:0;background:#f6f7f9;color:#111;-webkit-font-smoothing:antialiased}

    /* Layout */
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
    .shell{padding:24px}

    /* Orders card */
    .obox{background:var(--card);border-radius:12px;padding:18px;box-shadow:var(--shadow);border:1px solid rgba(15,20,25,0.03)}
    .otop{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px}
    .osearch input[type="search"]{padding:10px 14px;border-radius:999px;border:1px solid #eef1f4;background:#fbfbfd;min-width:320px;outline:0}
    table.table{width:100%;border-collapse:collapse}
    table.table thead th{font-weight:700;text-align:left;padding:12px 10px;border-bottom:1px solid #eef2f7;color:#374151}
    table.table tbody td{padding:14px 10px;border-bottom:1px solid #f3f4f6;color:#4b5563;vertical-align:middle}
    table.table tbody tr{transition:background .12s,transform .12s}
    table.table tbody tr:hover{background:linear-gradient(90deg, rgba(45,156,219,0.02), rgba(255,255,255,0));transform:translateY(-1px)}

    .chip{display:inline-block;padding:6px 10px;border-radius:999px;font-size:13px}
    .chip-pending{background:#fff7e6;color:#a16207;border:1px solid #ffe8b5}
    .chip-shipped{background:#e7f5ff;color:#0b69ff;border:1px solid #d6ecff}
    .chip-canceled{background:#fff0f0;color:#d9534f;border:1px solid #ffd6d6}

    a.link{color:var(--accent);text-decoration:underline}

    /* Default pagination (Laravels) – kept but normalized */
    .pagination {
      display: flex;
      gap: 8px;
      list-style: none;
      padding: 0;
      margin: 12px 0;
      align-items: center;
    }
    .pagination li { display: inline-block; }
    .pagination a,
    .pagination span {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 6px 10px;
      border-radius: 8px;
      border: 1px solid #eef1f4;
      background: #fff;
      color: #374151;
      text-decoration: none;
      font-size: 14px;
      min-width: 38px;
      height: 36px;
      box-sizing: border-box;
    }
    .pagination svg,
    .pagination img {
      width: 16px !important;
      height: 16px !important;
      max-width: 18px !important;
      max-height: 18px !important;
      display: inline-block;
      vertical-align: middle;
    }
    .big-arrow,
    .arrow-large {
      display: none !important;
      max-width: 0 !important;
      max-height: 0 !important;
      overflow: hidden !important;
    }

    /* Custom orders pagination wrapper + pills */
    .orders-pagination {
      margin-top: 18px;
      display: flex;
      justify-content: center;
    }

    .orders-pagination-nav {
      display: inline-block;
    }

    .orders-pagination-list {
      list-style: none;
      display: flex;
      gap: 6px;
      padding: 0;
      margin: 0;
    }

    .orders-page a,
    .orders-page span {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 32px;
      height: 32px;
      padding: 0 10px;
      border-radius: 999px;
      border: 1px solid #e5e7eb;
      font-size: 14px;
      color: #374151;
      text-decoration: none;
      background: #fff;
      transition: background .12s, color .12s, border-color .12s;
    }

    .orders-page a:hover {
      background: #111827;
      color: #fff;
      border-color: #111827;
    }

    .orders-page.active span {
      background: #16a34a;
      color: #fff;
      border-color: #16a34a;
      font-weight: 600;
    }

    .orders-page.disabled span {
      opacity: 0.4;
      cursor: default;
    }

    /* responsive */
    @media (max-width:840px){
      .otop{flex-direction:column;align-items:flex-start;gap:10px}
      .osearch input[type="search"]{min-width:200px}
      table.table thead th:nth-child(4),
      table.table tbody td:nth-child(4){display:none}
    }
  </style>
</head>
<body>
  <div class="layout">
    {{-- Sidebar with logout under Reports --}}
    <aside class="side" id="sidebar" aria-label="Main sidebar">
      <div class="brand" role="banner">
        <div class="brand-logo">
          <img src="{{ asset('/images/things/Logo1.png') }}" alt="Brand Logo">
        </div>
        <div>
          <strong>CrochetByRea</strong>
          <div class="brand-sub">Admin</div>
        </div>
      </div>

      <nav class="nav" role="navigation">
        <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url()->current() }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none"><path d="M3 3h8v8H3V3zM13 3h8v5h-8V3zM13 10h8v11h-8V10zM3 13h8v8H3v-8z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Dashboard</span>
        </a>

        <a href="{{ Route::has('admin.inventory.index') ? route('admin.inventory.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none"><path d="M3 7l9-4 9 4v10l-9 4-9-4V7z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Inventory</span>
        </a>

        <a href="{{ Route::has('admin.sales.index') ? route('admin.sales.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none"><path d="M3 17l6-6 4 4 7-7" stroke="currentColor" stroke-width="2"/></svg>
          <span>Sales</span>
        </a>

        <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Orders</span>
        </a>

        <a href="{{ Route::has('admin.customers.index') ? route('admin.customers.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/></svg>
          <span>Customers</span>
        </a>

        <a href="{{ Route::has('admin.ratings.index') ? route('admin.ratings.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none"><path d="M12 3l2.5 5.1 5.6.8-4 4 1 5.8-5-2.6-5 2.6 1-5.8-4-4 5.6-.8L12 3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Ratings</span>
        </a>

        <a href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Reports</span>
        </a>

        <a href="{{ url('/admin/payment-methods/gcash/edit') }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none">
            <path d="M12 3l9 4v10l-9 4-9-4V7l9-4z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>QR Setup</span>
        </a>

        <div class="separator" aria-hidden="true"></div>

        <form method="POST"
              action="{{ Route::has('admin.logout') ? route('admin.logout') : url()->current() }}"
              class="logout-inline"
              aria-label="Logout form">
          @csrf
          <button type="submit" title="Logout" aria-label="Log out">
            <svg class="icon" viewBox="0 0 24 24" fill="none" width="18" height="18">
              <path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2"/>
              <path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span class="btn-text">Logout</span>
          </button>
        </form>

        <div class="spacer" aria-hidden="true"></div>
      </nav>
    </aside>

    <main class="main" id="main">
      <header class="topbar" role="banner">
        <button id="sidebar-toggle" class="hamburger" aria-label="Toggle sidebar" aria-expanded="true" title="Toggle sidebar">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
            <path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/>
          </svg>
        </button>

        <h1 class="page-title">Orders</h1>
      </header>

      <div class="shell">
        <div class="obox" role="region" aria-label="Orders list">
          <div class="otop">
            <div style="font-weight:600">Recent Orders</div>

            <form id="search-form" method="get" class="osearch" role="search" aria-label="Search orders">
              <input id="order-search"
                     type="search"
                     name="q"
                     value="{{ $q ?? '' }}"
                     placeholder="Search (id, name, status)"
                     autocomplete="off">
            </form>
          </div>

          <table id="orders-table" class="table" role="table" aria-label="Orders table">
            <thead>
              <tr>
                <th style="width:120px">Order ID</th>
                <th>Customer</th>
                <th style="width:160px">Status</th>
                <th style="width:220px">Date</th>
              </tr>
            </thead>

            <tbody>
              @forelse($orders as $o)
                @php
                  $status = strtolower(str_replace(' ','_', $o->status ?? 'pending'));
                  $label  = ucfirst(str_replace('_',' ', $status));
                  $chip   = match($status){
                    'shipped','in_transit' => 'chip-shipped',
                    'canceled','cancelled' => 'chip-canceled',
                    default => 'chip-pending',
                  };
                  $customerName = $o->customer->name ?? ($o->customer_name ?? '—');
                  $dateText = optional($o->created_at)->toFormattedDateString() ?? ($o->date ?? '—');
                @endphp

                <tr tabindex="0"
                    data-id="{{ $o->id }}"
                    data-customer="{{ strtolower($customerName) }}"
                    data-status="{{ $status }}"
                    data-date="{{ optional($o->created_at)->toDateString() ?? '' }}">
                  <td>
                    <a class="link" href="{{ route('admin.orders.show',$o) }}">#{{ $o->id }}</a>
                  </td>

                  <td>{{ $customerName }}</td>

                  <td><span class="chip {{ $chip }}">{{ $label }}</span></td>

                  <td class="ad-muted">{{ $dateText }}</td>
                </tr>
              @empty
                <tr><td colspan="4">No orders.</td></tr>
              @endforelse
            </tbody>
          </table>

          <div class="orders-pagination">
            {{ $orders->onEachSide(1)->links('vendor.pagination.simple-links') }}
          </div>
        </div>
      </div>
    </main>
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

      // Debounced client-side search (visual filter)
      const searchInput = document.getElementById('order-search');
      let timer = null;

      function filter(q){
        const term = (q || '').trim().toLowerCase();
        document.querySelectorAll('#orders-table tbody tr').forEach(tr => {
          if (!tr.dataset) {
            tr.style.display = '';
            return;
          }
          const id = (tr.dataset.id || '').toString();
          const cust = (tr.dataset.customer || '').toLowerCase();
          const status = (tr.dataset.status || '').toLowerCase();
          const date = (tr.dataset.date || '').toLowerCase();

          const visible = !term ||
            id.includes(term) ||
            cust.includes(term) ||
            status.includes(term) ||
            date.includes(term);

          tr.style.display = visible ? '' : 'none';
        });
      }

      if (searchInput){
        searchInput.addEventListener('input', (e) => {
          if (timer) clearTimeout(timer);
          timer = setTimeout(() => filter(e.target.value), 220);
        });

        // Enter submits to server-side search
        searchInput.addEventListener('keydown', (e) => {
          if (e.key === 'Enter'){
            e.preventDefault();
            document.getElementById('search-form')?.submit();
          }
        });
      }

      // Keyboard + click row navigation
      document.querySelectorAll('#orders-table tbody tr[tabindex]').forEach(tr => {
        tr.addEventListener('keydown', function(e){
          if (e.key === 'Enter'){
            const a = this.querySelector('a');
            if (a) a.click();
          }
        });

        tr.addEventListener('click', function(e){
          if (e.target.closest('a') || e.target.closest('button') || e.target.closest('input')) return;
          const a = this.querySelector('a');
          if (a) location.href = a.href;
        });
      });

      // Defensive: remove any leftover giant arrows
      document.querySelectorAll('.big-arrow, .arrow-large').forEach(el => el.remove());

      // Accessibility: mark keyboard navigation
      document.body.addEventListener('keydown', function(e){
        if (e.key === 'Tab') document.documentElement.classList.add('keyboard-nav');
      });
    })();
  </script>
</body>
</html>
