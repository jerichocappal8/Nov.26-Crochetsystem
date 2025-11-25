{{-- resources/views/admin/reports/index.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Reports — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    :root{
      --sidebar-bg:#2f3536;
      --accent:#2d9cdb;
      --muted:#9aa3a7;
      --card:#ffffff;
      --radius:12px;
      --shadow:0 10px 30px rgba(20,20,30,0.06);
      --logout-icon-bg: rgba(255,255,255,0.06);
    }

    /* base */
    *{box-sizing:border-box;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial}
    html,body{height:100%;margin:0;background:#f6f7f9;color:#111;-webkit-font-smoothing:antialiased}
    a{color:var(--accent);text-decoration:none}
    button{font-family:inherit}

    /* layout */
    .layout{display:flex;min-height:100vh;align-items:stretch}
    aside.side{width:260px;background:var(--sidebar-bg);color:#fff;padding:22px 18px;display:flex;flex-direction:column;gap:18px;transition:width .28s}
    aside.side.collapsed{width:72px}
    .brand{display:flex;gap:12px;align-items:center}
    .brand-logo img{width:46px;height:46px;border-radius:10px;object-fit:cover;border:2px solid rgba(255,255,255,0.05)}
    .brand strong{font-size:16px}
    .brand-sub{font-size:12px;color:rgba(255,255,255,0.75)}

    nav.nav{display:flex;flex-direction:column;gap:6px;margin-top:6px}
    .nav a{display:flex;gap:12px;align-items:center;padding:10px;border-radius:10px;color:rgba(255,255,255,0.92);text-decoration:none;border:0;cursor:pointer}
    .nav a .icon{width:18px;height:18px;opacity:0.95}
    .nav a span{font-size:14px}
    .nav a:hover{background:rgba(255,255,255,0.03)}
    .nav a.active{background:rgba(255,255,255,0.06)}

    .separator{height:1px;background:rgba(255,255,255,0.04);margin:10px 0;border-radius:2px}
    .spacer{flex:1}

    /* logout (compact) - reduced size to match other items */
    .logout-inline { width:100%; display:block; }
    .btn-logout {
      display:flex;
      align-items:center;
      gap:12px;
      width:100%;
      padding:8px 8px;               /* smaller padding */
      border-radius:10px;
      background:transparent;
      color:rgba(255,255,255,0.92);
      border:0;
      cursor:pointer;
      text-align:left;
    }
    .btn-logout:hover { background: rgba(255,255,255,0.03); }
    .btn-logout .icon-box {
      width:36px;                    /* smaller icon */
      height:36px;
      border-radius:8px;
      display:inline-flex;
      align-items:center;
      justify-content:center;
      background:var(--logout-icon-bg);
      flex-shrink:0;
    }
    .btn-text { font-size:14px; opacity:0.95; }

    /* main */
    main.main{flex:1;display:flex;flex-direction:column;min-height:100vh}
    header.topbar{display:flex;align-items:center;gap:14px;padding:18px 24px;background:transparent;border-bottom:1px solid rgba(0,0,0,0.04)}
    .hamburger{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;border:1px solid rgba(0,0,0,0.04);background:#fff;cursor:pointer}
    .page-title{margin:0;font-size:18px;font-weight:600}
    .shell{padding:24px;flex:1;display:flex;flex-direction:column;gap:18px}

    /* reports card: limit height, make vertical flex container so table-body can flex */
    .card{background:var(--card);border-radius:12px;padding:18px;box-shadow:var(--shadow);border:1px solid rgba(15,20,25,0.03);display:flex;flex-direction:column; gap:12px;
          max-height: calc(100vh - 160px); /* keep card visible and allow scrolling inside */
          overflow: hidden;
    }

    .card-head{display:flex;justify-content:space-between;align-items:center;gap:12px}
    .card-head h1{margin:0;font-size:20px}
    .generate-form{display:flex;gap:8px;align-items:center}
    .generate-form select, .generate-form button { padding:8px 12px;border-radius:8px;border:1px solid #e6e9ec;background:#fff }
    .generate-form button { background: linear-gradient(180deg,var(--accent),#0b69ff); color:#fff; border:0; cursor:pointer; }

    /* table area: header + scrollable body.
       Make .table-body flex:1 so it expands to available card height and becomes scrollable */
    .table-wrap{border-radius:8px;overflow:hidden;border:1px solid #eef2f7;background:#fff; display:flex; flex-direction:column; height:100%}
    .table-head{background:#fff;padding:12px 14px;border-bottom:1px solid #f3f4f6;font-weight:700;color:#374151}
    .table-body{overflow:auto;background:#fff; flex:1 1 auto;} /* <-- flexible, scrollable area */
    table.ad-table{width:100%;border-collapse:collapse;font-family:inherit}
    table.ad-table thead th{padding:12px 16px;text-align:left;border-bottom:1px solid #eef2f7; position: sticky; top: 0; background: #fff; z-index:2}
    table.ad-table tbody td{padding:12px 16px;border-bottom:1px solid #f6f7f9;color:#4b5563;vertical-align:middle}
    table.ad-table tbody tr:hover{background:linear-gradient(90deg, rgba(45,156,219,0.02), rgba(255,255,255,0));transform:none}

    /* subtle scrollbar for webkit within the table-body only */
    .table-body::-webkit-scrollbar{width:10px;height:10px}
    .table-body::-webkit-scrollbar-thumb{background:rgba(0,0,0,0.12);border-radius:8px;border:2px solid rgba(255,255,255,0.6)}
    .table-body::-webkit-scrollbar-track{background:transparent}

    .muted{color:var(--muted)}
    .small{font-size:13px;color:var(--muted)}

    /* hide server-side pagination (we use internal scroll) */
    .pager { display:none; }

    /* responsive */
    @media (max-width:980px){
      .card{max-height: calc(100vh - 140px);}
      .card-head{flex-direction:column;align-items:flex-start;gap:8px}
    }
  </style>
</head>
<body>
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

        {{-- compact logout (small white icon box + text) --}}
        <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : url()->current() }}" class="logout-inline" aria-label="Logout form">
          @csrf
          <button type="submit" class="btn-logout" title="Logout" aria-label="Log out">
            <span class="icon-box" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" width="18" height="18"><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2"/><path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2"/></svg>
            </span>
            <span class="btn-text">Logout</span>
          </button>
        </form>

        <div class="spacer" aria-hidden="true"></div>
      </nav>
    </aside>

    {{-- main --}}
    <main class="main" id="main">
      <header class="topbar" role="banner">
        <button id="sidebar-toggle" class="hamburger" aria-label="Toggle sidebar" title="Toggle sidebar">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg>
        </button>

        <h1 class="page-title">Reports</h1>
      </header>

      <div class="shell">
        <div class="card" role="region" aria-label="Reports">
          <div class="card-head">
            <h1>Reports</h1>

            <form class="generate-form" method="POST" action="{{ route('admin.reports.generate') }}">
              @csrf
              <label for="type" class="small muted" style="margin-right:6px">Type</label>
              <select name="type" id="type" aria-label="Report type">
                <option value="daily">Daily</option>
                <option value="weekly" selected>Weekly</option>
                <option value="monthly">Monthly</option>
              </select>
              <button type="submit">Generate</button>
            </form>
          </div>

          <div class="table-wrap" role="table" aria-label="Reports table">
            <div class="table-head">
              <strong>Generated reports</strong>
            </div>

            {{-- scrollable table body (you scroll inside this area) --}}
            <div class="table-body" id="reports-table-body">
              <table class="ad-table" role="table" aria-label="Reports list">
                <thead>
                  <tr>
                    <th>Type</th>
                    <th>Period</th>
                    <th>Orders</th>
                    <th>Revenue</th>
                    <th>Created</th>
                  </tr>
                </thead>

                <tbody id="reports-tbody">
                  @forelse($reports as $r)
                    <tr>
                      <td>{{ ucfirst($r->report_type ?? ($r['report_type'] ?? '—')) }}</td>
                      <td>
                        @php
                          $start = $r->period_start ?? ($r['period_start'] ?? null);
                          $end   = $r->period_end   ?? ($r['period_end'] ?? null);
                        @endphp
                        {{ $start ? \Illuminate\Support\Carbon::parse($start)->toFormattedDateString() : '—' }}
                         – 
                        {{ $end ? \Illuminate\Support\Carbon::parse($end)->toFormattedDateString() : '—' }}
                      </td>
                      <td>{{ $r->data['orders_count'] ?? ($r['data']['orders_count'] ?? 0) }}</td>
                      <td>₱{{ number_format($r->data['revenue'] ?? ($r['data']['revenue'] ?? 0), 2) }}</td>
                      <td>{{ isset($r->created_at) ? \Illuminate\Support\Carbon::parse($r->created_at)->toDayDateTimeString() : '—' }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="5">No reports yet.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            <div class="pager">
              {{-- hidden on purpose to allow internal scrolling --}}
              @if(method_exists($reports, 'links'))
                <div style="display:none">{{ $reports->links() }}</div>
              @endif
            </div>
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
        sidebar.classList.toggle('collapsed');
      });

      // defensive cleanup
      document.querySelectorAll('.big-arrow, .arrow-large').forEach(el => el.remove());
    })();
  </script>
</body>
</html>
