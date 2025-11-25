{{-- resources/views/admin/orders/show.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Order #{{ $order->id ?? '—' }} — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <style>
    :root{
      --sidebar-bg:#2d3438;
      --accent:#2d9cdb;
      --accent-2:#0b69ff;
      --muted:#8f98a1;
      --card:#ffffff;
      --radius:12px;
      --shadow:0 10px 30px rgba(20,20,30,0.06);
      --success:#16a34a;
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
    .shell{padding:24px;flex:1;display:flex;flex-direction:column}

    /* Order layout */
    .order-layout{
      display:grid;
      grid-template-columns:360px 1fr;
      gap:18px;
      align-items:stretch;
      height: calc(100vh - 112px);
    }

    .panel{
      background:var(--card);
      border-radius:12px;
      padding:0;
      box-shadow:var(--shadow);
      border:1px solid rgba(15,20,25,0.03);
      display:flex;
      flex-direction:column;
      height:100%;
      overflow:hidden;
    }

    .panel-head{padding:16px;border-bottom:1px solid rgba(0,0,0,0.03);display:flex;align-items:center;justify-content:space-between;gap:12px}
    .panel-head h2{margin:0;font-size:18px}
    .badge{padding:6px 10px;border-radius:999px;font-weight:700;font-size:13px}

    .panel-body{padding:16px;overflow:auto;-webkit-overflow-scrolling:touch}
    .panel-body > * { padding-right:6px; box-sizing:content-box; }

    /* left panel specifics */
    .status-form{display:flex;gap:10px;align-items:center;margin-bottom:12px}
    .status-form label{min-width:60px;color:var(--muted)}
    .status-form select{padding:8px 10px;border-radius:8px;border:1px solid #e6e9ec;background:#fff}
    .btn{padding:8px 12px;border-radius:8px;border:0;background:linear-gradient(180deg,var(--accent-2),var(--accent));color:#fff;cursor:pointer}
    .kv{display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px dashed #f2f4f6}
    .kv span{color:var(--muted);font-size:13px}
    .kv b{font-weight:700}
    table.items{width:100%;border-collapse:collapse;margin-top:8px}
    table.items thead th{padding:10px;text-align:left;border-bottom:1px solid #eef2f7;color:#374151}
    table.items tbody td{padding:10px;border-bottom:1px solid #f3f4f6;vertical-align:middle;color:#4b5563}
    .qty{width:80px;text-align:center}
    .money{width:130px;text-align:right}
    tfoot td{padding-top:12px;border-top:2px solid #eef2f7}

    .order-color { display:flex; align-items:center; gap:8px; }
    .order-color .swatch {
      width:18px; height:18px; border-radius:5px; display:inline-block; border:1px solid rgba(0,0,0,0.06);
      box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);
    }
    .order-color .nohex {
      width:18px; height:18px; border-radius:5px; display:inline-block; border:1px dashed #cbd5e1; background:transparent;
    }

    /* chat panel */
    .chat{display:flex;flex-direction:column;min-height:0}
    .chat-hdr{font-weight:700}
    .chat-body{padding:16px;display:flex;flex-direction:column;gap:12px;overflow:auto}
    .msg{display:flex;padding:8px}
    .msg.them{justify-content:flex-start}
    .msg.me{justify-content:flex-end}
    .bubble{max-width:68%;padding:10px 12px;border-radius:12px;background:#fff;border:1px solid #eef2f7;box-shadow:0 8px 18px rgba(20,20,30,0.02)}
    .msg.me .bubble{background:linear-gradient(180deg,var(--accent-2),var(--accent));color:#fff;border:0;box-shadow:0 8px 22px rgba(45,156,219,0.08)}
    .bubble p{margin:0 0 6px 0;line-height:1.35}
    .bubble time{display:block;font-size:12px;color:rgba(0,0,0,0.45)}
    .msg.me .bubble time{color:rgba(255,255,255,0.85)}

    .panel-foot{padding:12px;border-top:1px solid rgba(0,0,0,0.03);background:transparent}
    .composer{display:flex;gap:8px;align-items:center}
    .composer input[type="text"]{flex:1;padding:12px 14px;border-radius:10px;border:1px solid #e6e9ec;background:#fff;outline:0}

    /* small copy button */
    .copy-btn{background:#fff;border:1px solid #eef2f7;padding:6px 8px;border-radius:8px;cursor:pointer;margin-left:8px;font-weight:600}

    aside.side .nav a, aside.side .nav a span { color: rgba(255,255,255,0.95) !important; }
    aside.side .nav a .icon { stroke: rgba(255,255,255,0.95); fill: none; }

    .pagination { display:flex; gap:8px; list-style:none; padding:0; margin:12px 0; align-items:center; }
    .pagination a, .pagination span { display:inline-flex; align-items:center; justify-content:center; padding:6px 10px; border-radius:8px; border:1px solid #eef1f4; background:#fff; color:#374151; text-decoration:none; font-size:14px; min-width:38px; height:36px; box-sizing:border-box; }
    .pagination svg, .pagination img { width:16px!important; height:16px!important; max-width:18px!important; max-height:18px!important; display:inline-block; vertical-align:middle; }

    .panel-body::-webkit-scrollbar, .chat-body::-webkit-scrollbar { width:10px; height:10px; }
    .panel-body::-webkit-scrollbar-thumb, .chat-body::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.12); border-radius:8px; border: 2px solid rgba(255,255,255,0.6); }
    .panel-body::-webkit-scrollbar-track, .chat-body::-webkit-scrollbar-track { background: transparent; }

    .big-arrow,.arrow-large{display:none!important;max-width:0!important;max-height:0!important;overflow:hidden!important}

    @media (max-width:980px){
      .order-layout{grid-template-columns:1fr;height: calc(100vh - 150px)}
    }

    /* ADMIN CHAT EXTRAS */

    .chat-attachment {
      margin-top: 6px;
    }

    .chat-image {
      max-width: 200px;
      max-height: 200px;
      border-radius: 8px;
      display: block;
      cursor: pointer;
      background:#fff;
    }

    .composer-attach-btn {
      background:#f1f1f1;
      border:1px solid #ddd;
      border-radius:10px;
      width:42px;
      height:42px;
      display:flex;
      align-items:center;
      justify-content:center;
      cursor:pointer;
      transition:all .15s ease;
    }
    .composer-attach-btn svg {
      color:#555;
    }
    .composer-attach-btn:hover {
      background:#e6e6e6;
    }
    .composer-attach-btn:active {
      transform:scale(.95);
    }

    .composer-preview {
      margin-top:6px;
      font-size:.85rem;
      color:#555;
      display:none;
      align-items:center;
      gap:6px;
    }
    .composer-preview-name {
      padding:2px 6px;
      border-radius:999px;
      background:#eef5ff;
      border:1px solid #c7d6ff;
      max-width:220px;
      overflow:hidden;
      text-overflow:ellipsis;
      white-space:nowrap;
    }
    .composer-preview-remove {
      border:none;
      background:transparent;
      color:#c0392b;
      cursor:pointer;
      font-size:.9rem;
      padding:0 4px;
    }

    /* Lightbox for big image preview */

    .lightbox {
      position:fixed;
      inset:0;
      z-index:9999;
    }
    .lightbox.hidden {
      display:none;
    }
    .lightbox-overlay {
      position:absolute;
      inset:0;
      background:rgba(0,0,0,0.75);
    }
    .lightbox-content {
      position:absolute;
      inset:0;
      display:flex;
      align-items:center;
      justify-content:center;
    }
    #lightbox-img {
      max-width:90%;
      max-height:90%;
      border-radius:10px;
      box-shadow:0 0 40px rgba(0,0,0,0.5);
      background:#fff;
    }
    .lightbox-close {
      position:absolute;
      top:25px;
      right:35px;
      font-size:36px;
      color:white;
      cursor:pointer;
      user-select:none;
    }
  </style>
</head>
<body>
  @php
      use Illuminate\Support\Facades\Storage;
  @endphp
  <div class="layout">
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

        <h1 class="page-title">Order #{{ $order->id }}</h1>
      </header>

      <div class="shell">
        @php
          $items = $order->items ?? collect();

          // total of all items (without shipping)
          $itemsTotal = $items->reduce(
              fn($sum, $it) => $sum + ((($it->price_cents ?? 0) / 100) * (int) $it->quantity),
              0.0
          );

          // grand total saved on the order (items + shipping)
          $orderTotal = ($order->total_cents ?? 0) / 100;

          // derived shipping fee (if any)
          $shippingFee = max(0, $orderTotal - $itemsTotal);

          // Payment + proofs
          $payment       = $order->payment ?? null;
          $proofs        = $payment && $payment->relationLoaded('proofs')
                            ? $payment->proofs
                            : ($payment?->proofs ?? collect());
          $firstProof    = $proofs->first();
          $gcashRef      = $order->gcash_reference ?? ($firstProof->reference ?? null);
          $paymentMethod = $order->payment_method ?? ($payment->payment_method ?? null);
        @endphp

        <div class="order-layout" role="region" aria-label="Order details and chat">
          {{-- LEFT: order details --}}
          <aside class="panel" aria-labelledby="order-heading">
            <div class="panel-head">
              <h2 id="order-heading">Order #{{ $order->id }}</h2>
              <span class="badge {{ str_replace('_','-',$order->status) }}">{{ $order->status_label }}</span>
            </div>

            <div class="panel-body">
              <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="status-form" aria-label="Update order status">
                @csrf @method('PATCH')
                <label for="status">Status</label>
                <select id="status" name="status">
                  @foreach([
                    \App\Models\Order::PENDING=>'Pending',
                    \App\Models\Order::PAID=>'Paid',
                    \App\Models\Order::SHIPPED=>'Shipped',
                    \App\Models\Order::IN_TRANSIT=>'In transit',
                    \App\Models\Order::COMPLETED=>'Completed',
                    \App\Models\Order::CANCELED=>'Canceled',
                  ] as $value=>$label)
                    <option value="{{ $value }}" @selected($order->status===$value)>{{ $label }}</option>
                  @endforeach
                </select>
                <button class="btn" type="submit">Update</button>
              </form>

              <div class="section" aria-labelledby="details">
                <div id="details" style="font-weight:700;margin-bottom:8px">Details</div>

                <div class="kv"><span>Customer</span><b>{{ $order->customer->name ?? '—' }}</b></div>
                <div class="kv"><span>Date</span><b>{{ $order->created_at?->toFormattedDateString() }}</b></div>
                <div class="kv"><span>House / Unit #</span><b>{{ $order->house_number ?? '—' }}</b></div>
                <div class="kv"><span>Street</span><b>{{ $order->street ?? '—' }}</b></div>
                <div class="kv"><span>Barangay</span><b>{{ $order->barangay ?? '—' }}</b></div>
                <div class="kv"><span>City / Municipality</span><b>{{ $order->city ?? '—' }}</b></div>
                <div class="kv"><span>Province</span><b>{{ $order->province ?? '—' }}</b></div>
                <div class="kv"><span>Postal Code</span><b>{{ $order->postal_code ?? '—' }}</b></div>

                @if($order->shipping_address)
                  <div class="kv"><span>Full Address</span><b style="font-weight:700">{{ $order->shipping_address }}</b></div>
                @endif

                <div class="kv">
                  <span>Payment method</span>
                  <b>{{ $paymentMethod ? ucfirst($paymentMethod) : '—' }}</b>
                </div>

                @if(!empty($gcashRef))
                  <div class="kv" id="gcashRow">
                    <span>Gcash reference</span>
                    <div style="display:flex;gap:8px;align-items:center;">
                      <b id="gcashValue" style="font-family:monospace;">{{ $gcashRef }}</b>
                      <button type="button" class="copy-btn" id="copyGcash">Copy</button>
                    </div>
                  </div>
                @endif

                @if($proofs->isNotEmpty())
                  <div class="kv">
                    <span>Payment proof</span>
                    <div>
                      @foreach($proofs as $proof)
                        @if($proof->file_path)
                          @php $url = Storage::url($proof->file_path); @endphp
                          <a href="{{ $url }}" target="_blank" style="display:inline-block;margin:0 6px 6px 0;">
                            {{-- reuse chat-image class so lightbox works --}}
                            <img
                              src="{{ $url }}"
                              alt="Payment proof"
                              class="chat-image"
                              style="max-width:140px;max-height:140px;border-radius:8px;border:1px solid #e5e7eb;"
                            >
                          </a>
                        @endif
                      @endforeach
                    </div>
                  </div>
                @endif

                {{-- NEW: show items total, shipping, and grand total --}}
                <div class="kv">
                  <span>Items total</span>
                  <b class="price">₱{{ number_format($itemsTotal, 2) }}</b>
                </div>

                @if($shippingFee > 0)
                  <div class="kv">
                    <span>Shipping fee</span>
                    <b class="price">₱{{ number_format($shippingFee, 2) }}</b>
                  </div>
                @endif

                <div class="kv">
                  <span>Grand total (items + shipping)</span>
                  <b class="price">₱{{ number_format($orderTotal, 2) }}</b>
                </div>
              </div>

              <div class="section" aria-labelledby="items-title">
                <h4 id="items-title" style="margin:12px 0">Items</h4>

                @if($items->isEmpty())
                  <div class="ad-muted">No items</div>
                @else
                  {{-- items table --}}
                  <table class="items" role="table" aria-label="Order items">
                    <thead>
                      <tr>
                        <th>Item</th>
                        <th>Color</th>
                        <th class="qty">Qty</th>
                        <th class="money">Unit</th>
                        <th class="money">Subtotal</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($items as $it)
                        @php
                          $unit = (($it->price_cents ?? 0)/100);
                          $qty  = (int) $it->quantity;
                          $sub  = $unit * $qty;

                          $colorName = null;
                          $colorHex = null;

                          $colorId = null;
                          if (isset($it->color_id) && $it->color_id) {
                              $colorId = (int) $it->color_id;
                          } elseif (is_array($it->meta ?? null) && isset($it->meta['color_id']) && $it->meta['color_id']) {
                              $colorId = (int) $it->meta['color_id'];
                          } elseif (is_object($it->meta ?? null) && data_get($it, 'meta.color_id')) {
                              $colorId = (int) data_get($it, 'meta.color_id');
                          }

                          if ($colorId && ($it->product ?? null)) {
                              $foundById = $it->product->colors->firstWhere('id', $colorId);
                              if ($foundById) {
                                  $colorName = $foundById->name;
                                  $colorHex  = $foundById->hex ?: null;
                              }
                          }

                          if (!$colorName) {
                              if (isset($it->color) && $it->color) {
                                  $colorName = $it->color;
                              } elseif (isset($it->color_name) && $it->color_name) {
                                  $colorName = $it->color_name;
                              } elseif (is_array($it->options ?? null) && isset($it->options['color']) && $it->options['color']) {
                                  $colorName = $it->options['color'];
                              } elseif (is_array($it->meta ?? null) && isset($it->meta['color']) && $it->meta['color']) {
                                  $colorName = $it->meta['color'];
                              } elseif (is_object($it->options ?? null) && data_get($it, 'options.color')) {
                                  $colorName = data_get($it, 'options.color');
                              } elseif (is_object($it->meta ?? null) && data_get($it, 'meta.color')) {
                                  $colorName = data_get($it, 'meta.color');
                              }
                          }

                          if (isset($it->color_hex) && $it->color_hex) {
                              $colorHex = $it->color_hex;
                          } elseif (isset($it->colorHex) && $it->colorHex) {
                              $colorHex = $it->colorHex;
                          } elseif (is_array($it->options ?? null) && isset($it->options['color_hex']) && $it->options['color_hex']) {
                              $colorHex = $it->options['color_hex'];
                          } elseif (is_array($it->meta ?? null) && isset($it->meta['color_hex']) && $it->meta['color_hex']) {
                              $colorHex = $it->meta['color_hex'];
                          } elseif (is_object($it->options ?? null) && data_get($it, 'options.color_hex')) {
                              $colorHex = data_get($it, 'options.color_hex');
                          } elseif (is_object($it->meta ?? null) && data_get($it, 'meta.color_hex')) {
                              $colorHex = data_get($it, 'meta.color_hex');
                          }

                          if (!$colorHex && $colorName && ($it->product ?? null)) {
                              $found = $it->product->colors->firstWhere('name', $colorName) ?? $it->product->colors->firstWhere('name', ucfirst($colorName));
                              if ($found) {
                                  $colorHex = $found->hex ?: $colorHex;
                                  if (!$colorName) {
                                      $colorName = $found->name;
                                  }
                              }
                          }

                          if ((!$colorName) && ($it->product ?? null)) {
                              $firstColor = $it->product->colors->first();
                              if ($firstColor) {
                                  $colorName = $firstColor->name;
                                  $colorHex  = $firstColor->hex ?: $colorHex;
                              }
                          }
                        @endphp

                        <tr>
                          <td class="name">{{ $it->product->name ?? ('Item #'.$it->id) }}</td>

                          <td>
                            @if($colorName)
                              <div class="order-color" title="{{ $colorName }}">
                                @if($colorHex)
                                  <span class="swatch" style="background: {{ $colorHex }};"></span>
                                @else
                                  <span class="nohex" aria-hidden="true"></span>
                                @endif
                                <span>{{ $colorName }}</span>
                              </div>
                            @else
                              <span class="muted">—</span>
                            @endif
                          </td>

                          <td class="qty">{{ $qty }}</td>
                          <td class="money">₱{{ number_format($unit, 2) }}</td>
                          <td class="money">₱{{ number_format($sub, 2) }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                    <tfoot>
                      <tr>
                        <td colspan="4" class="money" style="text-align:right;font-weight:600">Items total</td>
                        <td class="money" style="font-weight:600">₱{{ number_format($itemsTotal, 2) }}</td>
                      </tr>
                    </tfoot>
                  </table>
                @endif
              </div>
            </div>
          </aside>

          {{-- RIGHT: chat --}}
          <section class="panel chat" aria-labelledby="messages-heading">
            <div class="panel-head">
              <div class="chat-hdr" id="messages-heading">Messages</div>
            </div>

            <div class="panel-body chat-body"
                 id="thread"
                 role="log"
                 aria-live="polite"
                 data-fetch-url="{{ route('admin.orders.chat.messages', $order) }}"
                 data-post-url="{{ route('admin.orders.chat.store', $order) }}">
              @forelse($order->messages as $m)
                <div class="msg {{ $m->from_admin ? 'me' : 'them' }}">
                  <div class="bubble">
                    @if($m->body)
                      <p>{{ $m->body }}</p>
                    @endif

                    @foreach($m->images as $img)
                      @php $imgUrl = Storage::url($img->path); @endphp
                      <div class="chat-attachment">
                        <img src="{{ $imgUrl }}" alt="Attachment" class="chat-image">
                      </div>
                    @endforeach

                    <time datetime="{{ optional($m->created_at)->toIso8601String() }}">{{ optional($m->created_at)->diffForHumans() }}</time>
                  </div>
                </div>
              @empty
                <div class="empty">No messages</div>
              @endforelse
            </div>

            <div class="panel-foot">
              <form method="POST"
                    action="{{ route('admin.orders.chat.store', $order) }}"
                    class="composer"
                    id="composer-form"
                    enctype="multipart/form-data">
                @csrf

                <button type="button" class="composer-attach-btn" id="composer-attach-btn" title="Attach image">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                       viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l10.6-10.6a4 4 0 015.66 5.66l-9.19 9.19a2 2 0 01-2.83-2.83l8.49-8.49"/>
                  </svg>
                </button>

                <input id="composer-attachment"
                       type="file"
                       name="attachment"
                       accept="image/*"
                       hidden>

                <input id="composer-input" type="text" name="body" placeholder="Type a message" maxlength="2000" autocomplete="off">

                <button type="submit" class="btn">Send</button>
              </form>

              <div class="composer-preview" id="composer-preview">
                <span class="composer-preview-name" id="composer-preview-name"></span>
                <button type="button" class="composer-preview-remove" id="composer-preview-remove">✕</button>
              </div>
            </div>
          </section>
        </div>
      </div>
    </main>
  </div>

  {{-- LIGHTBOX for big image preview --}}
  <div id="image-lightbox" class="lightbox hidden">
    <div class="lightbox-overlay"></div>
    <div class="lightbox-content">
      <span class="lightbox-close">&times;</span>
      <img id="lightbox-img" src="" alt="Preview">
    </div>
  </div>

  <script>
    (function(){
      const sidebar = document.getElementById('sidebar');
      const toggle = document.getElementById('sidebar-toggle');
      toggle?.addEventListener('click', () => {
        const collapsed = sidebar.classList.toggle('collapsed');
        toggle.setAttribute('aria-expanded', (!collapsed).toString());
      });

      const thread = document.getElementById('thread');
      if (thread) setTimeout(()=> { thread.scrollTop = thread.scrollHeight; }, 40);

      const copyBtn = document.getElementById('copyGcash');
      if (copyBtn) {
        copyBtn.addEventListener('click', function () {
          const val = document.getElementById('gcashValue')?.textContent || '';
          if (!val) return;
          navigator.clipboard?.writeText(val).then(() => {
            copyBtn.textContent = 'Copied';
            setTimeout(()=> { copyBtn.textContent = 'Copy'; }, 1400);
          }).catch(()=> {
            const ta = document.createElement('textarea');
            ta.value = val;
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); copyBtn.textContent='Copied'; } catch(e){ alert('Copy failed'); }
            ta.remove();
            setTimeout(()=> { copyBtn.textContent = 'Copy'; }, 1400);
          });
        });
      }

      document.querySelectorAll('.big-arrow, .arrow-large').forEach(el => el.remove());
      document.body.addEventListener('keydown', function(e){ if(e.key === 'Tab') document.documentElement.classList.add('keyboard-nav'); });

      // ===== ADMIN CHAT JS (AJAX + images + polling) =====

      const fetchUrl = thread?.dataset.fetchUrl;
      const postUrl  = thread?.dataset.postUrl;
      const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

      const form        = document.getElementById('composer-form');
      const bodyInput   = document.getElementById('composer-input');
      const attachBtn   = document.getElementById('composer-attach-btn');
      const attachInput = document.getElementById('composer-attachment');
      const previewBox  = document.getElementById('composer-preview');
      const previewName = document.getElementById('composer-preview-name');
      const previewRem  = document.getElementById('composer-preview-remove');

      if (attachBtn && attachInput) {
        attachBtn.addEventListener('click', function(e) {
          e.preventDefault();
          attachInput.click();
        });

        attachInput.addEventListener('change', function() {
          const file = attachInput.files[0];
          if (file) {
            previewName.textContent = file.name;
            previewBox.style.display = 'flex';
          } else {
            previewName.textContent = '';
            previewBox.style.display = 'none';
          }
        });
      }

      if (previewRem) {
        previewRem.addEventListener('click', function() {
          attachInput.value = '';
          previewName.textContent = '';
          previewBox.style.display = 'none';
        });
      }

      function renderMessage(m) {
        const msg = document.createElement('div');
        msg.className = 'msg ' + (m.from_admin ? 'me' : 'them');

        const bubble = document.createElement('div');
        bubble.className = 'bubble';

        if (m.body) {
          const p = document.createElement('p');
          p.textContent = m.body;
          bubble.appendChild(p);
        }

        if (Array.isArray(m.images)) {
          m.images.forEach((url) => {
            if (!url) return;
            const wrap = document.createElement('div');
            wrap.className = 'chat-attachment';

            const img = document.createElement('img');
            img.src = url;
            img.alt = 'Attachment';
            img.className = 'chat-image';

            wrap.appendChild(img);
            bubble.appendChild(wrap);
          });
        }

        const time = document.createElement('time');
        if (m.created_at) {
          const d = new Date(m.created_at);
          time.textContent = d.toLocaleString();
          time.setAttribute('datetime', d.toISOString());
        }
        bubble.appendChild(time);

        msg.appendChild(bubble);
        return msg;
      }

      function renderMessages(data) {
        if (!thread) return;
        thread.innerHTML = '';
        data.forEach((m) => {
          thread.appendChild(renderMessage(m));
        });
        thread.scrollTop = thread.scrollHeight;
      }

      async function loadMessages() {
        if (!fetchUrl) return;
        try {
          const res = await fetch(fetchUrl + '?_=' + Date.now(), {
            headers: { 'Accept': 'application/json' }
          });
          if (!res.ok) return;
          const data = await res.json();
          if (Array.isArray(data)) {
            renderMessages(data);
          }
        } catch (e) {
          console.error('Failed to load admin messages', e);
        }
      }

      if (form && postUrl) {
        form.addEventListener('submit', async function(e) {
          e.preventDefault();

          const bodyVal = (bodyInput.value || '').trim();
          const file = attachInput.files[0];

          if (!bodyVal && !file) return;

          const fd = new FormData(form);

          try {
            const res = await fetch(postUrl, {
              method: 'POST',
              headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
              },
              body: fd
            });

            if (!res.ok) {
              console.error('Send failed', await res.text());
              return;
            }

            const msg = await res.json();
            if (msg && msg.id) {
              // append just the new message
              thread.appendChild(renderMessage(msg));
              thread.scrollTop = thread.scrollHeight;
            } else {
              // fallback: reload all
              loadMessages();
            }

            bodyInput.value = '';
            attachInput.value = '';
            previewName.textContent = '';
            previewBox.style.display = 'none';
          } catch (e) {
            console.error('Send error', e);
          }
        });
      }

      if (fetchUrl) {
        loadMessages();
        setInterval(loadMessages, 3000);
      }

      // LIGHTBOX for images
      const lightbox = document.getElementById('image-lightbox');
      const lightboxImg = document.getElementById('lightbox-img');
      const lightboxClose = document.querySelector('.lightbox-close');
      const lightboxOverlay = document.querySelector('.lightbox-overlay');

      function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.add('hidden');
        if (lightboxImg) lightboxImg.src = '';
      }

      if (lightbox && lightboxImg && lightboxClose && lightboxOverlay) {
        document.addEventListener('click', function(e) {
          const t = e.target;
          if (t && t.classList.contains('chat-image')) {
            e.preventDefault();
            lightboxImg.src = t.src;
            lightbox.classList.remove('hidden');
          }
        });

        lightboxClose.addEventListener('click', closeLightbox);
        lightboxOverlay.addEventListener('click', closeLightbox);
        document.addEventListener('keydown', function(e) {
          if (e.key === 'Escape') closeLightbox();
        });
      }
    })();
  </script>
</body>
</html>
