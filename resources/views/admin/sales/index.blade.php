{{-- resources/views/admin/sales-singlefile.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Sales — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Inline styles for single-file --}}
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
    .nav a, .nav form.logout-inline{display:flex;gap:12px;align-items:center;padding:10px;border-radius:10px;color:rgba(255,255,255,0.92);text-decoration:none;cursor:pointer}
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

    /* Sales card + products table */
    .sales-box{background:var(--card);border-radius:12px;box-shadow:var(--shadow);padding:20px;max-width:100%;margin-bottom:18px;border:1px solid rgba(15,20,25,0.03)}
    .stats{display:grid;grid-template-columns:1fr 1px 1fr;align-items:center}
    .sep{width:1px;height:56px;background:#e5e7eb;justify-self:center}
    .val{font-size:34px;font-weight:800}
    .peso{margin-right:6px}
    .label{color:var(--muted);margin-top:4px}

    .controls{display:flex;gap:10px;align-items:center;margin-bottom:12px;flex-wrap:wrap}
    .search { padding:8px 12px;border-radius:999px;border:1px solid #eef1f4;background:#fbfbfd;min-width:240px; }
    .btn { padding:8px 12px;border-radius:8px;border:0;cursor:pointer;background:var(--accent);color:#fff; }
    .btn.secondary { background:#fff;color:#111;border:1px solid #eef1f4 }

    .products-card{background:var(--card);border-radius:12px;box-shadow:var(--shadow);padding:18px;border:1px solid rgba(15,20,25,0.03)}
    .products-card h3{margin:0 0 12px;font-size:18px}
    table.products{width:100%;border-collapse:collapse;font-family:inherit}
    table.products thead th{padding:12px 10px;text-align:left;font-weight:700;border-bottom:1px solid #eef2f7;color:#374151;cursor:pointer}
    table.products tbody td{padding:12px 10px;border-bottom:1px solid #f3f4f6;color:#4b5563}
    .col-name{width:60%}
    .col-units{width:16%;text-align:right}
    .col-rev{width:24%;text-align:right}
    .text-right{text-align:right}
    .small-muted{color:var(--muted);font-size:0.95rem}
    .sortable:after{content:"";display:inline-block;width:10px;height:10px;margin-left:8px;vertical-align:middle;background-image:linear-gradient(#c6cbd1,#c6cbd1);opacity:0.6}
    .sort-asc::after{content:"▲";font-size:10px;margin-left:8px;opacity:.6}
    .sort-desc::after{content:"▼";font-size:10px;margin-left:8px;opacity:.6}

    @media (max-width:720px){
      .stats{grid-template-columns:1fr;gap:12px}
      .sep{display:none}
      .search{min-width:140px}
      table.products thead th:nth-child(3), table.products tbody td:nth-child(3){display:none}
    }
  </style>
</head>
<body>
  <div class="layout">
    {{-- Sidebar (Logout under Reports) --}}
    <aside class="side" id="sidebar" aria-label="Main sidebar">
      <div class="brand" role="banner">
        <div class="brand-logo"><img src="{{ asset('/images/things/Logo1.png') }}" alt="Brand Logo"></div>
        <div><strong>CrochetByRea</strong><div class="brand-sub">Admin</div></div>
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

        {{-- Logout moved under Reports --}}
        <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : url()->current() }}" class="logout-inline" aria-label="Logout form">
          @csrf
          <button type="submit" title="Logout" aria-label="Log out">
            <svg class="icon" viewBox="0 0 24 24" fill="none" width="18" height="18"><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2"/><path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2"/></svg>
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

        <h1 class="page-title">Sales</h1>
      </header>

      <div class="shell" role="main">
        {{-- Sales summary --}}
        <div class="sales-box" role="region" aria-label="Sales summary">
          <div class="stats">
            <div>
              <div class="val"><span class="peso">₱</span>{{ number_format($totalSales ?? 0, 0) }}</div>
              <div class="label">Total Sales</div>
            </div>

            <div class="sep" aria-hidden="true"></div>

            <div>
              <div class="val">{{ number_format($ordersCount ?? 0) }}</div>
              <div class="label">Orders</div>
            </div>
          </div>
        </div>

        {{-- Controls: search, export, sort note --}}
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;flex-wrap:wrap;">
          <div class="controls">
            <input id="product-search" class="search" placeholder="Search products..." type="search" aria-label="Search products">
            <button id="export-csv" class="btn secondary" title="Export visible products to CSV">Export CSV</button>
            <button id="clear-search" class="btn secondary" title="Clear search">Clear</button>
          </div>

          <div class="small-muted" style="white-space:nowrap">Tip: click column headers to sort. Search filters the table.</div>
        </div>

        {{-- Products sold table --}}
        <div class="products-card" role="region" aria-label="Products sold">
          <h3>Products Sold</h3>

          @php $ps = collect($productsSold ?? []); @endphp

          @if($ps->isEmpty())
            <div class="small-muted">No products sold yet.</div>
          @else
            <table id="products-table" class="products" role="table" aria-label="Products sold table">
              <thead>
                <tr>
                  <th class="col-name sortable" data-key="name">Product Name</th>
                  <th class="col-units sortable text-right" data-key="units">Units Sold</th>
                  <th class="col-rev sortable text-right" data-key="revenue">Revenue</th>
                </tr>
              </thead>
              <tbody>
                @foreach($ps as $prod)
                  @php
                    $name = $prod['name'] ?? $prod->name ?? '—';
                    $units = (int) ($prod['units'] ?? $prod->units ?? $prod['units_sold'] ?? $prod->units_sold ?? 0);
                    $revenue_cents = (int) ($prod['revenue_cents'] ?? $prod->revenue_cents ?? 0);
                    $revenue_pesos = $revenue_cents / 100;
                  @endphp
                  <tr data-name="{{ strtolower($name) }}" data-units="{{ $units }}" data-revenue="{{ $revenue_pesos }}">
                    <td class="col-name">{{ $name }}</td>
                    <td class="col-units text-right">{{ number_format($units) }}</td>
                    <td class="col-rev text-right">₱ {{ number_format($revenue_pesos, 0) }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          @endif
        </div>
      </div>
    </main>
  </div>

  {{-- JS: sidebar toggle, search, sort, CSV export --}}
  <script>
    (function () {
      // Sidebar toggle
      const sidebar = document.getElementById('sidebar');
      const toggle = document.getElementById('sidebar-toggle');
      toggle?.addEventListener('click', () => {
        const collapsed = sidebar.classList.toggle('collapsed');
        toggle.setAttribute('aria-expanded', (!collapsed).toString());
      });

      // Utilities
      function getRows() {
        return Array.from(document.querySelectorAll('#products-table tbody tr'));
      }

      // Search/filter
      const searchInput = document.getElementById('product-search');
      const clearBtn = document.getElementById('clear-search');
      function filterRows(q) {
        const query = (q || '').trim().toLowerCase();
        getRows().forEach(tr => {
          const name = (tr.dataset.name || '').toLowerCase();
          const units = (tr.dataset.units || '');
          const revenue = (tr.dataset.revenue || '');
          const visible = !query || name.includes(query) || units.includes(query) || revenue.includes(query);
          tr.style.display = visible ? '' : 'none';
        });
      }
      let searchTimer = null;
      searchInput && searchInput.addEventListener('input', (e) => {
        if (searchTimer) clearTimeout(searchTimer);
        searchTimer = setTimeout(() => filterRows(e.target.value), 220);
      });
      clearBtn && clearBtn.addEventListener('click', () => {
        searchInput.value = '';
        filterRows('');
      });

      // Sorting
      const headers = Array.from(document.querySelectorAll('#products-table thead th.sortable'));
      let currentSort = { key: null, dir: 1 }; // dir: 1 asc, -1 desc

      function sortBy(key, dir) {
        const tbody = document.querySelector('#products-table tbody');
        const rows = getRows().filter(r => r.style.display !== 'none');
        // get sort value
        rows.sort((a,b) => {
          let va = a.dataset[key] ?? a.querySelector('.' + ('col-'+key))?.innerText ?? '';
          let vb = b.dataset[key] ?? b.querySelector('.' + ('col-'+key))?.innerText ?? '';
          // numeric keys
          if(key === 'units' || key === 'revenue') {
            va = parseFloat(va) || 0;
            vb = parseFloat(vb) || 0;
            return (va - vb) * dir;
          }
          va = va.toString().toLowerCase();
          vb = vb.toString().toLowerCase();
          if(va < vb) return -1 * dir;
          if(va > vb) return 1 * dir;
          return 0;
        });

        // append sorted rows in this order among visible rows
        rows.forEach(r => tbody.appendChild(r));
      }

      headers.forEach(h => {
        h.addEventListener('click', () => {
          const key = h.dataset.key || h.className.replace('col-','').trim();
          // toggle direction
          if(currentSort.key === key) currentSort.dir = -currentSort.dir;
          else { currentSort.key = key; currentSort.dir = -1; } // default desc for numbers
          // update header classes
          headers.forEach(x => x.classList.remove('sort-asc','sort-desc'));
          h.classList.add(currentSort.dir === 1 ? 'sort-asc' : 'sort-desc');
          sortBy(key, currentSort.dir);
        });
      });

      // CSV export of visible rows
      function downloadCSV(filename, rows) {
        const csv = rows.map(r => r.map(cell => {
          // escape quotes
          if(typeof cell === 'string' && cell.includes(',')) {
            return '"' + cell.replace(/"/g,'""') + '"';
          }
          return cell;
        }).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.setAttribute('download', filename);
        document.body.appendChild(link);
        link.click();
        link.remove();
      }

      document.getElementById('export-csv')?.addEventListener('click', function(){
        const rows = Array.from(document.querySelectorAll('#products-table tbody tr')).filter(r => r.style.display !== 'none');
        if(rows.length === 0){ alert('No rows to export'); return; }
        const data = [['Product Name','Units Sold','Revenue']];
        rows.forEach(r => {
          const name = r.querySelector('.col-name')?.innerText.trim() || '';
          const units = r.querySelector('.col-units')?.innerText.trim() || '';
          const rev = r.querySelector('.col-rev')?.innerText.replace('₱','').trim() || '';
          data.push([name, units.replace(/,/g,''), rev.replace(/,/g,'')]);
        });
        downloadCSV('products-sold.csv', data);
      });

      // initialize: if table present, allow initial sort by revenue desc
      if(document.querySelector('#products-table')) {
        const revHeader = document.querySelector('#products-table thead th[data-key="revenue"]');
        if(revHeader) {
          revHeader.classList.add('sort-desc');
          currentSort = { key: 'revenue', dir: -1 };
          sortBy('revenue', -1);
        }
      }
    })();
  </script>
</body>
</html>
