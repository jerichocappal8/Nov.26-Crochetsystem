@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="profile-page">
  <div class="profile-card">
    <h1 class="profile-title">Your Profile</h1>

    @if(session('success'))
      <div class="notice success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="profile-form" id="profileForm">
        @csrf
        @method('PUT')

        {{-- Basic Info --}}
        <div class="form-row">
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-row">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-row">
            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">
        </div>

        {{-- Address Section --}}
        <h2 class="section-title">Address</h2>

        <div class="address-grid">

            <div class="form-row">
                <label>House Number</label>
                <input type="text" name="house_number" value="{{ old('house_number', $user->house_number) }}">
            </div>

            <div class="form-row">
                <label>Street</label>
                <input type="text" name="street" value="{{ old('street', $user->street) }}">
            </div>

            {{-- PROVINCE --}}
            <div class="form-row">
                <label>Province</label>
                <select id="province_select" aria-hidden="true" style="display:none;">
                    <option value="">Select Province</option>
                    @foreach($provinces as $p)
                        <option value="{{ $p->id }}" {{ ($user->province_id == $p->id) ? 'selected' : '' }}>{{ $p->name }}</option>
                    @endforeach
                </select>

                <div class="fancy-select" id="province_fancy" data-target="province_select" tabindex="0" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-controls="province_listbox" aria-label="Province">
                  <span class="fancy-label">Select Province</span>
                  <button class="fancy-clear" aria-label="Clear selection" title="Clear" hidden>&times;</button>
                </div>
            </div>

            {{-- CITY --}}
            <div class="form-row">
                <label>City / Municipality</label>
                <select id="city_select" aria-hidden="true" style="display:none;">
                    <option value="">Select City</option>
                    @if(isset($cities) && $cities->count())
                      @foreach($cities as $c)
                        <option value="{{ $c->id }}" {{ ($user->city_id == $c->id) ? 'selected' : '' }}>{{ $c->name }}</option>
                      @endforeach
                    @endif
                </select>
                <div class="fancy-select" id="city_fancy" data-target="city_select" tabindex="0" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-controls="city_listbox" aria-label="City or Municipality">
                  <span class="fancy-label">Select City</span>
                  <button class="fancy-clear" aria-label="Clear selection" title="Clear" hidden>&times;</button>
                </div>
            </div>

            {{-- BARANGAY --}}
            <div class="form-row">
                <label>Barangay</label>
                <select id="barangay_select" aria-hidden="true" style="display:none;">
                    <option value="">Select Barangay</option>
                    @if(isset($barangays) && $barangays->count())
                      @foreach($barangays as $b)
                        <option value="{{ $b->id }}" {{ ($user->barangay_id == $b->id) ? 'selected' : '' }}>{{ $b->name }}</option>
                      @endforeach
                    @endif
                </select>
                <div class="fancy-select" id="barangay_fancy" data-target="barangay_select" tabindex="0" role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-controls="barangay_listbox" aria-label="Barangay">
                  <span class="fancy-label">Select Barangay</span>
                  <button class="fancy-clear" aria-label="Clear selection" title="Clear" hidden>&times;</button>
                </div>
            </div>

            <div class="form-row">
                <label>Postal Code</label>
                <input type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}">
            </div>
        </div>

        {{-- Hidden inputs (THESE ARE SENT TO DATABASE) --}}
        <input type="hidden" name="province_id" id="province_id" value="{{ $user->province_id }}">
        <input type="hidden" name="city_id" id="city_id" value="{{ $user->city_id }}">
        <input type="hidden" name="barangay_id" id="barangay_id" value="{{ $user->barangay_id }}">

        <input type="hidden" name="province" id="province" value="{{ $user->province }}">
        <input type="hidden" name="city" id="city" value="{{ $user->city }}">
        <input type="hidden" name="barangay" id="barangay" value="{{ $user->barangay }}">

        <h2 class="section-title">Security</h2>

        <div class="form-row">
            <label>New Password (optional)</label>
            <input type="password" name="password">
        </div>

        <div class="form-row">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn save-btn">Save Changes</button>
        </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {

    /* Elements */
    const provinceSelect   = document.getElementById("province_select");
    const citySelect       = document.getElementById("city_select");
    const barangaySelect   = document.getElementById("barangay_select");

    const provinceID   = document.getElementById("province_id");
    const cityID       = document.getElementById("city_id");
    const barangayID   = document.getElementById("barangay_id");

    const province = document.getElementById("province");
    const city     = document.getElementById("city");
    const barangay = document.getElementById("barangay");

    const provinceFancy = document.getElementById("province_fancy");
    const cityFancy     = document.getElementById("city_fancy");
    const barangayFancy = document.getElementById("barangay_fancy");

    const fancyMap = {
      province_select: provinceFancy,
      city_select: cityFancy,
      barangay_select: barangayFancy
    };

    /* Build dropdown panel (one per fancy) */
    function buildListFor(selectEl, fancyEl) {
      if (fancyEl._panel) return;

      const panel = document.createElement('div');
      panel.className = 'fancy-panel';
      panel.setAttribute('role','listbox');
      panel.id = fancyEl.id.replace('_fancy','') + '_listbox';

      const searchWrap = document.createElement('div');
      searchWrap.className = 'fancy-search';
      const searchInput = document.createElement('input');
      searchInput.type = 'search';
      searchInput.className = 'fancy-search-input';
      searchInput.placeholder = 'Search...';
      searchWrap.appendChild(searchInput);

      const list = document.createElement('div');
      list.className = 'fancy-list';

      panel.appendChild(searchWrap);
      panel.appendChild(list);
      document.body.appendChild(panel);

      fancyEl._panel = panel;
      fancyEl._list = list;
      fancyEl._search = searchInput;

      // search filter
      searchInput.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        Array.from(selectEl.options).forEach(opt => {
          const el = list.querySelector(`[data-val="${opt.value}"]`);
          if (!el) return;
          const text = opt.textContent.toLowerCase();
          el.style.display = q === '' || text.includes(q) ? '' : 'none';
        });
      });

      // keyboard navigation
      panel.addEventListener('keydown', (ev) => {
        const visibleItems = Array.from(list.querySelectorAll('.fancy-item')).filter(i=>i.offsetParent !== null);
        if (visibleItems.length === 0) return;
        const current = panel.querySelector('.fancy-item.focused');
        let idx = visibleItems.indexOf(current);
        if (ev.key === 'ArrowDown') { ev.preventDefault(); idx = (idx + 1) % visibleItems.length; focusItem(visibleItems[idx]); }
        else if (ev.key === 'ArrowUp') { ev.preventDefault(); idx = (idx - 1 + visibleItems.length) % visibleItems.length; focusItem(visibleItems[idx]); }
        else if (ev.key === 'Enter') { ev.preventDefault(); if (current) current.click(); }
        else if (ev.key === 'Escape') hidePanel(fancyEl);
      });

      // click outside closes
      document.addEventListener('click', (e) => {
        if (!panel.contains(e.target) && !fancyEl.contains(e.target)) hidePanel(fancyEl);
      });

      // stop page from closing the panel when scrolling inside the panel
      list.addEventListener('wheel', (e) => { e.stopPropagation(); }, { passive: true });
      list.addEventListener('touchmove', (e) => { e.stopPropagation(); }, { passive: true });

      function focusItem(item) {
        list.querySelectorAll('.fancy-item').forEach(i => i.classList.remove('focused'));
        if (item) { item.classList.add('focused'); item.scrollIntoView({ block: 'nearest' }); }
      }
    }

    function openPanel(selectEl, fancyEl) {
      buildListFor(selectEl, fancyEl);

      const list = fancyEl._list;
      list.innerHTML = '';
      Array.from(selectEl.options).forEach(opt => {
        const item = document.createElement('div');
        item.className = 'fancy-item';
        item.setAttribute('data-val', opt.value);
        item.setAttribute('role','option');
        item.textContent = opt.textContent;
        if (opt.value && getHiddenIdFor(selectEl.id).value == opt.value) item.classList.add('selected');

        item.addEventListener('click', (ev) => {
          ev.stopPropagation();
          setSelectionFromFancy(selectEl, fancyEl, opt.value, opt.textContent);
          hidePanel(fancyEl);
          fancyEl.focus();
        });
        list.appendChild(item);
      });

      // position panel in document coordinates so it scrolls with page
      const rect = fancyEl.getBoundingClientRect();
      const panel = fancyEl._panel;
      panel.style.minWidth = Math.max(rect.width, 260) + 'px';
      panel.style.display = 'block';

      const left = rect.left + window.scrollX;
      const belowTop = rect.bottom + window.scrollY + 8;
      const aboveTop = rect.top + window.scrollY - 8;

      const viewportHeight = window.innerHeight;
      const spaceBelow = (window.scrollY + viewportHeight) - (rect.bottom + window.scrollY) - 12;
      const spaceAbove = rect.top + window.scrollY - 12;

      const desiredMax = 300;
      if (spaceBelow >= Math.min(desiredMax, 120)) {
        panel.style.top = belowTop + 'px';
        panel.style.left = left + 'px';
        panel.style.maxHeight = Math.min(desiredMax, Math.max(120, spaceBelow)) + 'px';
      } else {
        const usedHeight = Math.min(desiredMax, Math.max(120, spaceAbove));
        panel.style.top = Math.max(8, aboveTop - usedHeight) + 'px';
        panel.style.left = left + 'px';
        panel.style.maxHeight = usedHeight + 'px';
      }

      panel.style.position = 'absolute';
      fancyEl.setAttribute('aria-expanded','true');
      fancyEl._search.value = '';
      fancyEl._search.focus();

      const selected = panel.querySelector('.fancy-item.selected');
      if (selected) selected.classList.add('focused');
    }

    function hidePanel(fancyEl) {
      if (!fancyEl._panel) return;
      fancyEl._panel.style.display = 'none';
      fancyEl.setAttribute('aria-expanded','false');
    }

    function setSelectionFromFancy(selectEl, fancyEl, val, text) {
      const hiddenId = getHiddenIdFor(selectEl.id);
      hiddenId.value = val || '';

      const hiddenName = document.getElementById(selectEl.id.replace('_select',''));
      if (hiddenName) hiddenName.value = text || '';

      const label = fancyEl.querySelector('.fancy-label');
      label.textContent = text || (selectEl.options[selectEl.selectedIndex] ? selectEl.options[selectEl.selectedIndex].text : 'Select');
      const clearBtn = fancyEl.querySelector('.fancy-clear');
      if (val) clearBtn.hidden = false; else clearBtn.hidden = true;

      // If a province selected -> clear dependents & load cities
      if (selectEl.id === 'province_select') {
        document.getElementById('city_id').value = '';
        document.getElementById('barangay_id').value = '';
        document.getElementById('city').value = '';
        document.getElementById('barangay').value = '';
        setFancyLabel('city_select', 'Select City');
        setFancyLabel('barangay_select', 'Select Barangay');
        if (val) loadCities(val);
      }

      // If a city selected -> clear barangay & load barangays
      if (selectEl.id === 'city_select') {
        document.getElementById('barangay_id').value = '';
        document.getElementById('barangay').value = '';
        setFancyLabel('barangay_select', 'Select Barangay');
        if (val) loadBarangays(val);
      }

      const option = Array.from(selectEl.options).find(o => o.value == val);
      if (option) selectEl.value = val;
      else selectEl.value = '';

      // dispatch change (listeners may rely on it)
      selectEl.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function setFancyLabel(selectId, text) {
      const fancy = fancyMap[selectId];
      if (fancy) {
        fancy.querySelector('.fancy-label').textContent = text;
        const clearBtn = fancy.querySelector('.fancy-clear');
        clearBtn.hidden = true;
      }
    }

    function getHiddenIdFor(selectId) {
      if (selectId === 'province_select') return document.getElementById('province_id');
      if (selectId === 'city_select') return document.getElementById('city_id');
      if (selectId === 'barangay_select') return document.getElementById('barangay_id');
      return { value: '' };
    }

    /* Attach handlers */
    [provinceFancy, cityFancy, barangayFancy].forEach(fancy => {
      const targetId = fancy.dataset.target;
      const selectEl = document.getElementById(targetId);

      fancy.addEventListener('click', (e) => { e.stopPropagation(); openPanel(selectEl, fancy); });
      fancy.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openPanel(selectEl, fancy); }
        if (e.key === 'Backspace' || e.key === 'Delete') { setSelectionFromFancy(selectEl, fancy, '', ''); }
      });

      const cbtn = fancy.querySelector('.fancy-clear');
      cbtn.addEventListener('click', (e) => { e.stopPropagation(); setSelectionFromFancy(selectEl, fancy, '', ''); });
    });

    /* Prefill logic (page load) */
    if (provinceID.value) {
        loadCities(provinceID.value, true);
        if (province.value) setFancyLabel('province_select', province.value);
    } else setFancyLabel('province_select', 'Select Province');

    if (cityID.value) {
        loadBarangays(cityID.value, true);
        if (city.value) setFancyLabel('city_select', city.value);
    } else setFancyLabel('city_select', 'Select City');

    if (barangay.value) setFancyLabel('barangay_select', barangay.value);

    /* Native select change (keep parity if something else updates native selects) */
    provinceSelect.addEventListener("change", () => {
        const id = provinceSelect.value;
        const text = provinceSelect.options[provinceSelect.selectedIndex] ? provinceSelect.options[provinceSelect.selectedIndex].text : '';
        setSelectionFromFancy(provinceSelect, provinceFancy, id, text);
    });
    citySelect.addEventListener("change", () => {
        const id = citySelect.value;
        const text = citySelect.options[citySelect.selectedIndex] ? citySelect.options[citySelect.selectedIndex].text : '';
        setSelectionFromFancy(citySelect, cityFancy, id, text);
    });
    barangaySelect.addEventListener("change", () => {
        const id = barangaySelect.value;
        const text = barangaySelect.options[barangaySelect.selectedIndex] ? barangaySelect.options[barangaySelect.selectedIndex].text : '';
        setSelectionFromFancy(barangaySelect, barangayFancy, id, text);
    });

    /* Fetch helpers with safe label-preservation: they won't overwrite a user selection set while fetching */
    async function loadCities(provinceId, prefill = false) {
        setFancyLabel('city_select', 'Loading cities...');
        citySelect.innerHTML = `<option value="">Loading...</option>`;
        try {
          let response = await fetch(`/api/cities/${provinceId}`);
          if (!response.ok) throw new Error('Failed to fetch cities');
          let data = await response.json();

          citySelect.innerHTML = `<option value="">Select City</option>`;
          data.forEach(c => {
              let opt = document.createElement("option");
              opt.value = c.id;
              opt.textContent = c.name;
              citySelect.appendChild(opt);
          });

          // If prefill (page load) use cityID; otherwise, **if a city_id hidden exists already (user made a choice while we fetched), keep it**
          if (prefill && cityID.value) {
            citySelect.value = cityID.value;
            setSelectionFromFancy(citySelect, cityFancy, cityID.value, city.value);
          } else if (document.getElementById('city_id').value) {
            // there is already a selected city (user chose while fetch in progress) -> sync UI to it
            const existing = document.getElementById('city_id').value;
            const text = document.getElementById('city').value || (citySelect.options[citySelect.selectedIndex] ? citySelect.options[citySelect.selectedIndex].text : '');
            if (existing) setSelectionFromFancy(citySelect, cityFancy, existing, text);
          } else {
            setFancyLabel('city_select', 'Select City');
          }

          // clear barangays on new city list (but don't override if user already selected barangay while fetch happened)
          if (!document.getElementById('barangay_id').value) {
            barangaySelect.innerHTML = `<option value="">Select Barangay</option>`;
            setFancyLabel('barangay_select', 'Select Barangay');
          }
        } catch (err) {
          console.error(err);
          setFancyLabel('city_select', 'Error loading cities');
          citySelect.innerHTML = `<option value="">Select City</option>`;
        }
    }

    async function loadBarangays(cityId, prefill = false) {
        setFancyLabel('barangay_select', 'Loading barangays...');
        barangaySelect.innerHTML = `<option value="">Loading...</option>`;
        try {
          let response = await fetch(`/api/barangays/${cityId}`);
          if (!response.ok) throw new Error('Failed to fetch barangays');
          let data = await response.json();

          barangaySelect.innerHTML = `<option value="">Select Barangay</option>`;
          data.forEach(b => {
              let opt = document.createElement("option");
              opt.value = b.id;
              opt.textContent = b.name;
              barangaySelect.appendChild(opt);
          });

          // If prefill (page load) use barangayID; otherwise, if user already selected a barangay (hidden present), keep it.
          if (prefill && barangayID.value) {
            barangaySelect.value = barangayID.value;
            setSelectionFromFancy(barangaySelect, barangayFancy, barangayID.value, barangay.value);
          } else if (document.getElementById('barangay_id').value) {
            const existing = document.getElementById('barangay_id').value;
            const text = document.getElementById('barangay').value || (barangaySelect.options[barangaySelect.selectedIndex] ? barangaySelect.options[barangaySelect.selectedIndex].text : '');
            if (existing) setSelectionFromFancy(barangaySelect, barangayFancy, existing, text);
          } else {
            setFancyLabel('barangay_select', 'Select Barangay');
          }
        } catch (err) {
          console.error(err);
          setFancyLabel('barangay_select', 'Error loading barangays');
          barangaySelect.innerHTML = `<option value="">Select Barangay</option>`;
        }
    }

    /* Window handlers:
       - hide panels on resize
       - hide on page scroll unless the scroll happened inside a panel (we stop propagation on panel scroll)
    */
    window.addEventListener('resize', () => { [provinceFancy, cityFancy, barangayFancy].forEach(hidePanel); });
    window.addEventListener('scroll', (ev) => {
      const panels = [provinceFancy, cityFancy, barangayFancy];
      const isInside = panels.some(f => f._panel && (f._panel.contains(ev.target) || f._panel.contains(document.activeElement)));
      if (isInside) return;
      panels.forEach(hidePanel);
    }, { passive: true });

    /* Ensure hidden inputs & text names are set before submit */
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
      profileForm.addEventListener('submit', (e) => {
        if (!provinceID.value && provinceSelect.value) {
          provinceID.value = provinceSelect.value;
          const t = provinceSelect.options[provinceSelect.selectedIndex] ? provinceSelect.options[provinceSelect.selectedIndex].text : '';
          if (t) document.getElementById('province').value = t;
        }
        if (!cityID.value && citySelect.value) {
          cityID.value = citySelect.value;
          const t = citySelect.options[citySelect.selectedIndex] ? citySelect.options[citySelect.selectedIndex].text : '';
          if (t) document.getElementById('city').value = t;
        }
        if (!barangayID.value && barangaySelect.value) {
          barangayID.value = barangaySelect.value;
          const t = barangaySelect.options[barangaySelect.selectedIndex] ? barangaySelect.options[barangaySelect.selectedIndex].text : '';
          if (t) document.getElementById('barangay').value = t;
        }

        // fill text fields if missing
        const pfLabel = provinceFancy.querySelector('.fancy-label').textContent.trim();
        if (pfLabel && !document.getElementById('province').value) document.getElementById('province').value = pfLabel;
        const cfLabel = cityFancy.querySelector('.fancy-label').textContent.trim();
        if (cfLabel && !document.getElementById('city').value) document.getElementById('city').value = cfLabel;
        const bfLabel = barangayFancy.querySelector('.fancy-label').textContent.trim();
        if (bfLabel && !document.getElementById('barangay').value) document.getElementById('barangay').value = bfLabel;
      });
    }

});
</script>

<style>
.fancy-select{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:8px;
  padding:10px 12px;
  border-radius:10px;
  border:1px solid #e8edf2;
  background:#fff;
  cursor:pointer;
  min-height:46px;
  box-shadow: 0 6px 18px rgba(8,20,40,0.04);
  color:#0f172a;
}
.fancy-select:focus{ outline: 2px solid rgba(4,120,160,0.08); box-shadow: 0 8px 20px rgba(8,20,40,0.06); }
.fancy-select .fancy-label{ color:#334155; font-size:0.98rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.fancy-select .fancy-clear{ background:transparent; border:none; font-size:18px; line-height:1; color:#9aa6b2; cursor:pointer; padding:2px 6px; border-radius:6px; }
.fancy-select .fancy-clear:hover{ background:#f3f7f9; color:#7c8a96; }

.fancy-panel{
  position:absolute;
  z-index:1200;
  display:none;
  background:#fff;
  border-radius:10px;
  border:1px solid rgba(15,23,42,0.06);
  box-shadow: 0 12px 40px rgba(10,20,30,0.08);
  overflow:hidden;
}

.fancy-search{ padding:10px; border-bottom:1px solid #eef2f6; }
.fancy-search-input{ width:100%; padding:10px 12px; border-radius:8px; border:1px solid #e6e9ee; font-size:0.95rem; }

.fancy-list{ max-height:240px; overflow:auto; padding:6px; }
.fancy-item{ padding:8px 12px; border-radius:8px; cursor:pointer; margin:4px 2px; color:#213041; }
.fancy-item:hover, .fancy-item.focused{ background:#f6fbfe; }
.fancy-item.selected{ background:linear-gradient(90deg,#eef9ff,#fff); border:1px solid #e6f6ff; }
.fancy-item[aria-disabled="true"]{ color:#9aa6b2; cursor:not-allowed; opacity:0.7; }

@media (max-width:640px){
  .fancy-panel{ left:10px !important; right:10px !important; min-width:auto !important; }
}
</style>
@endpush
