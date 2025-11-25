{{-- resources/views/admin/inventory.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Inventory — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  {{-- Single-file deliverable: styles inline for easy paste --}}
  <style>
    /* ---------- Root & base ---------- */
    :root{
      --sidebar-bg:#2d3438;
      --sidebar-contrast:#fff;
      --accent:#2d9cdb; /* blue */
      --muted:#9aa3ab;
      --card:#ffffff;
      --card-ghost:#fbfbfb;
      --danger:#ef4444;
      --radius:12px;
      --shadow: 0 8px 30px rgba(15,20,25,0.06);
    }
    html,body{height:100%;margin:0;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial;}
    body{background:#f6f7f9;color:#111;-webkit-font-smoothing:antialiased;overflow-y:auto}

    /* ---------- Layout ---------- */
    .layout{display:flex;min-height:100vh;align-items:stretch}
    aside.side{width:260px;background:var(--sidebar-bg);color:var(--sidebar-contrast);padding:22px 18px;display:flex;flex-direction:column;gap:18px;transition:width .28s cubic-bezier(.2,.9,.2,1)}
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
    .nav a.active{background:rgba(255,255,255,0.06);box-shadow:inset 0 0 0 1px rgba(255,255,255,0.02)}
    .nav .separator{height:1px;background:rgba(255,255,255,0.04);margin:10px 0;border-radius:2px}

    .spacer{flex:1}

    /* small logout button style (same look as nav item) */
    .logout-inline button{background:transparent;border:0;color:inherit;padding:0;margin:0;display:flex;align-items:center;gap:10px;width:100%;text-align:left}
    .btn-text{font-size:13px;opacity:0.95}

    /* ---------- Main ---------- */
    main.main{flex:1;display:flex;flex-direction:column;min-height:100vh}
    header.topbar{display:flex;align-items:center;gap:14px;padding:18px 28px;background:transparent;border-bottom:1px solid rgba(0,0,0,0.04)}
    .hamburger{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;border:1px solid rgba(0,0,0,0.04);background:#fff;cursor:pointer}
    .hamburger svg{opacity:.7}
    .page-title{margin:0;font-size:18px;font-weight:600}

    .shell{padding:28px 36px}

    /* ---------- Card / Inventory ---------- */
    .card{background:var(--card);border-radius:var(--radius);padding:18px;box-shadow:var(--shadow);border:1px solid rgba(15,20,25,0.03)}
    .itop{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:14px}
    .isearch input[type="search"]{padding:10px 14px;border-radius:999px;border:1px solid #eef1f4;min-width:320px;background:var(--card-ghost);outline:0;transition:box-shadow .18s}
    .isearch input[type="search"]:focus{box-shadow:0 6px 20px rgba(45,156,219,0.08);border-color:rgba(45,156,219,0.35)}

    .btn-primary{background:var(--accent);color:#fff;padding:10px 14px;border-radius:10px;text-decoration:none;border:0;cursor:pointer;font-weight:600;box-shadow:0 8px 20px rgba(45,156,219,0.12)}
    .btn-small{padding:8px 10px;border-radius:8px;border:1px solid #eef1f4;background:transparent;cursor:pointer}

    table.table{width:100%;border-collapse:collapse;margin-top:6px}
    table.table thead th{font-weight:600;text-align:left;padding:18px 12px;border-bottom:1px solid #f0f2f4;color:#333}
    table.table tbody td{padding:18px 12px;border-bottom:1px solid #f6f7f8;vertical-align:middle}
    table.table tbody tr{transition:background .12s,transform .12s}
    table.table tbody tr:hover{background:linear-gradient(90deg, rgba(45,156,219,0.02), rgba(255,255,255,0));transform:translateY(-2px)}
    .row-sku{font-size:12px;color:var(--muted);margin-top:6px}

    .act{display:flex;gap:10px;align-items:center;justify-content:flex-end}
    .btn-edit{padding:8px 10px;border-radius:8px;border:1px solid #eef1f4;background:#fff;cursor:pointer}
    .btn-delete{padding:8px 10px;border-radius:8px;border:1px solid rgba(239,68,68,0.18);background:rgba(239,68,68,0.08);color:var(--danger);cursor:pointer}

    .price{white-space:nowrap}

    /* pagination placeholder style */
    .pagination{margin-top:16px;color:var(--muted)}

    /* ---------- Modal ---------- */
    .modal-backdrop{position:fixed;inset:0;background:rgba(10,12,14,0.45);display:flex;align-items:center;justify-content:center;z-index:9000;opacity:0;pointer-events:none;transition:opacity .16s}
    .modal-backdrop.show{opacity:1;pointer-events:auto}
    .modal{background:#fff;padding:18px;border-radius:12px;min-width:320px;max-width:520px;box-shadow:0 18px 40px rgba(20,20,30,0.12)}
    .modal h3{margin:0 0 8px 0;font-size:16px}
    .modal p{margin:0 0 14px 0;color:#666}
    .modal .row{display:flex;gap:8px;justify-content:flex-end}
    .modal .btn{padding:8px 12px;border-radius:8px;border:0;cursor:pointer}
    .btn-cancel{background:#f3f4f6;border:1px solid #eef1f4;color:#111}
    .btn-confirm{background:var(--danger);color:#fff}

    /* ---------- Responsive ---------- */
    @media (max-width: 920px){
      aside.side{width:72px}
      aside.side:not(.collapsed){width:72px}
      .isearch input[type="search"]{min-width:180px}
      .page-title{font-size:16px}
    }
    @media (max-width:640px){
      .itop{flex-direction:column;align-items:flex-start;gap:10px}
      .isearch input[type="search"]{width:100%}
      .btn-primary{align-self:flex-end}
      table.table thead th:nth-child(4), table.table tbody td:nth-child(4){display:none}
    }
  </style>
</head>
<body>
  <div class="layout">
    {{-- ---------- Sidebar ---------- --}}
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
          <svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 3h8v8H3V3zM13 3h8v5h-8V3zM13 10h8v11h-8V10zM3 13h8v8H3v-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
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
        <a href="{{ url('/admin/payment-methods/gcash/edit') }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none">
          <path d="M12 3l9 4v10l-9 4-9-4V7l9-4z" stroke="currentColor" stroke-width="2"/>
          </svg>
          <span>QR Setup</span>
        </a>

        <div class="separator" aria-hidden="true"></div>

        {{-- Logout moved here under Reports and styled like nav item --}}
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

    {{-- ---------- Main ---------- --}}
    <main class="main" id="main">
      <header class="topbar" role="banner">
        <button id="sidebar-toggle" class="hamburger" aria-label="Toggle sidebar" aria-expanded="true" title="Toggle sidebar">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>

        <h1 class="page-title">Inventory</h1>
      </header>

      <div class="shell" role="main">
        <div class="card" role="region" aria-labelledby="inventory-heading">
          <div class="itop">
            <form class="isearch" method="get" action="{{ route('admin.inventory.index') }}" role="search" aria-label="Search products">
              <input id="search-input" type="search" name="q" value="{{ $q ?? '' }}" placeholder="Search product name..." autocomplete="off" />
            </form>

            <div style="display:flex;gap:12px;align-items:center">
              <a class="btn-primary" href="{{ route('admin.inventory.create') }}">Add Product +</a>
            </div>
          </div>

          <table class="table" role="table" aria-labelledby="inventory-heading">
            <thead>
              <tr>
                <th scope="col">Product Name</th>
                <th scope="col" style="width:90px;text-align:right;padding-right:18px">Qty</th>
                <th scope="col" style="width:120px;text-align:right;padding-right:18px">Price</th>
                <th scope="col" style="width:160px;text-align:right;padding-right:6px"></th>
              </tr>
            </thead>

            <tbody>
              @forelse($items as $p)
              <tr data-id="{{ $p->id }}">
                <td>
                  <div style="font-weight:600">{{ $p->name }}</div>
                  @if(!empty($p->sku))
                    <div class="row-sku">{{ $p->sku }}</div>
                  @endif
                </td>
                <td style="text-align:right;padding-right:18px">{{ $p->inventory->stock_level ?? 0 }}</td>
                <td class="price" style="text-align:right;padding-right:18px">₱ {{ number_format((($p->price_cents ?? 0) / 100), 0) }}</td>
                <td>
                  <div class="act">
                    <a class="btn-edit" href="{{ route('admin.inventory.edit', $p) }}" aria-label="Edit {{ $p->name }}">Edit</a>

                    {{-- Use data attributes for JS modal confirm --}}
                    <form method="POST" action="{{ route('admin.inventory.destroy', $p) }}" class="del-form" style="display:inline">
                      @csrf
                      @method('DELETE')
                      <button type="button" class="btn-delete" data-name="{{ $p->name }}" data-action="{{ route('admin.inventory.destroy', $p) }}">Delete</button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="4">No products.</td>
              </tr>
              @endforelse
            </tbody>
          </table>

          <div class="pagination" aria-hidden="true">
            {{ $items->appends(['q' => $q ?? ''])->links() }}
          </div>
        </div>
      </div>
    </main>
  </div>

  {{-- ---------- Modal (inserted via JS) ---------- --}}
  <div id="confirm-modal-backdrop" class="modal-backdrop" aria-hidden="true" role="dialog" aria-labelledby="confirm-modal-title" style="display:none">
    <div class="modal" role="document">
      <h3 id="confirm-modal-title">Delete product</h3>
      <p id="confirm-modal-text">Are you sure you want to delete this product? This action cannot be undone.</p>
      <div class="row">
        <button id="modal-cancel" class="btn btn-cancel">Cancel</button>
        <button id="modal-confirm" class="btn btn-confirm">Delete</button>
      </div>
    </div>
  </div>

  {{-- ---------- JS Improvements ---------- --}}
  <script>
    (function(){
      // Sidebar toggle: smooth collapse/expand
      const sidebar = document.getElementById('sidebar');
      const toggle = document.getElementById('sidebar-toggle');
      toggle?.addEventListener('click', function(){
        const collapsed = sidebar.classList.toggle('collapsed');
        toggle.setAttribute('aria-expanded', (!collapsed).toString());
        // keep focus for accessibility
        toggle.focus();
      });

      // Debounced search: wait 500ms after typing to submit
      const searchInput = document.getElementById('search-input');
      let searchTimer = null;
      if(searchInput){
        searchInput.addEventListener('input', function(){
          if(searchTimer) clearTimeout(searchTimer);
          searchTimer = setTimeout(()=> {
            // Submit the closest form
            const form = searchInput.closest('form');
            // If empty, still submit to clear filter (optional)
            form.submit();
          }, 500);
        });
      }

      // Custom modal confirm for delete (improves UX over window.confirm)
      const modalBackdrop = document.getElementById('confirm-modal-backdrop');
      const modalText = document.getElementById('confirm-modal-text');
      const modalConfirm = document.getElementById('modal-confirm');
      const modalCancel = document.getElementById('modal-cancel');
      let activeForm = null;

      // Open modal helper
      function openModal(message, form){
        modalText.textContent = message;
        activeForm = form;
        modalBackdrop.style.display = 'flex';
        setTimeout(()=> modalBackdrop.classList.add('show'), 10);
        modalCancel.focus();
      }

      // Close modal helper
      function closeModal(){
        modalBackdrop.classList.remove('show');
        setTimeout(()=> modalBackdrop.style.display = 'none', 160);
        activeForm = null;
      }

      // Attach event to each delete button
      document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function(e){
          const name = btn.getAttribute('data-name') || 'this item';
          const action = btn.getAttribute('data-action');
          const form = btn.closest('form');
          openModal(`Delete "${name}"? This action cannot be undone.`, form);
          // store action to form's action (already present but we'll set it to be safe)
          if(action && form) form.setAttribute('action', action);
        });
      });

      modalCancel.addEventListener('click', function(){ closeModal(); });
      modalBackdrop.addEventListener('click', function(e){
        if(e.target === modalBackdrop) closeModal();
      });

      // Confirm: submit the stored form
      modalConfirm.addEventListener('click', function(){
        if(activeForm){
          // create a hidden input to emulate normal submit (if needed), then submit
          activeForm.submit();
          closeModal();
        }
      });

      // Accessibility: ESC closes
      document.addEventListener('keydown', function(e){
        if(e.key === 'Escape' && modalBackdrop.classList.contains('show')){
          closeModal();
        }
      });

      // Small enhancement: keep table rows focusable for keyboard users (a11y)
      document.querySelectorAll('table.table tbody tr').forEach(tr => {
        tr.setAttribute('tabindex', '0');
      });

      // prevent accidental form submits if user presses Enter while typing search - handled by debounce
      if(searchInput){
        searchInput.addEventListener('keydown', function(e){
          if(e.key === 'Enter'){
            e.preventDefault();
            // immediate submit instead of waiting
            searchInput.closest('form').submit();
          }
        });
      }
    })();
  </script>
</body>
</html>
