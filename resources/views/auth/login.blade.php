<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Masuk - WISMAPKU</title>
  <style>
    body{font-family:Arial;background:#f1f5f9;display:grid;place-items:center;min-height:100vh;margin:0}
    .card{background:white;padding:30px;border-radius:16px;width:min(380px,90vw);box-shadow:0 8px 30px #0f172a12}
    input{box-sizing:border-box;width:100%;padding:12px;margin:7px 0 15px;border:1px solid #cbd5e1;border-radius:8px}
    .password-wrap{position:relative;display:flex;align-items:center}
    .password-wrap input{padding-right:44px;margin:7px 0 15px}
    .toggle-btn{position:absolute;right:10px;top:50%;transform:translateY(calc(-50% - 4px));width:auto;padding:4px;background:transparent;color:#64748b;border:0;cursor:pointer;display:flex;align-items:center;justify-content:center}
    .toggle-btn:hover{color:#0f766e}
    button[type="submit"],form.card > button{width:100%;padding:12px;background:#0f766e;color:white;border:0;border-radius:8px;font-weight:bold;cursor:pointer}
  </style>
</head>
<body>
  <form class="card" method="post" action="{{ route('login.store') }}">
    @csrf
    <h1>WISMAPKU</h1>
    <p>Masuk ke akun Anda</p>

    @if($errors->any())
      <p style="color:#b91c1c">{{ $errors->first() }}</p>
    @endif

    <label>Email</label>
    <input name="email" type="email" value="{{ old('email') }}" required>

    <label>Password</label>
    <div class="password-wrap">
      <input id="passwordInput" name="password" type="password" required>
      <button type="button" id="togglePassword" class="toggle-btn" aria-label="Tampilkan password" title="Tampilkan password">
        <!-- Ikon Mata Terbuka -->
        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
          <circle cx="12" cy="12" r="3"></circle>
        </svg>
        <!-- Ikon Mata Tertutup (Eye-off) -->
        <svg id="eyeClosed" style="display:none" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
          <line x1="1" y1="1" x2="23" y2="23"></line>
        </svg>
      </button>
    </div>

    <label>
      <input style="width:auto" type="checkbox" name="remember"> Ingat saya
    </label>

    <button type="submit">Masuk</button>

    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
  </form>

  <script>
    const passwordInput = document.getElementById('passwordInput');
    const togglePassword = document.getElementById('togglePassword');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    togglePassword.addEventListener('click', function () {
      const isHidden = passwordInput.type === 'password';
      passwordInput.type = isHidden ? 'text' : 'password';
      eyeOpen.style.display = isHidden ? 'none' : 'block';
      eyeClosed.style.display = isHidden ? 'block' : 'none';
      const label = isHidden ? 'Sembunyikan password' : 'Tampilkan password';
      togglePassword.setAttribute('aria-label', label);
      togglePassword.setAttribute('title', label);
    });
  </script>
</body>
</html>