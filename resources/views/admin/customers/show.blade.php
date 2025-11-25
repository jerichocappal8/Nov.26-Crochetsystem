{{-- resources/views/admin/customers/show.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Customer — {{ $customer->name ?? 'Customer' }} — CrochetByRea Admin</title>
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
    a{color:var(--accent);text-decoration:none}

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
    .shell{padding:24px;flex:1;display:flex;flex-direction:column;gap:18px}

    /* two-column grid: left details (scrollable) and right stats */
    .customer-layout {
      display:grid;
      grid-template-columns:1fr 320px;
      gap:18px;
      align-items:start;
    }

    .panel{
      background:var(--card);
      border-radius:12px;
      padding:0;
      box-shadow:var(--shadow);
      border:1px solid rgba(15,20,25,0.03);
      display:flex;
      flex-direction:column;
      overflow:hidden;
    }

    /* left panel: details + orders history */
    .panel-head{padding:16px;border-bottom:1px solid rgba(0,0,0,0.03);display:flex;align-items:center;justify-content:space-between;gap:12px}
    .panel-head h2{margin:0;font-size:18px}
    .panel-body{padding:16px;overflow:auto;max-height:calc(100vh - 200px); -webkit-overflow-scrolling:touch}
    .controls{display:flex;gap:8px;align-items:center}
    .btn{padding:8px 12px;border-radius:8px;border:0;background:linear-gradient(180deg,var(--accent),var(--accent-2));color:#fff;cursor:pointer}
    .btn-danger{background:var(--danger);color:#fff}
    .pill{display:inline-block;padding:6px 8px;border-radius:999px;background:#f3f4f6;color:#6b7280;font-size:13px;margin-right:8px}

    .meta{margin-top:8px;display:flex;flex-direction:column;gap:8px}
    .meta div{font-size:14px;color:#374151}

    h3.section-title{margin:18px 0 10px;font-size:16px}

    table.orders{width:100%;border-collapse:collapse;margin-bottom:6px}
    table.orders thead th{font-weight:700;text-align:left;padding:12px 10px;border-bottom:1px solid #eef2f7;color:#374151}
    table.orders tbody td{padding:12px 10px;border-bottom:1px solid #f3f4f6;color:#4b5563;vertical-align:middle}
    .chip{display:inline-block;padding:6px 10px;border-radius:999px;font-size:13px}
    .chip-pending{background:#fff7e6;color:#a16207;border:1px solid #ffe8b5}
    .chip-shipped{background:#e7f5ff;color:#0b69ff;border:1px solid #d6ecff}
    .chip-canceled{background:#fff0f0;color:#d9534f;border:1px solid #ffd6d6}

    /* right column stats */
    .stats{display:flex;flex-direction:column;gap:12px;padding:16px}
    .stat-card{background:#fff;border-radius:10px;padding:18px;box-shadow:0 6px 18px rgba(20,20,30,0.04);border:1px solid #eef2f7}
    .stat-card .val{font-weight:800;font-size:20px}
    .stat-card .label{color:var(--muted);font-size:13px;margin-top:6px}

    /* pagination */
    .pagination { display:flex; gap:8px; list-style:none; padding:0; margin:12px 0; align-items:center; }
    .pagination a, .pagination span { display:inline-flex; align-items:center; justify-content:center; padding:6px 10px; border-radius:8px; border:1px solid #eef1f4; background:#fff; color:#374151; text-decoration:none; font-size:14px; min-width:38px; height:36px; box-sizing:border-box; }
    .big-arrow,.arrow-large{display:none!important;max-width:0!important;max-height:0!important;overflow:hidden!important}

    /* smaller scrollbars for webkit */
    .panel-body::-webkit-scrollbar { width:10px; height:10px; }
    .panel-body::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.12); border-radius:8px; border: 2px solid rgba(255,255,255,0.6); }
    .panel-body::-webkit-scrollbar-track { background: transparent; }

    @media (max-width:1000px){
      .customer-layout{grid-template-columns:1fr; }
      .panel-body{max-height:none}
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
          <svg class="icon" viewBox="0 0 24 24" width="18" height="18" fill="none"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/><path d="M4 21c1-4 4-7 8-7s7 3 8 7" stroke="currentColor" stroke-width="2"/></svg>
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

        <h1 class="page-title">Customer Details</h1>
      </header>

      <div class="shell">
        <div class="customer-layout">
          {{-- LEFT: Customer details + orders (scrollable) --}}
          <div class="panel">
            <div class="panel-head">
              <h2>{{ $customer->name }}</h2>

              <div class="controls" role="group" aria-label="Customer actions" style="gap:8px">
    {{-- Edit button (visible outline) --}}
    <a href="{{ route('admin.customers.edit', $customer) }}"
       class="btn btn-outline"
       style="background:transparent;color:#111;border:1px solid #e6e9ec;padding:8px 12px;border-radius:8px;text-decoration:none;display:inline-flex;align-items:center;">
      Edit
    </a>

    {{-- Delete button --}}
    <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer?')" style="margin:0">
      @csrf @method('DELETE')
      <button class="btn btn-danger" type="submit" style="padding:8px 12px;border-radius:8px;border:0;background:#ef4444;color:#fff">Delete</button>
    </form>
  </div>
</div>


            <div class="panel-body">
              <div class="meta">
                <div><span class="pill">Email</span> {{ $customer->email ?? '—' }}</div>

                @php
                  // Resolve readable names from IDs if possible, then fallback to string fields
                  $provName = null;
                  $cityName = null;
                  $brgyName = null;

                  if (! empty($customer->province_id)) {
                      $prov = \App\Models\Province::find($customer->province_id);
                      $provName = $prov ? $prov->name : null;
                  }
                  $provName = $provName ?: ($customer->province ?? null);

                  if (! empty($customer->city_id)) {
                      $ct = \App\Models\City::find($customer->city_id);
                      $cityName = $ct ? $ct->name : null;
                  }
                  $cityName = $cityName ?: ($customer->city ?? null);

                  if (! empty($customer->barangay_id)) {
                      $bg = \App\Models\Barangay::find($customer->barangay_id);
                      $brgyName = $bg ? $bg->name : null;
                  }
                  $brgyName = $brgyName ?: ($customer->barangay ?? null);

                  // Build fallback address from components (house/street/barangay/city/province/postal)
                  $parts = [
                      $customer->house_number ?? null,
                      $customer->street ?? null,
                      $brgyName,
                      $cityName,
                      $provName,
                      $customer->postal_code ?? null,
                  ];
                  $parts = array_filter(array_map(fn($p) => trim((string)$p), $parts));
                  $address = $parts ? implode(', ', $parts) : ($customer->address ?? null);
                @endphp

                <div><span class="pill">Address</span> {{ $address ?: '—' }}</div>
                <div><span class="pill">Joined</span> {{ optional($customer->created_at)->toFormattedDateString() }}</div>
              </div>

              <h3 class="section-title">Order History</h3>

              <table class="orders" role="table" aria-label="Order history">
                <thead>
                  <tr>
                    <th style="width:120px">Order ID</th>
                    <th style="width:200px">Date</th>
                    <th>Status</th>
                    <th style="width:150px">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($orders as $o)
                    @php
                      $status = strtolower(str_replace(' ','_', $o->status ?? 'pending'));
                      $label  = ucfirst(str_replace('_',' ', $status));
                      $chip   = match($status){
                        'shipped','in_transit','delivered' => 'chip-shipped',
                        'canceled','cancelled' => 'chip-canceled',
                        default => 'chip-pending',
                      };

                      // Normalize amount safely (same logic you provided)
                      $amount = 0.0;
                      $toPesos = function ($val) {
                        if (!is_numeric($val)) return 0.0;
                        $val = (float) $val;
                        if ($val >= 1000 && floor($val) == $val) {
                          return $val / 100;
                        }
                        return $val;
                      };

                      if (isset($o->payment) && $o->payment) {
                        if (isset($o->payment->amount_cents) && is_numeric($o->payment->amount_cents)) {
                          $amount = (float) $o->payment->amount_cents / 100;
                        } elseif (isset($o->payment->payment_amount) && is_numeric($o->payment->payment_amount)) {
                          $amount = $toPesos($o->payment->payment_amount);
                        } elseif (isset($o->payment->amount) && is_numeric($o->payment->amount)) {
                          $amount = $toPesos($o->payment->amount);
                        }
                      } else {
                        if (isset($o->total_cents) && is_numeric($o->total_cents)) {
                          $amount = (float) $o->total_cents / 100;
                        } elseif (isset($o->total) && is_numeric($o->total)) {
                          $amount = (float) $o->total;
                        }
                      }
                      $amount = round($amount, 2);
                    @endphp

                    <tr tabindex="0" onclick="location.href='{{ route('admin.orders.show', $o) }}'">
                      <td>#{{ $o->id }}</td>
                      <td>{{ optional($o->created_at)->toFormattedDateString() }}</td>
                      <td><span class="chip {{ $chip }}">{{ $label }}</span></td>
                      <td>₱ {{ number_format($amount, 2) }}</td>
                    </tr>
                  @empty
                    <tr><td colspan="4">No orders.</td></tr>
                  @endforelse
                </tbody>
              </table>

<div style="margin-top:12px">
  @if(method_exists($orders, 'links'))
    {{ $orders->appends(request()->only(['q']))->links() }}
  @endif
</div>
            </div>
          </div>

          {{-- RIGHT: stats --}}
          <aside class="panel">
            <div class="panel-head">
              <h2>Summary</h2>
            </div>

            <div class="panel-body">
              <div class="stats">
                <div class="stat-card">
                  <div class="val">{{ number_format($ordersCount ?? 0) }}</div>
                  <div class="label">Total Orders</div>
                </div>

                <div class="stat-card">
                  <div class="val">₱ {{ number_format($totalSpent ?? 0, 2) }}</div>
                  <div class="label">Total Spent</div>
                </div>

                {{-- add other quick stats as desired --}}
              </div>
            </div>
          </aside>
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

      // Defensive: remove any accidentally injected huge arrow elements
      document.querySelectorAll('.big-arrow, .arrow-large').forEach(el => el.remove());

      // Make order rows clickable/keyboard accessible
      document.querySelectorAll('.orders tbody tr[tabindex]').forEach(tr => {
        tr.addEventListener('keydown', function(e){
          if(e.key === 'Enter'){
            this.click();
          }
        });
      });
    })();
  </script>
</body>
</html>
