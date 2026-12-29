<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Dashboard Takmir') — {{ $masjid->nama ?? 'IMARA' }} | IMARA</title>
  <meta name="theme-color" content="#0f5132" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  <meta name="apple-mobile-web-app-title" content="IMARA" />
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}" />
  <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/sakinah.css') }}?v=3" />
  <script>
    (function () {
      try {
        const saved = localStorage.getItem('sakinah_theme');
        if (saved === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
      } catch (e) {}
    })();
  </script>
  <style>
    /* Compatibility aliases for existing view classes */
    .btn-outline { background: var(--card); border-color: var(--line); color: var(--text); }
    .btn-outline:hover { border-color: var(--jade); }
    .badge-emerald { background: var(--mint); color: var(--emerald); }
    .badge-gold { background: var(--gold-soft); color: #8a6a14; }
    .badge-blue { background: var(--sky-soft); color: var(--sky); }
    .badge-purple { background: var(--plum-soft); color: var(--plum); }
    .badge-rose { background: var(--terra-soft); color: var(--terra); }
    .badge-slate { background: var(--line-2); color: var(--muted); }
    [data-theme="dark"] .badge-gold { color: var(--gold-2); }
    .form-group { margin-bottom: 14px; }
    .form-label { display: block; font-size: 12.5px; font-weight: 700; margin-bottom: 6px; }
    .form-input {
      width: 100%; padding: 11px 13px; border: 1.5px solid var(--line); border-radius: 12px;
      background: var(--surface); outline: 0; transition: border-color .15s, box-shadow .15s;
    }
    .form-input:focus { border-color: var(--jade); box-shadow: 0 0 0 4px rgba(31,122,90,.12); }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th {
      text-align: left; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
      color: var(--faint); padding: 10px 12px; border-bottom: 1px solid var(--line);
    }
    .data-table td { padding: 13px 12px; border-bottom: 1px solid var(--line-2); vertical-align: middle; }
    .amount-in { color: var(--jade); font-weight: 800; }
    .amount-out { color: var(--terra); font-weight: 800; }
    .alert {
      padding: 12px 16px; border-radius: 14px; font-size: 13px; font-weight: 700; margin-bottom: 18px;
      border: 1px solid transparent;
    }
    .alert-success { background: var(--mint-2); border-color: var(--mint); color: var(--emerald); }
    .alert-error { background: var(--terra-soft); border-color: #f2c4b0; color: var(--terra); }
    .modal-bg {
      position: fixed; inset: 0; background: rgba(7, 27, 22, .55); backdrop-filter: blur(4px);
      display: none; align-items: center; justify-content: center; padding: 16px; z-index: 65;
    }
    .modal-bg.open { display: flex; }
    .modal-box {
      background: var(--card); border: 1px solid var(--line); border-radius: var(--r-xl);
      max-width: 540px; width: 100%; padding: 24px; box-shadow: var(--sh-3);
      max-height: 92vh; overflow-y: auto;
    }
    .notif-wrap { position: relative; }
    .notif-count-badge {
      position: absolute; top: -5px; right: -5px;
      min-width: 18px; height: 18px; padding: 0 5px;
      border-radius: 99px; background: var(--terra); color: #fff;
      font-size: 10px; font-weight: 800; display: grid; place-items: center;
      border: 2px solid var(--bg);
    }
    .notif-pop {
      position: absolute; top: calc(100% + 10px); right: 0;
      width: min(370px, calc(100vw - 24px));
      background: var(--card); border: 1px solid var(--line);
      border-radius: var(--r-lg); box-shadow: var(--sh-3);
      z-index: 80; display: none; overflow: hidden;
    }
    @media (max-width: 640px) {
      .notif-pop {
        position: fixed;
        top: 68px;
        left: 12px;
        right: 12px;
        width: auto;
      }
    }
    .notif-pop.open { display: block; animation: rise .2s ease; }
    .notif-head {
      padding: 14px 16px; border-bottom: 1px solid var(--line);
      display: flex; align-items: center; justify-content: space-between; gap: 10px;
    }
    .notif-list { max-height: 360px; overflow-y: auto; }
    .notif-item {
      display: flex; gap: 11px; align-items: flex-start;
      padding: 12px 16px; border-bottom: 1px solid var(--line-2);
      transition: background .12s;
    }
    .notif-item:last-child { border-bottom: 0; }
    .notif-item:hover { background: var(--surface); }
    .notif-ico {
      width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
      display: grid; place-items: center; font-size: 16px;
    }
  </style>
  @stack('styles')
</head>
<body>
  <div class="app">
    <div class="sidebar-scrim" id="sidebarScrim"></div>
    <!-- SIDEBAR SAKINAH UI V2 -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-inner pattern">
        <div class="brand">
          @if (!empty($masjid?->logo_path))
            <div class="brand-mark" style="padding:3px;overflow:hidden;">
              <img src="{{ asset($masjid->logo_path) }}" alt="Logo {{ $masjid->nama }}" style="width:100%;height:100%;object-fit:cover;border-radius:19px 19px 7px 7px;background:#fff;" />
            </div>
          @else
            <div class="brand-mark">ف</div>
          @endif
          <div>
            <div class="brand-name">{{ $masjid->nama ?? 'Al-Falah Gadang' }}</div>
            <div class="brand-sub">IMARA · Kelola Masjid, Makmurkan Umat.</div>
          </div>
        </div>

        <div class="nav-label">Keuangan Syariah</div>
        <a href="{{ route('takmir.dashboard') }}" class="nav-item {{ request()->routeIs('takmir.dashboard') ? 'active' : '' }}">
          <span class="nav-ico">🕌</span> Dashboard Utama
        </a>
        <a href="{{ route('takmir.kategori.index') }}" class="nav-item {{ request()->routeIs('takmir.kategori.*') ? 'active' : '' }}">
          <span class="nav-ico">🗂️</span> Kategori Pengeluaran
        </a>
        <a href="{{ route('takmir.master.index') }}" class="nav-item {{ request()->routeIs('takmir.master.*') ? 'active' : '' }}">
          <span class="nav-ico">🏛️</span> Data Master Masjid
        </a>
        <a href="{{ route('takmir.program.index') }}" class="nav-item {{ request()->routeIs('takmir.program.*') ? 'active' : '' }}">
          <span class="nav-ico">🌟</span> Program Masjid
        </a>
        <a href="{{ route('takmir.laporan-jumat') }}" class="nav-item {{ request()->routeIs('takmir.laporan-jumat') ? 'active' : '' }}">
          <span class="nav-ico">📜</span> Laporan Jumat
          <span class="nav-count gold">Auto</span>
        </a>

        <div class="nav-label">Layanan &amp; Amanah</div>
        <a href="{{ route('takmir.mustahik.index') }}" class="nav-item {{ request()->routeIs('takmir.mustahik.*') ? 'active' : '' }}">
          <span class="nav-ico">🛡️</span> Penerima Manfaat
          <span class="nav-count">Privat</span>
        </a>
        <a href="{{ route('takmir.musafir.index') }}" class="nav-item {{ request()->routeIs('takmir.musafir.*') ? 'active' : '' }}">
          <span class="nav-ico">🧳</span> Musafir 24 Jam
          <span class="nav-count gold">{{ $musafirAktif ?? 0 }}</span>
        </a>
        <a href="{{ route('takmir.natura.index') }}" class="nav-item {{ request()->routeIs('takmir.natura.*') ? 'active' : '' }}">
          <span class="nav-ico">🍱</span> Donasi Natura
        </a>

        <div class="nav-label">Pengaturan &amp; Tampilan</div>
        <a href="{{ route('takmir.identitas.index') }}" class="nav-item {{ request()->routeIs('takmir.identitas.*') ? 'active' : '' }}">
          <span class="nav-ico">🏢</span> Identitas Masjid
        </a>
        <a href="{{ route('takmir.akun.index') }}" class="nav-item {{ request()->routeIs('takmir.akun.*') ? 'active' : '' }}">
          <span class="nav-ico">🔐</span> Akun &amp; Peran
        </a>
        <a href="{{ route('display.tv', ['slug' => $masjid->slug ?? 'al-falah-gadang']) }}" target="_blank" class="nav-item">
          <span class="nav-ico">📺</span> Display TV (16:9)
        </a>

        @if (auth()->check() && auth()->user()->role === 'superadmin')
          <div class="nav-label">Superadmin</div>
          <a href="{{ route('takmir.tenant.index') }}" class="nav-item {{ request()->routeIs('takmir.tenant.*') ? 'active' : '' }}">
            <span class="nav-ico">🌐</span> Kelola Tenant Masjid
          </a>
        @endif

        <div class="side-foot">
          <div class="me">
            <div class="avatar gold">{{ strtoupper(substr(auth()->user()->name ?? 'AS', 0, 2)) }}</div>
            <div style="min-width:0;">
              <div style="font-size:13px;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name ?? 'Pengurus' }}</div>
              <div style="font-size:11px;color:#a9cbbd;">{{ strtoupper(auth()->user()->role ?? 'TAKMIR') }}</div>
            </div>
          </div>
          @auth
            <form method="POST" action="{{ route('logout') }}" style="margin-top:8px;">
              @csrf
              <button type="submit" style="width:100%;padding:8px 10px;border-radius:10px;border:1px solid rgba(255,255,255,.15);background:rgba(255,255,255,.06);color:#e6efe9;font-size:12px;font-weight:700;cursor:pointer;">
                Keluar (Logout)
              </button>
            </form>
          @endauth
        </div>
      </div>
    </aside>

    <!-- MAIN STAGE -->
    <main class="main">
      <header class="topbar no-print">
        <button class="icon-btn menu-btn" id="btnMenu" type="button" aria-label="Buka Menu">☰</button>

        <div class="search">
          <span>🔍</span>
          <input type="text" placeholder="{{ $masjid->nama ?? 'Masjid Al Falah Gadang' }} · {{ $masjid->kota ?? 'Kota Malang' }}" readonly style="cursor:default;" />
        </div>

        <div class="top-right">
          <div class="prayer-chip">
            <div class="dot">🕌</div>
            <div class="txt">
              <div style="font-size:11px;color:var(--muted);font-weight:700;" id="topNextPrayerLabel">
                Menuju {{ $prayerSummary['next_name'] ?? 'Sholat' }} · {{ $prayerSummary['next_time'] ?? '' }}
              </div>
              <div style="font-size:12.5px;font-weight:800;" class="num" id="topClockNow">{{ now('Asia/Jakarta')->format('H:i') }} WIB</div>
            </div>
          </div>

          <button class="icon-btn" id="btnInstallPwa" type="button" title="Install Aplikasi IMARA di HP / Tablet" style="display:none;">📲</button>
          <button class="icon-btn" id="btnTheme" type="button" title="Ubah Mode Terang / Gelap">🌙</button>

          <!-- Ikon Notifikasi sesuai Role User -->
          <div class="notif-wrap" id="notifWrap">
            <button class="icon-btn" id="btnNotif" type="button" title="Notifikasi Peran {{ strtoupper(auth()->user()->role ?? '') }}">
              🔔
              @if (($notifUnreadCount ?? 0) > 0)
                <span class="notif-count-badge num">{{ $notifUnreadCount }}</span>
              @endif
            </button>

            <div class="notif-pop" id="notifPop" role="region" aria-label="Daftar Notifikasi">
              <div class="notif-head">
                <div>
                  <div style="font-weight:800;font-size:13.5px;">Notifikasi · {{ ucfirst(auth()->user()->role ?? 'Takmir') }}</div>
                  <div style="font-size:11px;color:var(--muted);">{{ count($roleNotifications ?? []) }} item aktif sesuai peran Anda</div>
                </div>
                @if (($notifUnreadCount ?? 0) > 0)
                  <form method="POST" action="{{ route('takmir.notifikasi.baca') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" style="font-size:11px;padding:4px 9px;">✓ Tandai Dibaca</button>
                  </form>
                @endif
              </div>

              <div class="notif-list">
                @forelse ($roleNotifications ?? [] as $n)
                  <a href="{{ $n['url'] }}" class="notif-item">
                    <div class="notif-ico {{ $n['tone'] }}">{{ $n['ico'] }}</div>
                    <div style="flex:1;min-width:0;">
                      <div style="display:flex;justify-content:space-between;align-items:center;gap:6px;">
                        <span style="font-weight:700;font-size:12.5px;">{{ $n['title'] }}</span>
                        <span class="badge {{ $n['tone'] }}" style="font-size:10px;padding:2px 6px;">{{ $n['tag'] }}</span>
                      </div>
                      <div style="font-size:11.5px;color:var(--muted);margin-top:2px;">{{ $n['desc'] }}</div>
                    </div>
                  </a>
                @empty
                  <div style="padding:24px 16px;text-align:center;font-size:12.5px;color:var(--muted);">
                    Alhamdulillah, tidak ada tugas tertunda untuk peran Anda saat ini.
                  </div>
                @endforelse
              </div>
            </div>
          </div>

          @if (request()->routeIs('takmir.dashboard'))
            <button type="button" class="btn btn-primary" onclick="openTxWizard()">+ Catat Transaksi</button>
          @else
            <a href="{{ route('takmir.dashboard') }}" class="btn btn-primary">+ Catat Transaksi</a>
          @endif
        </div>
      </header>

      @if (session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
      @endif
      @if (session('error'))
        <div class="alert alert-error">⚠ {{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-error">⚠ {{ $errors->first() }}</div>
      @endif

      @yield('content')
    </main>
  </div>

  <script>
    (function () {
      const btnMenu = document.getElementById('btnMenu');
      const sidebar = document.getElementById('sidebar');
      const sidebarScrim = document.getElementById('sidebarScrim');
      function toggleSidebar(forceClose = false) {
        if (!sidebar) return;
        const nextOpen = forceClose ? false : !sidebar.classList.contains('open');
        sidebar.classList.toggle('open', nextOpen);
        if (sidebarScrim) sidebarScrim.classList.toggle('open', nextOpen);
      }
      if (btnMenu && sidebar) {
        btnMenu.addEventListener('click', () => toggleSidebar(false));
      }
      if (sidebarScrim) {
        sidebarScrim.addEventListener('click', () => toggleSidebar(true));
      }

      const btnTheme = document.getElementById('btnTheme');
      function syncThemeBtn() {
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        if (btnTheme) btnTheme.textContent = isDark ? '☀️' : '🌙';
      }
      syncThemeBtn();
      if (btnTheme) {
        btnTheme.addEventListener('click', () => {
          const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
          const next = isDark ? 'light' : 'dark';
          document.documentElement.setAttribute('data-theme', next);
          try { localStorage.setItem('sakinah_theme', next); } catch (e) {}
          syncThemeBtn();
        });
      }

      function getWibParts() {
        const now = new Date();
        const fmt = new Intl.DateTimeFormat('en-GB', {
          timeZone: 'Asia/Jakarta',
          hour: '2-digit',
          minute: '2-digit',
          second: '2-digit',
          hour12: false
        });
        const parts = Object.fromEntries(fmt.formatToParts(now).map(p => [p.type, p.value]));
        return {
          h: parts.hour === '24' ? '00' : parts.hour,
          m: parts.minute,
          s: parts.second
        };
      }

      function tickTopClock() {
        const { h, m } = getWibParts();
        const el = document.getElementById('topClockNow');
        if (el) el.textContent = h + ':' + m + ' WIB';
        const dashClock = document.getElementById('dashClock');
        if (dashClock) dashClock.textContent = h + ':' + m;
      }
      tickTopClock();
      setInterval(tickTopClock, 5000);

      const btnNotif = document.getElementById('btnNotif');
      const notifPop = document.getElementById('notifPop');
      const notifWrap = document.getElementById('notifWrap');
      if (btnNotif && notifPop) {
        btnNotif.addEventListener('click', (e) => {
          e.stopPropagation();
          notifPop.classList.toggle('open');
        });
        document.addEventListener('click', (e) => {
          if (notifWrap && !notifWrap.contains(e.target)) {
            notifPop.classList.remove('open');
          }
        });
      }

      // PWA Registration & Install Prompt
      if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
      }
      let deferredPrompt = null;
      const btnInstallPwa = document.getElementById('btnInstallPwa');
      window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        if (btnInstallPwa) btnInstallPwa.style.display = 'grid';
      });
      if (btnInstallPwa) {
        btnInstallPwa.addEventListener('click', async () => {
          if (!deferredPrompt) return;
          deferredPrompt.prompt();
          await deferredPrompt.userChoice;
          deferredPrompt = null;
          btnInstallPwa.style.display = 'none';
        });
      }
    })();
  </script>
  @stack('scripts')
</body>
</html>
