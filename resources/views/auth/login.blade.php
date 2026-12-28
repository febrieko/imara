<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk — {{ $masjid->nama ?? 'Masjid Al Falah Gadang' }} | IMARA</title>
  <meta name="theme-color" content="#0f5132" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-title" content="IMARA" />
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
  <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&family=Fraunces:opsz,wght@9..144,600&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Manrope', 'Segoe UI', system-ui, sans-serif;
      min-height: 100vh;
      background:
        radial-gradient(900px 520px at 15% 10%, rgba(200, 162, 74, 0.14), transparent 60%),
        radial-gradient(800px 500px at 85% 90%, rgba(31, 122, 90, 0.25), transparent 60%),
        linear-gradient(155deg, #071b16 0%, #0d3328 52%, #09251e 100%);
      display: grid;
      place-items: center;
      padding: 24px;
      color: #1c2b26;
      position: relative;
      overflow: hidden;
    }
    .pattern {
      position: fixed;
      inset: 0;
      pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg width='56' height='56' viewBox='0 0 56 56' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23e8cf8a' stroke-opacity='0.07'%3E%3Cpath d='M28 4l6 18 18 6-18 6-6 18-6-18-18-6 18-6z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .login-shell {
      position: relative;
      z-index: 2;
      width: 100%;
      max-width: 420px;
      background: #fbf8f2;
      border-radius: 28px;
      padding: 40px 34px 34px;
      box-shadow: 0 30px 70px rgba(0, 0, 0, 0.42), 0 0 0 1px rgba(232, 207, 138, 0.25);
    }
    .mihrab-top {
      position: absolute;
      top: 0; left: 50%;
      transform: translateX(-50%);
      width: 120px; height: 5px;
      border-radius: 0 0 99px 99px;
      background: linear-gradient(90deg, #c8a24a, #e8cf8a, #c8a24a);
    }
    .brand-head {
      text-align: center;
      margin-bottom: 28px;
    }
    .logo-wrap {
      width: 78px;
      height: 86px;
      margin: 0 auto 16px;
      border-radius: 39px 39px 16px 16px;
      background: linear-gradient(160deg, #0f5132, #0b2a22);
      display: grid;
      place-items: center;
      box-shadow: 0 12px 28px rgba(11, 42, 34, 0.22), inset 0 -3px 0 rgba(200, 162, 74, 0.45);
      overflow: hidden;
      padding: 4px;
    }
    .logo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 35px 35px 12px 12px;
      background: #fff;
    }
    .logo-arab {
      font-family: 'Amiri', Georgia, serif;
      font-size: 38px;
      font-weight: 700;
      color: #e8cf8a;
      line-height: 1;
    }
    .mosque-name {
      font-family: 'Fraunces', Georgia, serif;
      font-size: 24px;
      font-weight: 600;
      color: #0b2a22;
      line-height: 1.25;
      letter-spacing: -0.01em;
    }
    .form-group { margin-bottom: 16px; }
    label {
      display: block;
      font-size: 12.5px;
      font-weight: 700;
      color: #42544d;
      margin-bottom: 6px;
    }
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px 14px;
      border: 1.5px solid #e4dccd;
      border-radius: 13px;
      background: #ffffff;
      font-family: inherit;
      font-size: 14px;
      color: #1c2b26;
      transition: border-color 0.15s, box-shadow 0.15s;
    }
    input[type="email"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: #1f7a5a;
      box-shadow: 0 0 0 4px rgba(31, 122, 90, 0.12);
    }
    .remember-row {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      font-weight: 600;
      color: #5a6b64;
      margin-bottom: 20px;
      cursor: pointer;
    }
    .remember-row input {
      width: 16px;
      height: 16px;
      accent-color: #0f5132;
    }
    .btn-submit {
      width: 100%;
      padding: 13px 16px;
      border: none;
      border-radius: 14px;
      background: linear-gradient(160deg, #0f5132, #0b3a2c);
      color: #ffffff;
      font-family: inherit;
      font-size: 14.5px;
      font-weight: 700;
      cursor: pointer;
      box-shadow: 0 10px 22px rgba(15, 81, 50, 0.28);
      transition: transform 0.12s, filter 0.15s;
    }
    .btn-submit:hover { filter: brightness(1.07); }
    .btn-submit:active { transform: scale(0.99); }
    .alert {
      padding: 10px 13px;
      border-radius: 11px;
      font-size: 12.5px;
      font-weight: 600;
      margin-bottom: 16px;
    }
    .alert-err { background: #fbe9e1; border: 1px solid #f2c4b0; color: #c0603a; }
    .alert-ok { background: #d9efe4; border: 1px solid #b6dfc9; color: #0f5132; }
    .login-footnote {
      margin-top: 20px;
      padding-top: 14px;
      border-top: 1px dashed #e4dccd;
      text-align: center;
      font-size: 11.5px;
      color: #6b7a73;
      letter-spacing: 0.02em;
    }
    .login-footnote strong {
      color: #0b2a22;
      font-weight: 800;
      letter-spacing: 0.08em;
    }
  </style>
</head>
<body>
  <div class="pattern"></div>

  <main class="login-shell">
    <div class="mihrab-top"></div>

    <div class="brand-head">
      <div class="logo-wrap">
        @if (!empty($masjid?->logo_path))
          <img src="{{ asset($masjid->logo_path) }}" alt="Logo {{ $masjid->nama }}" />
        @else
          <span class="logo-arab">ف</span>
        @endif
      </div>
      <h1 class="mosque-name">{{ $masjid->nama ?? 'Masjid Al Falah Gadang' }}</h1>
    </div>

    @if (session('success'))
      <div class="alert alert-ok">✓ {{ session('success') }}</div>
    @endif
    @if ($errors->any())
      <div class="alert alert-err">⚠ {{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus />
      </div>
      <div class="form-group">
        <label for="password">Kata Sandi</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required />
      </div>
      <label class="remember-row">
        <input type="checkbox" name="remember" checked />
        <span>Ingat saya</span>
      </label>
      <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <div class="login-footnote">
      <strong>IMARA</strong> · Kelola Masjid, Makmurkan Umat
    </div>
  </main>

  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('/sw.js').catch(() => {});
    }
  </script>
</body>
</html>
