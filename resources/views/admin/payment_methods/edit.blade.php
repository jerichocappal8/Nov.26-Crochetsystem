{{-- resources/views/admin/payment_methods/edit.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Edit Payment Method — {{ ucfirst($method->key ?? 'Method') }} — CrochetByRea Admin</title>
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

    /* Layout (copied from your orders layout) */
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

    main.main{flex:1;display:flex;flex-direction:column;min-height:100vh}
    header.topbar{display:flex;align-items:center;gap:14px;padding:18px 24px;background:transparent;border-bottom:1px solid rgba(0,0,0,0.04)}
    .hamburger{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;border:1px solid rgba(0,0,0,0.04);background:#fff;cursor:pointer}
    .page-title{margin:0;font-size:18px;font-weight:600}
    .shell{padding:24px;flex:1;display:flex;flex-direction:column}

    /* form card */
    .obox{max-width:880px;margin:0 auto}
    .obox .otop{margin-bottom:16px;display:flex;justify-content:space-between;align-items:center}
    .card{background:var(--card);border-radius:12px;padding:16px;border:1px solid rgba(15,20,25,0.03);box-shadow:var(--shadow)}
    label{display:block;margin-bottom:8px;font-weight:600;color:#111}
    input.form-control, select.form-control, textarea.form-control{width:100%;padding:10px;border-radius:8px;border:1px solid #eef1f4;background:#fff;box-sizing:border-box}
    .row{display:flex;gap:20px;flex-wrap:wrap}
    .col{flex:1;min-width:260px}
    .muted{color:var(--muted);font-size:13px}
    .btn{padding:8px 12px;border-radius:8px;border:0;background:linear-gradient(180deg,var(--accent-2),var(--accent));color:#fff;cursor:pointer}
    .btn-white{background:#fff;color:#111;border:1px solid #eef1f4}
    .btn-danger{background:#fff;border:1px solid #ffdede;color:#d32f2f}
    .file-card{min-width:260px;max-width:320px;width:320px;border-radius:12px;padding:12px;border:1px solid #eef2f7;background:#fff}
    .preview-img{max-width:320px;height:auto;border-radius:8px;border:1px solid #eee;box-shadow:var(--shadow)}
    .note{font-size:13px;color:var(--muted);margin-top:6px}
    .error{color:#b91c1c;font-size:13px;display:none}

    @media (max-width:980px){
      .obox{padding:0 12px}
      .file-card, .preview-img{width:100%;max-width:100%}
    }
  </style>
</head>
<body>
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

        <a href="{{ url('/admin/payment-methods/gcash/edit') }}" class="{{ request()->is('admin/payment-methods/*') ? 'active' : '' }}">
          <svg class="icon" viewBox="0 0 24 24" fill="none"><path d="M12 3l9 4v10l-9 4-9-4V7l9-4z" stroke="currentColor" stroke-width="2"/></svg>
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

        <h1 class="page-title">Payment method — {{ ucfirst($method->key ?? 'Method') }}</h1>
      </header>

      <div class="shell">
        <div class="obox">
          <div class="otop">
            <div style="font-weight:700;font-size:16px">Edit {{ ucfirst($method->key ?? 'Method') }}</div>
            <div style="display:flex;gap:8px;align-items:center;">
              <a href="{{ route('admin.dashboard') }}" class="muted" style="font-size:14px;text-decoration:none;color:var(--accent)">← Back to dashboard</a>
            </div>
          </div>

          @if(session('success'))
            <div class="card" style="border-left:4px solid var(--success);padding:12px;margin-bottom:12px;background:#ECFFED;color:#166534">
              {{ session('success') }}
            </div>
          @endif

          @if($errors->any())
            <div class="card" style="border-left:4px solid var(--danger);padding:12px;margin-bottom:12px;background:#FFF4F4;color:#991B1B">
              <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form class="card" action="{{ route('admin.payment_methods.update', $method->key) }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-direction:column;gap:12px">
            @csrf
            @method('PUT')

            <div class="row" style="align-items:flex-end">
              <div class="col">
                <label for="name">Display name</label>
                <input id="name" name="name" class="form-control" value="{{ old('name', $method->name) }}" required>
              </div>

              <div style="min-width:220px;align-self:flex-end">
                <label style="display:block;margin-bottom:6px;font-weight:600;color:#111">Status</label>
                <label style="display:inline-flex;align-items:center;gap:8px;cursor:pointer">
                  <input type="checkbox" id="active" name="active" value="1" class="form-check-input" {{ $method->active ? 'checked' : '' }}>
                  <span style="font-size:14px;color:var(--muted)">{{ $method->active ? 'Active' : 'Disabled' }}</span>
                </label>
              </div>
            </div>

            <div>
              <label for="qr_image">Gcash QR Image (jpg/png)</label>

              <div id="uploader" style="display:flex;gap:16px;align-items:flex-start;flex-wrap:wrap;">
                <div class="file-card" aria-live="polite">
                  <div style="font-size:13px;color:var(--muted);margin-bottom:8px">Current QR</div>

                  @if($method->qr_path)
                    <img id="currentQr" src="{{ preg_match('~^https?://~', $method->qr_path) ? $method->qr_path : (Storage::exists($method->qr_path) ? Storage::url($method->qr_path) : asset($method->qr_path)) }}"
                         alt="QR" style="width:100%;height:auto;border-radius:8px;box-shadow:var(--shadow);border:1px solid #eee">
                  @else
                    <div id="noQr" style="padding:20px;border-radius:8px;background:#fbfcfe;border:1px dashed #e6eef7;color:var(--muted);text-align:center;">
                      No QR uploaded yet.
                    </div>
                  @endif
                </div>

                <div style="flex:1;min-width:260px">
                  <div style="display:flex;flex-direction:column;gap:8px">
                    <div style="display:flex;gap:10px;align-items:center">
                      <input type="file" id="qr_image" name="qr_image" accept="image/png,image/jpeg" style="display:none;">
                      <button type="button" id="chooseBtn" class="btn btn-white" style="padding:10px 14px;border-radius:10px;cursor:pointer">Choose file</button>

                      <div id="fileName" class="muted" style="font-size:13px">No file chosen</div>
                    </div>

                    <div id="previewWrap" style="display:none;margin-top:6px">
                      <div style="font-size:13px;color:var(--muted);margin-bottom:6px">Preview</div>
                      <img id="previewImg" src="" alt="preview" class="preview-img">
                      <div style="margin-top:8px">
                        <button type="button" id="removeFile" class="btn-white" style="padding:8px 10px;border-radius:8px;cursor:pointer">Remove</button>
                      </div>
                    </div>

                    <div id="clientError" class="error"></div>

                    <div class="note">Upload a new QR to replace the current one. Allowed: jpg, png. Max 5MB.</div>
                  </div>
                </div>
              </div>
            </div>

            <div style="display:flex;gap:12px;align-items:center;margin-top:6px">
              <button type="submit" class="btn" style="font-weight:600">Save</button>
              <a href="{{ url()->previous() }}" class="btn-white" style="display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;text-decoration:none;color:#111">Cancel</a>

              @if($method->qr_path)
                <button type="button" id="deleteQr" class="btn-danger" style="margin-left:auto;padding:8px 12px;border-radius:10px;cursor:pointer">Remove current QR</button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>

  <script>
    (function(){
      const MAX_BYTES = 5 * 1024 * 1024; // 5MB
      const ALLOWED = ['image/png', 'image/jpeg'];

      const fileInput = document.getElementById('qr_image');
      const chooseBtn = document.getElementById('chooseBtn');
      const fileNameEl = document.getElementById('fileName');
      const previewWrap = document.getElementById('previewWrap');
      const previewImg = document.getElementById('previewImg');
      const removeFileBtn = document.getElementById('removeFile');
      const noQr = document.getElementById('noQr');
      const currentQr = document.getElementById('currentQr');
      const deleteQr = document.getElementById('deleteQr');
      const clientError = document.getElementById('clientError');

      function showClientError(msg) {
        if (!clientError) return;
        clientError.textContent = msg;
        clientError.style.display = msg ? 'block' : 'none';
      }

      chooseBtn?.addEventListener('click', () => fileInput.click());

      fileInput?.addEventListener('change', function () {
        showClientError('');
        const file = this.files && this.files[0];
        if (!file) {
          fileNameEl.textContent = 'No file chosen';
          previewWrap.style.display = 'none';
          if (currentQr) currentQr.style.opacity = '1';
          if (noQr) noQr.style.display = '';
          return;
        }

        if (!ALLOWED.includes(file.type)) {
          showClientError('Unsupported file type. Allowed: jpg, png.');
          fileInput.value = '';
          fileNameEl.textContent = 'No file chosen';
          return;
        }

        if (file.size > MAX_BYTES) {
          showClientError('File too large. Max size is 5MB.');
          fileInput.value = '';
          fileNameEl.textContent = 'No file chosen';
          return;
        }

        const sizeKB = Math.round(file.size / 1024);
        fileNameEl.textContent = `${file.name} (${sizeKB} KB)`;

        const reader = new FileReader();
        reader.onload = (e) => {
          previewImg.src = e.target.result;
          previewWrap.style.display = 'block';
          if (noQr) noQr.style.display = 'none';
          if (currentQr) currentQr.style.opacity = '0.4';
        };
        reader.readAsDataURL(file);
      });

      removeFileBtn?.addEventListener('click', () => {
        fileInput.value = '';
        fileNameEl.textContent = 'No file chosen';
        previewWrap.style.display = 'none';
        if (currentQr) currentQr.style.opacity = '1';
        if (noQr) noQr.style.display = '';
        showClientError('');
      });

      deleteQr?.addEventListener('click', function () {
        if (!confirm('Remove current QR image? This will only take effect after saving.')) return;

        let input = document.querySelector('input[name="delete_qr"]');
        if (!input) {
          input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'delete_qr';
          input.value = '1';
          document.querySelector('form').appendChild(input);
        } else {
          input.value = '1';
        }

        if (currentQr) currentQr.style.display = 'none';
        if (noQr) noQr.style.display = '';
        alert('Marked for deletion. Click Save to apply changes.');
      });

      const form = document.querySelector('form');
      form?.addEventListener('submit', function (e) {
        showClientError('');
        const f = fileInput && fileInput.files && fileInput.files[0];
        if (f) {
          if (!ALLOWED.includes(f.type)) {
            e.preventDefault();
            showClientError('Unsupported file type. Allowed: jpg, png.');
            return;
          }
          if (f.size > MAX_BYTES) {
            e.preventDefault();
            showClientError('File too large. Max size is 5MB.');
            return;
          }
        }
      });

      // Sidebar toggle (same behavior as orders view)
      const sidebar = document.getElementById('sidebar');
      const toggle = document.getElementById('sidebar-toggle');
      toggle?.addEventListener('click', () => {
        const collapsed = sidebar.classList.toggle('collapsed');
        toggle.setAttribute('aria-expanded', (!collapsed).toString());
      });
    })();
  </script>
</body>
</html>
