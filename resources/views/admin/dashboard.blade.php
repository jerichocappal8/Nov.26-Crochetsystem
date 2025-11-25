{{-- resources/views/admin/dashboard-singlefile.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin Dashboard — CrochetByRea</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    :root{
      --sidebar-bg:#2d3438;
      --accent:#2d9cdb;
      --muted:#8f98a1;
      --card:#ffffff;
      --radius:12px;
      --danger:#ef4444;
      --shadow:0 10px 30px rgba(20,20,30,0.06);
    }

    *{box-sizing:border-box;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial;}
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
    .shell{padding:24px 28px}

    /* Dashboard grid: left content + right stacked column */
    .ad-grid{display:grid;grid-template-columns:1fr 360px;gap:18px;align-items:start}
    .right-column{display:flex;flex-direction:column;gap:18px}

    .ad-card{background:var(--card);border-radius:12px;padding:16px;box-shadow:var(--shadow);border:1px solid rgba(15,20,25,0.03)}
    .ad-title{margin:0 0 12px 0;font-size:16px;font-weight:600}
    .ad-muted{color:var(--muted);font-size:13px}

    /* Stock table */
    .table-wrap{overflow:auto}
    .ad-table{width:100%;border-collapse:collapse}
    .ad-table thead th{padding:12px 10px;text-align:left;font-weight:700;border-bottom:1px solid #f0f2f4}
    .ad-table tbody td{padding:12px 10px;border-bottom:1px solid #f6f7f8}
    .badge-good{color:#16a34a}
    .badge-warn{color:#b87d00}
    .badge-bad{color:var(--danger)}
    .dot{display:inline-block;width:10px;height:10px;border-radius:50%;margin-right:8px;vertical-align:middle}
    .dot.green{background:#22c55e}
    .dot.yellow{background:#f59e0b}
    .dot.red{background:var(--danger)}

    /* KPI */
    .ad-kpi{font-size:28px;font-weight:700;margin-top:8px}

    /* Recent orders */
    tr[tabindex="0"]{outline:0}
    tr[tabindex="0"]:focus{box-shadow:0 6px 20px rgba(45,156,219,0.06);transform:translateY(-2px)}
    .ad-chip{padding:6px 8px;border-radius:999px;font-size:12px}
    .chip-pending{background:#fff3cd;color:#8a6d00;border:1px solid #ffecb5}
    .chip-shipped{background:#e6f4ff;color:#0b69ff;border:1px solid #d0e9ff}
    .chip-canceled{background:#fff0f0;color:#d9534f;border:1px solid #ffd6d6}
    .chip-completed{background:#e9fff2;color:#0f9d58;border:1px solid #c7f0d5}

    /* right box list */
    .ad-rightbox .list{display:flex;flex-direction:column;gap:10px}
    .ad-rightbox .row{display:flex;justify-content:space-between;align-items:center}

    .split{border:none;border-top:1px dashed #eee;margin:12px 0}

    /* products sold */
    .ad-products table thead th{padding:8px 8px}
    .ad-products table td{padding:8px 8px}

    /* responsive */
    @media (max-width:1100px){
      .ad-grid{grid-template-columns:1fr; align-items:stretch}
      .right-column{order:2}
    }
  </style>
</head>
<body>
  <div class="layout">
    {{-- Sidebar --}}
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
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 3h8v8H3V3zM13 3h8v5h-8V3zM13 10h8v11h-8V10zM3 13h8v8H3v-8z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Dashboard</span>
        </a>

        <a href="{{ Route::has('admin.inventory.index') ? route('admin.inventory.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.inventory.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 7l9-4 9 4v10l-9 4-9-4V7z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Inventory</span>
        </a>

        <a href="{{ Route::has('admin.sales.index') ? route('admin.sales.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.sales.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 17l6-6 4 4 7-7" stroke="currentColor" stroke-width="2"/></svg>
          <span>Sales</span>
        </a>

        <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Orders</span>
        </a>

        <a href="{{ Route::has('admin.customers.index') ? route('admin.customers.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="4" stroke="currentColor" stroke-width="2"/></svg>
          <span>Customers</span>
        </a>

        <a href="{{ Route::has('admin.ratings.index') ? route('admin.ratings.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.ratings.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3l2.5 5.1 5.6.8-4 4 1 5.8-5-2.6-5 2.6 1-5.8-4-4 5.6-.8L12 3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Ratings</span>
        </a>

        <a href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 3h10l4 4v14H7V3z" stroke="currentColor" stroke-width="2"/></svg>
          <span>Reports</span>
        </a>
        <a href="{{ route('admin.payment_methods.edit', 'gcash') }}"
   class="{{ request()->routeIs('admin.payment_methods.*') ? 'active' : '' }}">
  <svg class="icon" viewBox="0 0 24 24" fill="none">
    <path d="M12 3l9 4v10l-9 4-9-4V7l9-4z" stroke="currentColor" stroke-width="2"/>
  </svg>
  <span>QR Setup</span>
</a>

        <div class="separator" aria-hidden="true"></div>

        {{-- Logout under Reports --}}
        <form method="POST" action="{{ Route::has('admin.logout') ? route('admin.logout') : url()->current() }}" class="logout-inline" aria-label="Logout form">
          @csrf
          <button type="submit" title="Logout" aria-label="Log out">
            <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" width="18" height="18"><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M13 19H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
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

        <h1 class="page-title">Dashboard</h1>
      </header>

      <div class="shell">
        <main class="ad-main" id="adminDashboard" role="main">
          <div class="ad-grid">

            {{-- LEFT COLUMN (two stacked main blocks) --}}
            <div>
              {{-- Stock Monitoring --}}
              <section class="ad-card ad-stock" aria-labelledby="stockTitle">
                <h3 id="stockTitle" class="ad-title">Stock Monitoring</h3>

                <div class="table-wrap" role="region" aria-label="Stock table">
                  <table class="ad-table" role="table" aria-describedby="stockTitle">
                    <thead>
                      <tr><th>Product Name</th><th>Stock Left</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                      @php $stock = $stock ?? [['name'=>'Headband','left'=>5],['name'=>'Bracelet','left'=>0],['name'=>'Keychain','left'=>30]]; @endphp
                      @foreach($stock as $s)
                        @php
                          $left=(int)($s['left'] ?? 0);
                          $cls=$left<=0?'badge-bad':($left<10?'badge-warn':'badge-good');
                          $dot=$left<=0?'red':($left<10?'yellow':'green');
                          $txt=$left<=0?'Out of Stock':($left<10?'Low Stock':'In Stock');
                        @endphp
                        <tr>
                          <td data-label="Product Name">{{ $s['name'] }}</td>
                          <td data-label="Stock Left">{{ $left }}</td>
                          <td data-label="Status" class="{{ $cls }}"><span class="dot {{ $dot }}"></span>{{ $txt }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>

                
              </section>

              {{-- Recent Orders --}}
              <section class="ad-card ad-recent" aria-labelledby="recentTitle" style="margin-top:18px">
                <h3 id="recentTitle" class="ad-title">Recent Orders</h3>

                <div class="table-wrap" role="region" aria-label="Recent orders">
                  <table class="ad-table" id="orders-table" role="table">
                    <thead>
                      <tr><th>Order ID</th><th>Customer</th><th>Status</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                      @php
                        $recent = $recentOrders ?? [
                          ['id'=>1001,'name'=>'John Doe','status'=>'pending','date'=>'May 5, 2025'],
                          ['id'=>1002,'name'=>'Jane Smith','status'=>'shipped','date'=>'May 6, 2025'],
                          ['id'=>1003,'name'=>'Alice','status'=>'canceled','date'=>'May 6, 2025'],
                          ['id'=>1004,'name'=>'Bob','status'=>'completed','date'=>'May 7, 2025'],
                          ['id'=>1005,'name'=>'Carl','status'=>'pending','date'=>'May 8, 2025'],
                        ];
                      @endphp

                      @foreach($recent as $o)
                        @php
                          $r = is_array($o)?$o:(array)$o;
                          $key  = strtolower(str_replace(' ','_', $r['status'] ?? 'pending'));
                          $cust = $r['customer'] ?? $r['name'] ?? '—';
                          $date = $r['date'] ?? (isset($r['created_at']) ? \Illuminate\Support\Carbon::parse($r['created_at'])->toFormattedDateString() : '—');
                          $url  = isset($r['id']) ? route('admin.orders.show', $r['id']) : '#';
                        @endphp

                        <tr onclick="location.href='{{ $url }}'" style="cursor:pointer" tabindex="0" aria-label="Open order {{ $r['id'] ?? '—' }}">
                          <td data-label="Order ID"><a href="{{ $url }}" class="link">#{{ $r['id'] ?? $r['order_id'] ?? '—' }}</a></td>
                          <td data-label="Customer">{{ $cust }}</td>
                          <td data-label="Status"><span class="ad-chip chip-{{ $key }}">{{ ucfirst(str_replace('_',' ',$key)) }}</span></td>
                          <td data-label="Date" class="ad-muted">{{ $date }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </section>
            </div>

            {{-- RIGHT COLUMN (stacked cards) --}}
            <div class="right-column">
              {{-- Total Sales --}}
              <aside class="ad-card ad-totals" aria-labelledby="totalsTitle">
                <div id="totalsTitle" class="ad-muted">Total Sales</div>
                @php $total = isset($totalSales) ? (float)$totalSales : 0; @endphp
                <div class="ad-kpi" id="kpi-total">₱ {{ number_format($total,0) }}</div>
                <canvas id="sparkline" class="sparkline" aria-hidden="true" style="height:56px;width:100%"></canvas>
                <div class="ad-muted" style="margin-top:8px;font-size:13px">Last 7 days</div>
              </aside>

              {{-- Pending Deliveries (moved directly under Total Sales) --}}
              <aside class="ad-card ad-rightbox" aria-labelledby="pendingTitle">
                <h3 id="pendingTitle" class="ad-title">Pending Deliveries</h3>
                <div class="list" role="list" aria-live="polite">
                  @php
                    $pending = $pendingDeliveries ?? [
                      ['id'=>1001,'status'=>'pending'],
                      ['id'=>1002,'status'=>'in_transit'],
                    ];
                  @endphp
                  @foreach($pending as $pd)
                    @php
                      $row = is_array($pd)?$pd:(array)$pd;
                      $id  = $row['id'] ?? null;
                      $orderNo = $row['order'] ?? $row['order_no'] ?? ($id ? '#'.$id : '—');
                      $label = ucfirst(str_replace('_',' ', strtolower($row['status'] ?? 'pending')));
                      $url   = $id ? route('admin.orders.show',$id) : '#';
                    @endphp
                    <div class="row">
                      <a href="{{ $url }}">Order {{ $orderNo }}</a>
                      <span class="ad-muted">{{ $label }}</span>
                    </div>
                  @endforeach
                </div>
              </aside>

              {{-- Customer Ratings --}}
              <aside class="ad-card" aria-labelledby="ratingsTitle">
                <h4 id="ratingsTitle" class="ad-title">Customer Ratings</h4>
                @php
                  $rating = $rating ?? ['name'=>'John Doe','product'=>'Product Name','score'=>4,'avg'=>4,'review'=>'Great product, very satisfied'];
                  $stars = (int)($rating['avg'] ?? $rating['score'] ?? 0);
                @endphp
                <div class="rating-block">
                  <div class="stars" aria-hidden="true" style="font-size:18px;color:#f59e0b">
                    @for($i=1;$i<=5;$i++) {!! $i <= $stars ? '★' : '☆' !!} @endfor
                  </div>
                  <div style="font-size:14px;font-weight:700;margin-top:6px">{{ (int)$rating['score'] }} <span class="ad-muted">/ 5</span></div>
                  <div class="small" style="margin-top:10px">
                    <div class="ad-muted">{{ $rating['name'] }}</div>
                    <div><strong>{{ $rating['product'] }}</strong></div>
                    <div class="ad-muted">{{ $rating['review'] }}</div>
                  </div>
                </div>
              </aside>

              {{-- Products Sold --}}
              <aside class="ad-card ad-products" aria-labelledby="productsTitle">
                <h3 id="productsTitle" class="ad-title">Products Sold</h3>
                <div class="table-wrap" role="region" aria-label="Products sold">
                  <table class="ad-table" role="table">
                    <thead>
                      <tr><th>Product Name</th><th>Units Sold</th><th>Revenue</th></tr>
                    </thead>
                    <tbody>
                      @php
                        $sold = $productsSold ?? [
                          ['name'=>'Headband','units'=>15,'revenue_cents'=>750000],
                          ['name'=>'Bracelet','units'=>8,'revenue_cents'=>330000],
                          ['name'=>'Keychain','units'=>5,'revenue_cents'=>180000],
                        ];
                      @endphp
                      @foreach($sold as $p)
                        @php
                          $row = is_array($p)?$p:(array)$p;
                          $name  = $row['name'] ?? $row['product'] ?? '—';
                          $units = (int)($row['units'] ?? $row['units_sold'] ?? 0);
                          $pesos = isset($row['revenue_cents']) ? $row['revenue_cents']/100 : (float)($row['revenue'] ?? 0);
                        @endphp
                        <tr>
                          <td data-label="Product Name">{{ $name }}</td>
                          <td data-label="Units Sold">{{ $units }}</td>
                          <td data-label="Revenue">₱ {{ number_format($pesos,0) }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </aside>
            </div>

          </div> {{-- .ad-grid --}}
        </main>
      </div>
    </main>
  </div>

  {{-- Inline JS: sidebar toggle, refresh stock sample, sparkline rendering --}}
  <script>
    (function(){
      // Sidebar toggle
      const sidebar = document.getElementById('sidebar');
      const toggle = document.getElementById('sidebar-toggle');
      toggle?.addEventListener('click', function(){
        const collapsed = sidebar.classList.toggle('collapsed');
        toggle.setAttribute('aria-expanded', (!collapsed).toString());
      });

      // Refresh stock: simulate fetch (replace with real fetch if desired)
      const refreshBtn = document.getElementById('refresh-stock');
      refreshBtn?.addEventListener('click', function(){
        refreshBtn.disabled = true;
        const original = refreshBtn.textContent;
        refreshBtn.textContent = 'Refreshing...';
        setTimeout(() => {
          const rows = document.querySelectorAll('.ad-stock tbody tr');
          if(rows.length){
            const idx = Math.floor(Math.random()*rows.length);
            const cells = rows[idx].querySelectorAll('td');
            if(cells && cells.length >= 3){
              const newLeft = Math.max(0, Math.floor(Math.random()*30) - 3);
              cells[1].textContent = newLeft;
              const statusCell = cells[2];
              if(newLeft <= 0){
                statusCell.className = 'badge-bad';
                statusCell.innerHTML = '<span class="dot red"></span>Out of Stock';
              } else if(newLeft < 10){
                statusCell.className = 'badge-warn';
                statusCell.innerHTML = '<span class="dot yellow"></span>Low Stock';
              } else {
                statusCell.className = 'badge-good';
                statusCell.innerHTML = '<span class="dot green"></span>In Stock';
              }
            }
          }
          refreshBtn.textContent = original;
          refreshBtn.disabled = false;
        }, 700);
      });

      // Sparkline
      const spark = document.getElementById('sparkline');
      if(spark && spark.getContext){
        const ctx = spark.getContext('2d');
        const w = spark.width = spark.clientWidth * devicePixelRatio;
        const h = spark.height = spark.clientHeight * devicePixelRatio;
        ctx.scale(devicePixelRatio, devicePixelRatio);

        let data = window.DASHBOARD_SPARK || null;
        if(!data){
          data = [];
          for(let i=0;i<7;i++) data.push( Math.round(Math.random()*100) + 20 );
        }

        const pad = 6;
        const innerW = spark.clientWidth - pad*2;
        const innerH = spark.clientHeight - pad*2;
        const max = Math.max(...data);
        const min = Math.min(...data);
        const range = Math.max(1, max - min);

        const points = data.map((v,i) => {
          const x = pad + (i/(data.length-1)) * innerW;
          const y = pad + innerH - ((v - min) / range) * innerH;
          return {x,y};
        });

        ctx.clearRect(0,0,spark.clientWidth, spark.clientHeight);

        const grad = ctx.createLinearGradient(0,0,innerW,0);
        grad.addColorStop(0,'#60a5fa');
        grad.addColorStop(1,'#2d9cdb');

        ctx.beginPath();
        points.forEach((p,i)=> {
          if(i===0) ctx.moveTo(p.x,p.y);
          else ctx.lineTo(p.x,p.y);
        });
        ctx.strokeStyle = grad;
        ctx.lineWidth = 2;
        ctx.stroke();

        ctx.lineTo(points[points.length-1].x, spark.clientHeight - pad);
        ctx.lineTo(points[0].x, spark.clientHeight - pad);
        ctx.closePath();
        const g2 = ctx.createLinearGradient(0,0,0,spark.clientHeight);
        g2.addColorStop(0,'rgba(45,156,219,0.12)');
        g2.addColorStop(1,'rgba(45,156,219,0)');
        ctx.fillStyle = g2;
        ctx.fill();

        points.forEach(p => {
          ctx.beginPath();
          ctx.arc(p.x, p.y, 2.2, 0, Math.PI*2);
          ctx.fillStyle = '#0b69ff';
          ctx.fill();
        });
      }

      // Enter on order rows navigates
      document.querySelectorAll('#orders-table tbody tr[tabindex]').forEach(tr=>{
        tr.addEventListener('keydown', function(e){
          if(e.key === 'Enter'){
            const href = this.querySelector('a')?.getAttribute('href');
            if(href) location.href = href;
          }
        });
      });

    })();
  </script>
</body>
</html>
