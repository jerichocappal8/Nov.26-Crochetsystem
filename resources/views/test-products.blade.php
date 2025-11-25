<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Test Products</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#f7f7f7;margin:0}
    .wrap{max-width:1100px;margin:32px auto;padding:0 16px}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px}
    .card{background:#fff;border-radius:12px;padding:14px;box-shadow:0 2px 10px rgba(0,0,0,.06)}
    .img{width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:8px;background:#eee}
    .name{font-weight:700;margin:10px 0 4px}
    .muted{color:#666;font-size:14px}
    .badge{display:inline-block;padding:2px 8px;border-radius:999px;font-size:12px}
    .in{background:#e8f7ee;color:#197a3a}
    .out{background:#fde8e8;color:#9b1c1c}
    .low{background:#fff4e5;color:#8a4b0f}
    .top{display:flex;align-items:center;justify-content:space-between}
    .price{font-weight:700}
    .empty{padding:32px;text-align:center;background:#fff;border-radius:12px}
    nav{margin:16px 0;text-align:center}
  </style>
</head>
<body>
<div class="wrap">
  <h1>Test Products</h1>

  @if($products->count() === 0)
    <div class="empty">
      <p>No products yet. Seed the DB or add a product in admin.</p>
      <code>php artisan db:seed --class=ProductInventorySeeder</code>
    </div>
  @else
    <div class="grid">
      @foreach($products as $p)
        @php
          $inv = $p->inventory;
          $status = $inv?->status ?? 'out_of_stock';
        @endphp
        <div class="card">
          <img class="img" src="{{ $p->image_url ?: 'https://picsum.photos/seed/'.$p->id.'/600/600' }}" alt="">
          <div class="top">
            <div class="name">{{ $p->name }}</div>
            <div class="price">₱{{ number_format($p->price_cents / 100, 2) }}</div>
          </div>
          <div class="muted">SKU: {{ $p->sku ?? '—' }}</div>
          <div class="muted">Category: {{ $p->category ?? '—' }}</div>
          <div class="muted">Stock: {{ $inv->stock_level ?? 0 }}</div>
          <div class="muted" style="margin-top:6px">
            <span class="badge {{ $status === 'in_stock' ? 'in' : ($status === 'low' ? 'low' : 'out') }}">
              {{ str_replace('_',' ', $status) }}
            </span>
          </div>
        </div>
      @endforeach
    </div>

    <nav>
      {{ $products->links() }}
    </nav>
  @endif
</div>
</body>
</html>
