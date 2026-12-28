<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Display Digital TV — {{ $masjid->nama }} | IMARA</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root { --gold: #e2c15a; --gold-dark: #c9a227; --emerald-dark: #03221a; }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    html, body {
      height: 100%; width: 100%; overflow: hidden;
      font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif;
      background: linear-gradient(145deg, #04241c 0%, #07382b 55%, #031c15 100%);
      color: #fff;
    }
    .tv-root {
      height: 100vh; width: 100vw;
      display: grid; grid-template-rows: auto 1fr auto auto;
      position: relative;
    }
    .tv-header {
      display: flex; justify-content: space-between; align-items: center;
      padding: 16px 32px; background: rgba(0, 0, 0, 0.3);
      border-bottom: 1px solid rgba(201, 162, 39, 0.25);
    }
    .tv-brand { display: flex; align-items: center; gap: 14px; }
    .tv-crest {
      width: 48px; height: 48px; border-radius: 12px;
      background: linear-gradient(135deg, var(--gold), #b48a1e);
      color: #03221a; display: grid; place-items: center;
      font-family: 'Amiri', Georgia, serif; font-size: 26px; font-weight: 700;
    }
    .tv-body {
      display: grid; grid-template-columns: 1.85fr 1fr; gap: 22px;
      padding: 22px 32px; min-height: 0;
    }
    .tv-stage {
      background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 18px; padding: 26px; display: flex; flex-direction: column; justify-content: space-between;
    }
    .tv-slide { display: none; height: 100%; flex-direction: column; justify-content: space-between; }
    .tv-slide.active { display: flex; }
    .slide-tag {
      display: inline-block; background: rgba(201, 162, 39, 0.2); color: var(--gold);
      padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; text-transform: uppercase;
    }
    .fund-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-top: 16px; }
    .fund-box {
      background: rgba(0, 0, 0, 0.28); border: 1px solid rgba(255, 255, 255, 0.1);
      border-left: 4px solid var(--gold); border-radius: 12px; padding: 14px 16px;
    }
    .fund-box.zakat { border-left-color: #34d399; }
    .fund-box.wakaf { border-left-color: #60a5fa; }
    .fund-box.sosial { border-left-color: #f472b6; }
    .clock-panel {
      background: rgba(0, 0, 0, 0.34); border: 1px solid rgba(201, 162, 39, 0.25);
      border-radius: 18px; padding: 24px; display: flex; flex-direction: column;
      justify-content: space-between; text-align: center;
    }
    .clock-big { font-size: 64px; font-weight: 800; font-variant-numeric: tabular-nums; line-height: 1; }
    .countdown-box {
      background: rgba(5, 150, 105, 0.22); border: 1px solid rgba(52, 211, 153, 0.35);
      border-radius: 14px; padding: 14px;
    }
    .prayers { display: grid; grid-template-columns: repeat(6, 1fr); gap: 12px; padding: 0 32px 16px; }
    .prayer-card {
      background: rgba(255, 255, 255, 0.07); border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 12px; padding: 12px; text-align: center;
    }
    .prayer-card.next {
      background: linear-gradient(135deg, var(--gold-dark), #b48a1e); color: #03221a;
      box-shadow: 0 4px 18px rgba(201, 162, 39, 0.35);
    }
    .ticker {
      background: #021712; border-top: 1px solid rgba(201, 162, 39, 0.3);
      padding: 11px 32px; font-size: 14px; display: flex; align-items: center; gap: 14px; overflow: hidden; white-space: nowrap;
    }
    .ticker-badge { background: var(--gold-dark); color: #03221a; font-weight: 800; font-size: 11px; padding: 3px 9px; border-radius: 5px; }
    .ticker-track { display: inline-block; animation: marquee 30s linear infinite; }
    @keyframes marquee { 0% { transform: translateX(35%); } 100% { transform: translateX(-100%); } }
    .overlay {
      position: fixed; inset: 0; z-index: 50; display: none; flex-direction: column;
      align-items: center; justify-content: center; text-align: center; padding: 40px;
    }
    .overlay.active { display: flex; }
    .overlay.live { background: #041914; }
    .overlay.khusyuk { background: #030706; color: #9ca3af; }
    .sync-dot { width: 8px; height: 8px; border-radius: 50%; background: #34d399; display: inline-block; }
    .sync-dot.offline { background: #f59e0b; }
  </style>
</head>
<body>
  <div class="tv-root">
    <header class="tv-header">
      <div class="tv-brand">
        @if ($masjid->logo_path)
          <img src="{{ asset($masjid->logo_path) }}" alt="Logo {{ $masjid->nama }}" style="width:48px;height:48px;border-radius:12px;object-fit:cover;background:#fff;padding:2px;" />
        @else
          <div class="tv-crest">ف</div>
        @endif
        <div>
          <div style="font-size:22px;font-weight:800;">{{ strtoupper($masjid->nama) }}</div>
          <div style="font-size:12.5px;color:#a7f3d0;">{{ $masjid->alamat }}</div>
        </div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:15px;font-weight:700;color:var(--gold);" id="tvDateLong">{{ now()->translatedFormat('l, d F Y') }}</div>
        <div style="font-size:12px;color:#cbd5e1;margin-top:2px;">
          <span class="sync-dot" id="syncDot"></span>
          <span id="syncStatus">Smart Polling Aktif · Offline-First</span>
        </div>
      </div>
    </header>

    <main class="tv-body">
      <section class="tv-stage">
        <!-- Slide 1: 4 Segregated Pos Dana (Synced Live from DB) -->
        <div class="tv-slide active" data-slide="0">
          <div>
            <span class="slide-tag">Transparansi Keuangan Syariah · 4 Pos Terpisah</span>
            <h2 style="font-size:26px;font-weight:800;margin-top:10px;">Ringkasan Saldo Kas {{ $masjid->nama }}</h2>
            <div class="fund-grid" id="tvFundGrid">
              @foreach ($posDanas as $pos)
                <div class="fund-box {{ $pos->kategori_syariah }}">
                  <div style="font-size:11.5px;color:#cbd5e1;text-transform:uppercase;">{{ $pos->nama_pos }}</div>
                  <div style="font-size:23px;font-weight:800;margin-top:3px;">Rp {{ number_format((float) $pos->saldo_saat_ini, 0, ',', '.') }}</div>
                  <div style="font-size:11.5px;color:#94a3b8;margin-top:2px;">{{ $pos->deskripsi_aturan }}</div>
                </div>
              @endforeach
            </div>
          </div>
          <div style="font-size:12px;color:#a7f3d0;">Diperbarui otomatis dari Dashboard Takmir · Privasi mustahik &amp; musafir dijaga (Hifdzul 'Irdh)</div>
        </div>

        <!-- Slide 2: Program Ramah Musafir 24 Jam -->
        <div class="tv-slide" data-slide="1">
          <div>
            <span class="slide-tag">Program Unggulan · Buka 24 Jam</span>
            <h2 style="font-size:28px;font-weight:800;margin-top:12px;">Masjid Al-Falah Ramah Musafir</h2>
            <p style="font-size:16px;color:#d1fae5;margin-top:10px;line-height:1.6;">
              Terbuka 24 jam bagi musafir yang sedang dalam perjalanan. Silakan singgah untuk beribadah, beristirahat, dan menginap dengan tertib dan nyaman.
            </p>
            <div style="margin-top:18px;display:inline-flex;gap:14px;background:rgba(0,0,0,0.28);padding:14px 20px;border-radius:12px;border:1px solid rgba(226,193,90,0.3);">
              <div>
                <div style="font-size:11.5px;color:var(--gold);text-transform:uppercase;font-weight:700;">Layanan Bulan Ini (Agregat)</div>
                <div style="font-size:24px;font-weight:800;" id="tvMusafirCount">{{ $musafirBulanIni }} Musafir Terlayani</div>
              </div>
            </div>
          </div>
          <div style="font-size:12px;color:#a7f3d0;">Semoga perjalanan Anda lancar dan penuh berkah</div>
        </div>
      </section>

      <!-- Clock & Next Prayer -->
      <aside class="clock-panel">
        <div style="font-size:12.5px;font-weight:700;color:var(--gold);letter-spacing:.08em;text-transform:uppercase;">Waktu Lokal (WIB)</div>
        <div>
          <div class="clock-big" id="clockTime">--:--</div>
          <div style="font-size:12px;color:#94a3b8;margin-top:6px;">{{ $masjid->kota }} · Standar Kemenag RI</div>
        </div>
        <div class="countdown-box">
          <div style="font-size:12px;color:#a7f3d0;text-transform:uppercase;" id="nextPrayerLabel">Menuju Waktu Sholat</div>
          <div style="font-size:28px;font-weight:800;font-variant-numeric:tabular-nums;margin-top:3px;" id="nextPrayerTimer">--:--:--</div>
        </div>
        <div style="font-size:12.5px;color:#cbd5e1;font-style:italic;border-top:1px solid rgba(255,255,255,0.1);padding-top:12px;">
          "Luruskan dan rapatkan shaf, karena lurusnya shaf termasuk kesempurnaan sholat."
        </div>
      </aside>
    </main>

    <section class="prayers" id="prayerStrip">
      <div class="prayer-card" data-time="03:54"><div style="font-size:11.5px;font-weight:700;text-transform:uppercase;">Subuh</div><div style="font-size:23px;font-weight:800;">03:54</div></div>
      <div class="prayer-card" data-time="05:14"><div style="font-size:11.5px;font-weight:700;text-transform:uppercase;">Syuruq</div><div style="font-size:23px;font-weight:800;">05:14</div></div>
      <div class="prayer-card" data-time="11:36"><div style="font-size:11.5px;font-weight:700;text-transform:uppercase;">Dzuhur</div><div style="font-size:23px;font-weight:800;">11:36</div></div>
      <div class="prayer-card" data-time="15:25"><div style="font-size:11.5px;font-weight:700;text-transform:uppercase;">Ashar</div><div style="font-size:23px;font-weight:800;">15:25</div></div>
      <div class="prayer-card" data-time="17:51"><div style="font-size:11.5px;font-weight:700;text-transform:uppercase;">Maghrib</div><div style="font-size:23px;font-weight:800;">17:51</div></div>
      <div class="prayer-card" data-time="19:06"><div style="font-size:11.5px;font-weight:700;text-transform:uppercase;">Isya</div><div style="font-size:23px;font-weight:800;">19:06</div></div>
    </section>

    <footer class="ticker">
      <span class="ticker-badge">INFO MASJID</span>
      <div style="overflow:hidden;flex:1;">
        <div class="ticker-track" id="tvRunningText">
          {{ $config?->running_text ?? 'Mohon menonaktifkan nada dering HP selama berada di dalam masjid • Masjid Al Falah Gadang terbuka 24 jam bagi musafir.' }}
        </div>
      </div>
    </footer>

    <!-- Live Kajian Overlay (Auto-toggled from Takmir Dashboard!) -->
    <div class="overlay live {{ $config?->live_mode_aktif ? 'active' : '' }}" id="liveOverlay">
      <div style="background:#e11d48;color:#fff;padding:6px 16px;border-radius:999px;font-size:13px;font-weight:800;margin-bottom:16px;">
        🔴 LIVE SEKARANG · TERSINKRONISASI DARI TAKMIR
      </div>
      <h2 style="font-size:34px;font-weight:800;">Siaran Langsung Kajian {{ $masjid->nama }}</h2>
      <p style="font-size:16px;color:#a7f3d0;margin-top:8px;">Feed kajian aktif di layar serambi, lantai 2, dan website masjid.</p>
    </div>
  </div>

  <script>
    const STATE_URL = @json(route('api.display.state', ['slug' => $masjid->slug]));
    const CACHE_KEY = 'display_tv_cache_{{ $masjid->slug }}';
    let currentVersion = @json($config?->version_hash ?? '');

    // Register Service Worker for Offline-First
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('/sw-display.js').catch(() => {});
    }

    function pad(n) { return String(n).padStart(2, '0'); }
    function formatRp(n) { return 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID'); }

    // Live Clock & Next Prayer Countdown
    const prayerSchedule = [
      { name: 'Subuh', hh: 3, mm: 54 },
      { name: 'Syuruq', hh: 5, mm: 14 },
      { name: 'Dzuhur', hh: 11, mm: 36 },
      { name: 'Ashar', hh: 15, mm: 25 },
      { name: 'Maghrib', hh: 17, mm: 51 },
      { name: 'Isya', hh: 19, mm: 6 }
    ];

    function updateClock() {
      const now = new Date();
      document.getElementById('clockTime').textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;

      let next = prayerSchedule.find(p => p.hh * 60 + p.mm > now.getHours() * 60 + now.getMinutes());
      let target = new Date(now);
      if (!next) {
        next = prayerSchedule[0];
        target.setDate(target.getDate() + 1);
      }
      target.setHours(next.hh, next.mm, 0, 0);
      const diff = Math.max(0, Math.floor((target - now) / 1000));
      const h = Math.floor(diff / 3600);
      const m = Math.floor((diff % 3600) / 60);
      const s = diff % 60;

      document.getElementById('nextPrayerLabel').textContent = 'Menuju ' + next.name;
      document.getElementById('nextPrayerTimer').textContent = `- ${pad(h)}:${pad(m)}:${pad(s)}`;

      document.querySelectorAll('.prayer-card').forEach((card, idx) => {
        card.classList.toggle('next', prayerSchedule[idx].name === next.name);
      });
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Auto Carousel
    const slides = document.querySelectorAll('.tv-slide');
    let slideIdx = 0;
    setInterval(() => {
      slideIdx = (slideIdx + 1) % slides.length;
      slides.forEach((el, i) => el.classList.toggle('active', i === slideIdx));
    }, 8000);

    // Apply State to DOM & Cache Offline
    function applyState(data) {
      document.getElementById('liveOverlay').classList.toggle('active', !!data.live_mode_aktif);
      if (data.running_text) document.getElementById('tvRunningText').textContent = data.running_text;
      if (typeof data.musafir_bulan_ini !== 'undefined') {
        document.getElementById('tvMusafirCount').textContent = data.musafir_bulan_ini + ' Musafir Terlayani';
      }
      if (Array.isArray(data.pos_danas)) {
        document.getElementById('tvFundGrid').innerHTML = data.pos_danas.map(p => `
          <div class="fund-box ${p.kategori_syariah}">
            <div style="font-size:11.5px;color:#cbd5e1;text-transform:uppercase;">${p.nama_pos}</div>
            <div style="font-size:23px;font-weight:800;margin-top:3px;">${formatRp(p.saldo_saat_ini)}</div>
            <div style="font-size:11.5px;color:#94a3b8;margin-top:2px;">${p.deskripsi_aturan || ''}</div>
          </div>
        `).join('');
      }
      try { localStorage.setItem(CACHE_KEY, JSON.stringify(data)); } catch (e) {}
    }

    // Smart Polling (cPanel-friendly, 12s interval)
    async function pollState() {
      const dot = document.getElementById('syncDot');
      const status = document.getElementById('syncStatus');
      try {
        const res = await fetch(`${STATE_URL}?v=${encodeURIComponent(currentVersion)}`, { cache: 'no-store' });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const data = await res.json();
        dot.classList.remove('offline');
        status.textContent = 'Tersinkronisasi · Smart Polling (cPanel)';
        if (!data.unchanged) {
          currentVersion = data.version || '';
          applyState(data);
        }
      } catch (err) {
        dot.classList.add('offline');
        status.textContent = 'Mode Offline (Cache Lokal Aktif)';
      }
    }
    setInterval(pollState, 12000);
  </script>
</body>
</html>

