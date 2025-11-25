{{-- resources/views/admin/inventory-create-singlefile.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Add Product — CrochetByRea Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    :root{
      --sidebar-bg:#2d3438;
      --accent:#2d9cdb;
      --muted:#9aa3ab;
      --card:#ffffff;
      --danger:#ef4444;
      --radius:12px;
      --shadow: 0 10px 30px rgba(20,20,30,0.06);
      --chip-bg:#f3f6f9;
      --tile-hover: rgba(45,156,219,0.06);
      --focus: 0 0 0 4px rgba(45,156,219,0.15);
    }

    *{box-sizing:border-box;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Helvetica,Arial;}
    html,body{height:100%;margin:0;background:#f6f7f9;color:#111;-webkit-font-smoothing:antialiased}

    /* Layout left unchanged */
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
    header.topbar{display:flex;align-items:center;gap:14px;padding:18px 28px;background:transparent;border-bottom:1px solid rgba(0,0,0,0.04)}
    .hamburger{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:8px;border:1px solid rgba(0,0,0,0.04);background:#fff;cursor:pointer}
    .page-title{margin:0;font-size:18px;font-weight:600}
    .shell{padding:28px 36px}
    .card{background:var(--card);border-radius:var(--radius);padding:20px;box-shadow:var(--shadow);border:1px solid rgba(15,20,25,0.03)}
    h1{margin:0 0 12px 0;font-size:22px}
    .box{margin-top:12px}
    form .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
    form .grid > div{display:flex;flex-direction:column;gap:8px}
    form label{font-size:13px;color:#333}
    input[type="text"], input[type="number"], textarea, select{
      padding:10px 12px;border-radius:8px;border:1px solid #eef1f4;background:#fbfbfd;outline:0;font-size:14px
    }
    textarea{min-height:120px;resize:vertical;padding-top:10px}
    .full{grid-column:1 / -1}
    .row{display:flex;gap:12px;justify-content:flex-end;margin-top:18px}
    .btn{padding:10px 12px;border-radius:10px;border:0;cursor:pointer}
    .btn-primary{background:var(--accent);color:#fff}
    .btn-gray{background:#fff;border:1px solid #eef1f4;color:#111}
    .err{color:var(--danger);font-size:13px;margin-top:4px}
    #new-images-preview{display:flex;flex-wrap:wrap;gap:8px;margin-top:8px}
    #new-images-preview img{width:100px;height:100px;object-fit:cover;border-radius:8px;border:1px solid #e6e9ee}
    .hint{font-size:13px;color:var(--muted)}

    /* Colors UI */
    .colors-section { margin-top: 6px; }
    .color-controls { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
    .color-search { flex:1; min-width:180px; display:flex; gap:8px; align-items:center; }
    .color-search input[type="text"] { flex:1; padding:10px 12px; border-radius:8px; border:1px solid #e6eef6; background:#fff; }
    .color-add { display:flex; gap:8px; align-items:center; }
    .color-add input { padding:8px 10px; border-radius:8px; border:1px solid #eef1f4; background:#fff; min-width:140px; }
    .color-add .add-btn { padding:8px 12px; border-radius:8px; border:0; cursor:pointer; background:var(--accent); color:#fff; }

    .palette { margin-top:12px; display:grid; grid-template-columns: repeat(auto-fill,minmax(120px,1fr)); gap:10px; }
    .tile { display:flex; align-items:center; gap:10px; padding:10px; border-radius:10px; background:#fff; border:1px solid #eef3f6; cursor:pointer; transition: all .12s ease; }
    .tile:hover { box-shadow: 0 6px 18px rgba(15,20,25,0.06); transform: translateY(-2px); }
    .tile:focus { outline: none; box-shadow: var(--focus); }
    .swatch-wrap { width:36px; height:36px; border-radius:8px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(0,0,0,0.04); }
    .swatch { width:24px; height:24px; border-radius:6px; border:1px solid rgba(0,0,0,0.06); box-shadow: inset 0 1px 0 rgba(255,255,255,0.2); }

    .tile .name { font-size:13px; color:#1f2937; font-weight:600; }
    .tile .meta { font-size:12px; color:var(--muted); margin-left:auto; }

    .tile.selected { border-color: var(--accent); box-shadow: 0 8px 24px rgba(45,156,219,0.08); background: linear-gradient(180deg, rgba(45,156,219,0.03), #fff); }

    .selected-chips { display:flex; gap:8px; flex-wrap:wrap; margin-top:12px; align-items:center; }
    .chip { display:inline-flex; gap:8px; align-items:center; padding:6px 10px; border-radius:999px; background:var(--chip-bg); border:1px solid #e6eef6; font-size:13px; }
    .chip .chip-swatch { width:14px; height:14px; border-radius:4px; border:1px solid rgba(0,0,0,0.06); }
    .chip .chip-remove { margin-left:6px; cursor:pointer; font-weight:700; color:#6b7280; padding:2px 4px; border-radius:6px; background:transparent; border:none; }
    .chip .chip-remove:focus { outline: none; box-shadow: var(--focus); }

    /* per-color image uploaders */
    .color-image-fields {
      margin-top:12px;
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .color-image-field {
      padding:10px 12px;
      border-radius:10px;
      background:#fafbff;
      border:1px dashed #d2d9e5;
      display:flex;
      flex-direction:column;
      gap:6px;
    }

    .color-image-field label {
      font-size:13px;
      font-weight:600;
      color:#1f2937;
    }

    .color-image-field .hint {
      font-size:12px;
    }

    /* per-color image previews */
    .color-preview {
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      margin-top:4px;
    }

    .color-preview img {
      width:80px;
      height:80px;
      object-fit:cover;
      border-radius:8px;
      border:1px solid #e6e9ee;
    }

    @media (max-width:920px){
      aside.side{width:72px}
      aside.side:not(.collapsed){width:72px}
      .grid{grid-template-columns:1fr}
      .palette { grid-template-columns: repeat(auto-fill,minmax(140px,1fr)); }
    }
  </style>
</head>
<body>
  <div class="layout">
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

        <a href="{{ Route::has('admin.reports.index') ? route('admin.reports.index') : route('admin.dashboard') }}">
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
      <header class="topbar">
        <button id="sidebar-toggle" class="hamburger" aria-label="Toggle sidebar" aria-expanded="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2"/></svg>
        </button>
        <h1 class="page-title">Add Product</h1>
      </header>

      <div class="shell">
        <div class="card">
          <h1>Add Product</h1>

          <div class="box">
            <form id="create-product-form" method="POST" action="{{ route('admin.inventory.store') }}" enctype="multipart/form-data" novalidate>
              @csrf

              <div class="grid">
                <div>
                  <label for="name">Name</label>
                  <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                  @error('name')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="sku">SKU</label>
                  <input id="sku" name="sku" type="text" value="{{ old('sku') }}">
                  @error('sku')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="category">Category</label>
                  <select id="category" name="category">
                    <option value="">— None —</option>
                    @foreach($categories as $cat)
                      <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                  </select>
                  @error('category')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="price">Price (₱)</label>
                  <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price') }}" required>
                  @error('price')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="stock_level">Stock Qty</label>
                  <input id="stock_level" name="stock_level" type="number" min="0" value="{{ old('stock_level',0) }}" required>
                  @error('stock_level')<div class="err">{{ $message }}</div>@enderror
                </div>

                {{-- Available colors + per-color images --}}
                <div class="full">
                  <label>Available Colors <span class="hint">(select one or more)</span></label>
                  <div class="colors-section card" style="padding:12px; border-radius:10px;">
                    <div class="color-controls">
                      <div class="color-search" style="flex:1">
                        <input id="color-filter" type="text" placeholder="Search colors (e.g. blue, pink)" aria-label="Filter colors">
                        <div style="width:12px"></div>
                      </div>

                      <div class="color-add" role="group" aria-label="Add custom color">
                        <input id="custom_color_name" type="text" placeholder="Name (e.g. Sky Blue)" aria-label="Custom color name">
                        <input id="custom_color_hex" type="text" placeholder="#hex (optional)" aria-label="Custom color hex" style="width:100px">
                        <button id="custom_add_btn" type="button" class="add-btn">Add</button>
                      </div>
                    </div>

                    {{-- Palette grid --}}
                    <div id="palette" class="palette" role="list" aria-label="Color palette">
                      {{-- JS will render tiles here --}}
                    </div>

                    {{-- Selected chips --}}
                    <div id="selected-chips" class="selected-chips" aria-live="polite" style="margin-top:10px"></div>

                    {{-- Per-color image uploaders --}}
                    <div id="color-image-fields" class="color-image-fields"></div>

                    <div class="hint" style="margin-top:8px">
                      Selected colors will be submitted as <code>available_colors[]</code>.  
                      Any images below will be grouped by color as <code>color_images[color][]</code>.
                    </div>
                  </div>

                  @error('available_colors')<div class="err">{{ $message }}</div>@enderror
                </div>

                <div>
                  <label for="images">General Images <span class="hint">(optional, up to 8)</span></label>
                  <input id="images" type="file" name="images[]" accept="image/*" multiple>
                  @error('images')<div class="err">{{ $message }}</div>@enderror
                  @error('images.*')<div class="err">{{ $message }}</div>@enderror
                  <div id="new-images-preview" aria-live="polite"></div>
                </div>

                <div class="full">
                  <label for="description">Description</label>
                  <textarea id="description" name="description">{{ old('description') }}</textarea>
                </div>
              </div>

              {{-- Hidden inputs container for color names --}}
              <div id="hidden-color-inputs"></div>

              <div class="row">
                <a class="btn btn-gray" href="{{ route('admin.inventory.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save</button>
              </div>
            </form>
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

      // General images preview (top-level)
      const imagesInput = document.getElementById('images');
      const previewContainer = document.getElementById('new-images-preview');
      if(imagesInput){
        imagesInput.addEventListener('change', (e) => {
          previewContainer.innerHTML = '';
          const files = Array.from(e.target.files).slice(0,8);
          files.forEach(file => {
            if(!file.type.startsWith('image/')) return;
            const img = document.createElement('img');
            img.alt = file.name;
            img.style.width = '100px';
            img.style.height = '100px';
            img.style.objectFit = 'cover';
            img.style.borderRadius = '8px';
            img.style.border = '1px solid #e6e9ee';
            const reader = new FileReader();
            reader.onload = ev => img.src = ev.target.result;
            reader.readAsDataURL(file);
            previewContainer.appendChild(img);
          });
          if(files.length > 8){
            const note = document.createElement('div');
            note.className = 'hint';
            note.textContent = 'Only the first 8 images will be previewed.';
            previewContainer.appendChild(note);
          }
        });
      }

      // Colors UI logic
      const serverColors = (function(){
        try {
          return {!! json_encode($colors ?? []) !!};
        } catch (err) {
          console.error(err);
          return {};
        }
      })();

      const paletteEl        = document.getElementById('palette');
      const filterInput      = document.getElementById('color-filter');
      const selectedChipsEl  = document.getElementById('selected-chips');
      const hiddenInputs     = document.getElementById('hidden-color-inputs');
      const colorImageFields = document.getElementById('color-image-fields');

      // from old form values (on validation error, etc.)
      const initial = {!! json_encode(old('available_colors', [])) !!} || [];
      const selected = new Map(); // name => { name, hex }

      function keyOf(name){
        return String(name || '').trim();
      }

      function renderPalette(filter = '') {
        paletteEl.innerHTML = '';
        const entries = Object.entries(serverColors);
        entries.sort((a,b) => a[0].localeCompare(b[0], undefined, { sensitivity: 'base' }));

        const f = filter.trim().toLowerCase();

        for (const [name, hex] of entries) {
          if (f && !name.toLowerCase().includes(f) && !(hex || '').toLowerCase().includes(f)) continue;

          const tile = document.createElement('button');
          tile.type = 'button';
          tile.className = 'tile';
          tile.setAttribute('role','listitem');
          tile.dataset.name = name;
          tile.dataset.hex  = hex || '';

          const swWrap = document.createElement('div');
          swWrap.className = 'swatch-wrap';
          const sw = document.createElement('span');
          sw.className = 'swatch';
          sw.style.background = hex || stringToColor(name);
          swWrap.appendChild(sw);

          const label = document.createElement('div');
          label.className = 'name';
          label.textContent = name;

          tile.appendChild(swWrap);
          tile.appendChild(label);

          if (selected.has(keyOf(name))) {
            tile.classList.add('selected');
          }

          tile.addEventListener('click', onTileClick);
          tile.addEventListener('keydown', (ev) => {
            if (ev.key === 'Enter' || ev.key === ' ') {
              ev.preventDefault();
              onTileClick.call(tile, ev);
            }
          });

          paletteEl.appendChild(tile);
        }

        if (paletteEl.children.length === 0) {
          const empty = document.createElement('div');
          empty.className = 'hint';
          empty.textContent = 'No colors match your search. Add a custom color below.';
          paletteEl.appendChild(empty);
        }
      }

      function onTileClick() {
        const name = this.dataset.name;
        const hex  = this.dataset.hex || '';
        toggleSelect(name, hex);
        renderPalette(filterInput.value || '');
      }

      function toggleSelect(name, hex) {
        const k = keyOf(name);
        if (!k) return;

        if (selected.has(k)) {
          selected.delete(k);
        } else {
          selected.set(k, { name: k, hex: hex || null });
        }

        renderChips();
        syncHiddenInputs();
        renderColorImageFields();
      }

      function renderChips() {
        selectedChipsEl.innerHTML = '';

        for (const [k, v] of selected.entries()) {
          const chip = document.createElement('div');
          chip.className = 'chip';
          chip.dataset.name = v.name;

          const sw = document.createElement('span');
          sw.className = 'chip-swatch';
          sw.style.background = v.hex || stringToColor(v.name);
          chip.appendChild(sw);

          const txt = document.createElement('span');
          txt.textContent = v.name;
          chip.appendChild(txt);

          const remove = document.createElement('button');
          remove.type = 'button';
          remove.className = 'chip-remove';
          remove.setAttribute('aria-label', 'Remove ' + v.name);
          remove.textContent = '×';
          remove.addEventListener('click', () => {
            selected.delete(k);
            renderChips();
            syncHiddenInputs();
            renderColorImageFields();
            renderPalette(filterInput.value || '');
          });
          chip.appendChild(remove);

          selectedChipsEl.appendChild(chip);
        }
      }

      // UPDATED: per-color image fields with preview
      function renderColorImageFields() {
        if (!colorImageFields) return;
        colorImageFields.innerHTML = '';

        for (const [_, v] of selected.entries()) {
          const wrap = document.createElement('div');
          wrap.className = 'color-image-field';

          const label = document.createElement('label');
          label.textContent = `Images for ${v.name}`;
          wrap.appendChild(label);

          const input = document.createElement('input');
          input.type = 'file';
          input.name = `color_images[${v.name}][]`;
          input.multiple = true;          // allow multiple images per color
          input.accept = 'image/*';
          wrap.appendChild(input);

          const hint = document.createElement('div');
          hint.className = 'hint';
          hint.textContent = 'Upload one or more images for this color.';
          wrap.appendChild(hint);

          // preview container for this color
          const preview = document.createElement('div');
          preview.className = 'color-preview';
          wrap.appendChild(preview);

          // show thumbnails when files are picked
          input.addEventListener('change', () => {
            preview.innerHTML = '';

            const files = Array.from(input.files || []);
            files.forEach(file => {
              if (!file.type.startsWith('image/')) return;

              const img = document.createElement('img');
              img.alt = file.name;
              const reader = new FileReader();
              reader.onload = e => img.src = e.target.result;
              reader.readAsDataURL(file);

              preview.appendChild(img);
            });
          });

          colorImageFields.appendChild(wrap);
        }
      }

      function syncHiddenInputs() {
        hiddenInputs.innerHTML = '';
        for (const [_, v] of selected.entries()) {
          const inp = document.createElement('input');
          inp.type = 'hidden';
          inp.name = 'available_colors[]';
          inp.value = v.name;
          hiddenInputs.appendChild(inp);
        }
      }

      const customNameInput = document.getElementById('custom_color_name');
      const customHexInput  = document.getElementById('custom_color_hex');
      const customAddBtn    = document.getElementById('custom_add_btn');

      if (customAddBtn) {
        customAddBtn.addEventListener('click', () => {
          let name = (customNameInput.value || '').trim();
          let hex  = (customHexInput.value || '').trim();

          if (!name) {
            customNameInput.focus();
            return;
          }

          if (hex && hex[0] !== '#') hex = '#' + hex;

          if (!serverColors[name]) {
            serverColors[name] = hex || '';
          }

          selected.set(keyOf(name), { name, hex: hex || null });

          customNameInput.value = '';
          customHexInput.value  = '';

          renderChips();
          syncHiddenInputs();
          renderColorImageFields();
          renderPalette(filterInput.value || '');
        });
      }

      if (filterInput) {
        filterInput.addEventListener('input', () => {
          renderPalette(filterInput.value || '');
        });
      }

      function stringToColor(str) {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
          hash = str.charCodeAt(i) + ((hash << 5) - hash);
        }
        let color = '#';
        for (let i = 0; i < 3; i++) {
          const value = (hash >> (i * 8)) & 0xFF;
          color += ('00' + value.toString(16)).slice(-2);
        }
        return color;
      }

      (function initColors(){
        (initial || []).forEach(s => {
          const k = keyOf(s);
          if (!k) return;
          const hex = serverColors[k] ?? null;
          selected.set(k, { name: k, hex: hex || null });
        });

        renderChips();
        syncHiddenInputs();
        renderColorImageFields();
        renderPalette();
      })();

      // basic client-side validation
      const form = document.getElementById('create-product-form');
      form?.addEventListener('submit', function(e){
        const name  = document.getElementById('name').value.trim();
        const price = document.getElementById('price').value;

        if (!name || price === '' || Number(price) < 0) {
          e.preventDefault();
          alert('Please provide a valid product name and non-negative price.');
          if (!name) document.getElementById('name').focus();
          return false;
        }

        // make sure color hidden inputs are up-to-date
        syncHiddenInputs();

        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
          submitBtn.disabled = true;
        }
      });

    })();
  </script>
</body>
</html>
