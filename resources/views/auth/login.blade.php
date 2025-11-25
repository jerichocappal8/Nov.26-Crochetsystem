{{-- resources/views/auth/login.blade.php --}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Member Login</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    :root{
      --bg: #f2e9d8;
      --card: #ffffff;
      --muted: #68707a;
      --accent: #06a6e0;
      --accent-600: #0583b1;
      --danger: #ef4444;
      --radius: 14px;
      --shadow: 0 12px 40px rgba(10,20,30,0.08);
      --container-width: 420px;
    }

    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      background: var(--bg);
      color: #0f172a;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:28px;
      min-height:100vh;
    }

    /* Container */
    .login-card{
      width:100%;
      max-width:var(--container-width);
      background: var(--card);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding:34px 30px;
      position:relative;
      border: 1px solid rgba(15,23,42,0.03);
    }

    /* Minimal header */
    .brand { text-align:center; margin-bottom:12px; }
    .brand .logo { width:72px; height:auto; display:block; margin:0 auto 8px; }
    .brand h1 { margin:0; font-size:1.25rem; font-weight:700; color:#071124; letter-spacing:0.2px; }

    /* Form */
    form { margin-top:6px; }
    .field { display:flex; flex-direction:column; gap:8px; margin-bottom:14px; }
    label { font-size:0.85rem; color:var(--muted); font-weight:600; }
    .input {
      padding:12px 14px;
      border-radius:10px;
      border:1px solid #e8edf2;
      background:#fff;
      font-size:0.98rem;
      transition: box-shadow .12s ease, border-color .12s ease, transform .06s ease;
      width:100%;
      color: #071124;
    }
    .input::placeholder { color: #aab4bd; }
    .input:focus{
      outline:none;
      border-color: var(--accent-600);
      box-shadow: 0 6px 18px rgba(4,120,160,0.06);
      transform: translateY(-1px);
    }

    /* password row */
    .row { display:flex; gap:10px; align-items:center; }
    .row .input { flex:1; }
    .action-btn{
      border:1px solid #e8edf2;
      background:#fff;
      padding:8px 12px;
      border-radius:10px;
      cursor:pointer;
      font-size:0.9rem;
      color:#213041;
      min-width:68px;
      box-shadow:none;
    }
    .action-btn:hover { background:#fbfdff; }

    /* errors */
    .error { color:var(--danger); font-size:0.9rem; margin-top:6px; }

    /* actions row */
    .controls { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-top:12px; }
    .left { display:flex; align-items:center; gap:12px; }
    .remember { display:flex; align-items:center; gap:8px; color:var(--muted); font-size:0.92rem; }
    .remember input { width:16px; height:16px; }

    .submit {
      background: linear-gradient(180deg,var(--accent),var(--accent-600));
      color:#fff;
      padding:12px 18px;
      border-radius:10px;
      border:none;
      font-weight:700;
      cursor:pointer;
      min-width:130px;
      box-shadow: 0 8px 20px rgba(6,166,224,0.12);
    }
    .submit[disabled]{ opacity:0.75; cursor:default; transform:none; box-shadow:none; }

    .links { display:flex; flex-direction:column; align-items:flex-end; gap:6px; }
    .links a { color:var(--muted); text-decoration:none; font-size:0.92rem; }
    .links a:hover { text-decoration:underline; color:#0f172a; }

    /* small screens */
    @media (max-width:480px){
      .login-card { padding:22px; }
      .controls { flex-direction:column; align-items:stretch; gap:10px; }
      .links { align-items:flex-start; }
      .action-btn { width:100%; }
      .row { flex-direction:column; align-items:stretch; }
    }
  </style>
</head>
<body>
  <main class="login-card" role="main" aria-labelledby="loginTitle">
    <div class="brand" aria-hidden="false">
      <img src="{{ asset('images/crochetbyrealogo.png') }}" class="logo" alt="Logo">
      <h1 id="loginTitle">Member Login</h1>
    </div>

    <form method="POST" action="{{ route('login') }}" id="loginForm" novalidate>
      @csrf

      {{-- Email --}}
      <div class="field">
        <label for="email">Email</label>
        <input id="email" class="input" type="email" name="email" value="{{ old('email') }}" placeholder="you@email.com"
               required autocomplete="email" inputmode="email" autofocus>
        @error('email') <div class="error" role="alert">{{ $message }}</div> @enderror
      </div>

      {{-- Password --}}
      <div class="field">
        <label for="password">Password</label>
        <div class="row" style="align-items:center;">
          <input id="password" class="input" type="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
          <button type="button" class="action-btn" id="togglePassword" aria-pressed="false" aria-label="Show password">Show</button>
        </div>

        {{-- server-side error will show under the field --}}
        @error('password') <div class="error" role="alert">{{ $message }}</div> @enderror
      </div>

      {{-- Remember --}}
      <div class="controls" style="margin-top:8px;">
        <div class="left">
          <label class="remember">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <span>Remember me</span>
          </label>
        </div>

        <div class="links">
          
          <a href="{{ route('register') }}">Don’t have an account?</a>
        </div>
      </div>

      {{-- Server error --}}
      @if(session('error'))
        <div class="error" role="alert" style="margin-top:12px;">{{ session('error') }}</div>
      @endif

      {{-- Submit --}}
      <div style="margin-top:18px;">
        <button type="submit" id="submitBtn" class="submit">Login</button>
      </div>
    </form>
  </main>

  <script>
    (function () {
      const pwEl = document.getElementById('password');
      const toggleBtn = document.getElementById('togglePassword');
      const submitBtn = document.getElementById('submitBtn');
      const form = document.getElementById('loginForm');

      // toggle show/hide password
      toggleBtn.addEventListener('click', function () {
        const isHidden = pwEl.type === 'password';
        pwEl.type = isHidden ? 'text' : 'password';
        this.textContent = isHidden ? 'Hide' : 'Show';
        this.setAttribute('aria-pressed', String(isHidden));
        pwEl.focus({ preventScroll: true });
      });

      // basic client validation + prevent double submit
      form.addEventListener('submit', function (e) {
        if (pwEl.value.length > 0 && pwEl.value.length < 8) {
          e.preventDefault();
          pwEl.focus();

          // put the client error UNDER the whole field, not beside the input
          const field = pwEl.closest('.field') || pwEl.parentNode;
          if (!field.querySelector('.client-error')) {
            const err = document.createElement('div');
            err.className = 'error client-error';
            err.textContent = 'Password must be at least 8 characters.';
            field.appendChild(err);
          }
          return false;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Signing in...';
      });

      // re-enable submit and remove client error if user edits password
      pwEl.addEventListener('input', function () {
        const client = form.querySelector('.client-error');
        if (client) client.remove();
        if (submitBtn.disabled) {
          submitBtn.disabled = false;
          submitBtn.textContent = 'Login';
        }
      });
    })();
  </script>
</body>
</html>
