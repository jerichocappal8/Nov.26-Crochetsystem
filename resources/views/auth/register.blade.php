{{-- resources/views/auth/register.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Create Account</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    :root{
      --bg: #f2e9d8;
      --card:#ffffff;
      --muted:#6b7280;
      --accent:#0ea5e9;
      --accent-600:#0284c7;
      --danger:#ef4444;
      --radius:10px;
      --gap:14px;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
      margin:0;
      background: var(--bg);
      color:#0f172a;
      -webkit-font-smoothing:antialiased;
      padding:20px;
    }
    .page-wrap{min-height:100vh;display:flex;align-items:center;justify-content:center}
    .register-card{
      width:100%;
      max-width:820px;
      background:var(--card);
      border-radius:var(--radius);
      box-shadow:0 10px 30px rgba(2,6,23,0.08);
      padding:28px;
      margin:auto;
    }
    .card-head{display:flex;flex-direction:column;gap:6px;margin-bottom:12px}
    .card-head h2{margin:0;font-size:1.4rem}
    .card-head .muted{color:var(--muted);font-size:0.95rem}
    .logo{display:block;max-width:86px;margin:0 auto 10px}
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:var(--gap)}
    .form-group{display:flex;flex-direction:column}
    .label{font-size:0.9rem;color:var(--muted);margin-bottom:6px}
    .input{padding:12px;border-radius:8px;border:1px solid #e6e9ee;background:#fff;font-size:1rem}
    .input:focus{outline:none;box-shadow:0 0 0 4px rgba(14,165,233,0.08);border-color:var(--accent-600)}
    .select{appearance:none;background-image:linear-gradient(45deg,transparent 50%,var(--muted) 50%),linear-gradient(135deg,var(--muted) 50%,transparent 50%);background-position:calc(100% - 18px) calc(1em + 2px), calc(100% - 13px) calc(1em + 2px);background-size:6px 6px,6px 6px;background-repeat:no-repeat;padding-right:40px}
    .input-with-action{display:flex;gap:8px;align-items:center}
    .icon-btn{border:1px solid #e6e9ee;background:#fff;padding:8px 10px;border-radius:8px;cursor:pointer}
    .icon-btn:active{transform:translateY(1px)}
    .small{font-size:0.85rem;color:var(--muted)}
    .muted{color:var(--muted)}
    .error{color:var(--danger);font-size:0.9rem;margin-top:6px}
    .divider{border:0;height:1px;background:#f1f5f9;margin:18px 0}
    .form-actions{display:flex;gap:10px;align-items:center;justify-content:space-between;margin-top:8px}
    .btn{padding:12px 16px;border-radius:10px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;border:1px solid transparent;font-weight:600}
    .btn.primary{background:var(--accent);color:#fff;border-color:var(--accent)}
    .btn.ghost{background:transparent;color:var(--muted);border-color:#e6e9ee}
    @media (max-width:920px){ .grid{grid-template-columns:repeat(2,1fr)} }
    @media (max-width:640px){
      .grid{grid-template-columns:1fr}
      .form-actions{flex-direction:column-reverse;align-items:stretch}
      .logo{max-width:72px}
    }
    .sr-only{position:absolute!important;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);white-space:nowrap}
    /* small helper to show input-group labels inline on small screens */
    .name-row .form-group label, .address-row .form-group label { font-weight:600; }
  </style>
</head>
<body>
  <main class="page-wrap">
    <section class="register-card" aria-labelledby="register-title">
      <img src="{{ asset('images/crochetbyrealogo.png') }}" alt="Logo" class="logo" aria-hidden="true">
      <div class="card-head">
        <h2 id="register-title">Create Account</h2>
        <p class="muted">A few quick details to get started</p>
      </div>

      <form id="registerForm" method="POST" action="{{ url('/register') }}" novalidate>
        @csrf

        <div class="grid name-row" style="margin-bottom:12px;">
          <div class="form-group">
            <label class="label">First name</label>
            <input
              type="text"
              name="first_name"
              class="input"
              placeholder="First name"
              value="{{ old('first_name') }}"
              required
              pattern="[A-Za-z\s]+"
              oninput="this.value = this.value.replace(/[^A-Za-z\s]/g,'');"
            >
            @error('first_name') <div class="error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="label">Middle name <span class="muted">(optional)</span></label>
            <input
              type="text"
              name="middle_name"
              class="input"
              placeholder="Middle name"
              value="{{ old('middle_name') }}"
              pattern="[A-Za-z\s]+"
              oninput="this.value = this.value.replace(/[^A-Za-z\s]/g,'');"
            >
            @error('middle_name') <div class="error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="label">Last name</label>
            <input
              type="text"
              name="last_name"
              class="input"
              placeholder="Last name"
              value="{{ old('last_name') }}"
              required
              pattern="[A-Za-z\s]+"
              oninput="this.value = this.value.replace(/[^A-Za-z\s]/g,'');"
            >
            @error('last_name') <div class="error">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="form-group" style="margin-bottom:12px;">
          <label class="label">Email address</label>
          <input type="email" name="email" class="input" placeholder="you@email.com" value="{{ old('email') }}" required>
          @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="grid pw-row" style="margin-bottom:12px;">
          <div class="form-group">
            <label class="label">Password</label>
            <div class="input-with-action">
              <input type="password" name="password" class="input" id="password" placeholder="Password" required aria-describedby="pw-help">
              <button type="button" class="icon-btn" id="togglePassword" aria-label="Toggle password visibility">Show</button>
            </div>
            <div id="pw-help" class="muted small">Minimum 8 characters</div>
            @error('password') <div class="error">{{ $message }}</div> @enderror
          </div>

          <div class="form-group">
            <label class="label">Confirm password</label>
            <input type="password" name="password_confirmation" class="input" placeholder="Confirm Password" required>
          </div>
        </div>

        <hr class="divider">

        <div class="form-group" style="margin-bottom:10px;">
          <label class="label">Province</label>
          <select id="province_select" class="input select" aria-label="Select Province">
            <option value="">Select Province</option>
            @foreach(\App\Models\Province::orderBy('name')->get() as $province)
              <option value="{{ $province->id }}" {{ old('province_id') == $province->id ? 'selected' : '' }}>
                {{ $province->name }}
              </option>
            @endforeach
          </select>
          @error('province_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group" style="margin-bottom:10px%;">
          <label class="label">City / Municipality</label>
          <select id="city_select" class="input select" aria-label="Select City or Municipality">
            <option value="">Select City / Municipality</option>
          </select>
          @error('city_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group" style="margin-bottom:10px;">
          <label class="label">Barangay</label>
          <select id="barangay_select" class="input select" aria-label="Select Barangay">
            <option value="">Select Barangay</option>
          </select>
          @error('barangay_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <!-- Hidden inputs submitted to server -->
        <input type="hidden" id="province_hidden" name="province_id" value="{{ old('province_id','') }}">
        <input type="hidden" id="city_hidden" name="city_id" value="{{ old('city_id','') }}">
        <input type="hidden" id="barangay_hidden" name="barangay_id" value="{{ old('barangay_id','') }}">

        <div class="grid address-row" style="margin-top:12px;">
          <div class="form-group">
            <label class="label">House number</label>
            <input
              type="text"
              name="house_number"
              class="input"
              placeholder="House number"
              value="{{ old('house_number') }}"
              inputmode="numeric"
              pattern="[0-9]*"
              oninput="this.value = this.value.replace(/[^0-9]/g,'');"
            >
            @error('house_number') <div class="error">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label class="label">Street</label>
            <input type="text" name="street" class="input" placeholder="Street" value="{{ old('street') }}">
            @error('street') <div class="error">{{ $message }}</div> @enderror
          </div>
          <div class="form-group">
            <label class="label">Postal code</label>
            <input type="text" name="postal_code" class="input" placeholder="Postal code" value="{{ old('postal_code') }}">
            @error('postal_code') <div class="error">{{ $message }}</div> @enderror
          </div>
        </div>

        <div class="form-actions" style="margin-top:18px;">
          <button type="submit" class="btn primary" id="submitBtn">Create account</button>
          <a class="btn ghost" href="{{ url('/login') }}">Already have an account?</a>
        </div>
      </form>
    </section>
  </main>

  <script>
    (function () {
      // Elements
      const provinceSelect = document.getElementById('province_select');
      const citySelect = document.getElementById('city_select');
      const barangaySelect = document.getElementById('barangay_select');
      const provinceHidden = document.getElementById('province_hidden');
      const cityHidden = document.getElementById('city_hidden');
      const barangayHidden = document.getElementById('barangay_hidden');

      // old values injected from blade
      const oldProvince = @json(old('province_id',''));
      const oldCity     = @json(old('city_id',''));
      const oldBarangay = @json(old('barangay_id',''));

      function setOptions(select, items, placeholder) {
        select.innerHTML = '';
        const empty = document.createElement('option');
        empty.value = '';
        empty.textContent = placeholder;
        select.appendChild(empty);
        items.forEach(i => {
          const o = document.createElement('option');
          o.value = i.id;
          o.textContent = i.name;
          select.appendChild(o);
        });
        select.disabled = false;
      }

      function setLoading(select, text) {
        select.innerHTML = '';
        const o = document.createElement('option');
        o.value = '';
        o.textContent = text;
        select.appendChild(o);
        select.disabled = true;
      }

      async function fetchCities(provinceId, setSelected = null) {
        setLoading(citySelect, 'Loading cities...');
        setOptions(barangaySelect, [], 'Select Barangay');
        if (!provinceId) {
          setOptions(citySelect, [], 'Select City / Municipality');
          provinceHidden.value = '';
          cityHidden.value = '';
          barangayHidden.value = '';
          return;
        }
        try {
          const res = await fetch(`/api/cities/${provinceId}`);
          if (!res.ok) throw new Error('Network error loading cities');
          const data = await res.json();
          setOptions(citySelect, data, 'Select City / Municipality');
          if (setSelected) citySelect.value = setSelected;
          provinceHidden.value = provinceId;
          cityHidden.value = citySelect.value || setSelected || '';
        } catch (err) {
          console.error(err);
          setOptions(citySelect, [], 'Error loading cities');
        }
      }

      async function fetchBarangays(cityId, setSelected = null) {
        setLoading(barangaySelect, 'Loading barangays...');
        if (!cityId) {
          setOptions(barangaySelect, [], 'Select Barangay');
          cityHidden.value = '';
          barangayHidden.value = '';
          return;
        }
        try {
          const res = await fetch(`/api/barangays/${cityId}`);
          if (!res.ok) throw new Error('Network error loading barangays');
          const data = await res.json();
          setOptions(barangaySelect, data, 'Select Barangay');
          if (setSelected) barangaySelect.value = setSelected;
          cityHidden.value = cityId;
          barangayHidden.value = barangaySelect.value || setSelected || '';
        } catch (err) {
          console.error(err);
          setOptions(barangaySelect, [], 'Error loading barangays');
        }
      }

      // events
      provinceSelect && provinceSelect.addEventListener('change', function () {
        const pid = this.value;
        provinceHidden.value = pid;
        cityHidden.value = '';
        barangayHidden.value = '';
        fetchCities(pid);
      });

      citySelect && citySelect.addEventListener('change', function () {
        const cid = this.value;
        cityHidden.value = cid;
        barangayHidden.value = '';
        fetchBarangays(cid);
      });

      barangaySelect && barangaySelect.addEventListener('change', function () {
        barangayHidden.value = this.value;
      });

      // pre-load old values if present (useful after server validation failure)
      if (oldProvince) {
        provinceSelect.value = oldProvince; // Blade already rendered province options
        fetchCities(oldProvince, oldCity).then(() => {
          if (oldCity) fetchBarangays(oldCity, oldBarangay);
        });
        provinceHidden.value = oldProvince;
        cityHidden.value = oldCity || '';
        barangayHidden.value = oldBarangay || '';
      }

      // show/hide password
      const toggle = document.getElementById('togglePassword');

      if (toggle) {
        toggle.addEventListener('click', function () {
    const pwd = document.getElementById('password');
    const confirmPwd = document.getElementById('confirm_password');

    const isHidden = pwd.type === 'password';

    pwd.type = isHidden ? 'text' : 'password';
    confirmPwd.type = isHidden ? 'text' : 'password';

    this.textContent = isHidden ? 'Hide' : 'Show';
    this.setAttribute('aria-pressed', String(isHidden));
  });
}

      // simple client-side validation & double-submit prevention
      const form = document.getElementById('registerForm');
      const submitBtn = document.getElementById('submitBtn');
      if (form) {
        form.addEventListener('submit', function (e) {
          const pw = form.querySelector('[name="password"]');
          if (pw && pw.value.length > 0 && pw.value.length < 8) {
            e.preventDefault();
            pw.focus();
            const err = document.createElement('div'); err.className = 'error'; err.textContent = 'Password must be at least 8 characters';
            if (!pw.parentNode.querySelector('.error')) pw.parentNode.appendChild(err);
            return false;
          }
          // sync hidden fields (in case user didn't interact)
          provinceHidden.value = provinceSelect.value || provinceHidden.value;
          cityHidden.value = citySelect.value || cityHidden.value;
          barangayHidden.value = barangaySelect.value || barangayHidden.value;
          // disable submit to prevent double posts
          if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Creating...'; }
        });
      }
    })();
  </script>
</body>
</html>
