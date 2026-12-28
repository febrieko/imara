/* ==========================================================================
   Interaktivitas Mockup — Aplikasi Manajemen Masjid Terpadu
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Top Prototype View Switcher
  const protoTabs = document.querySelectorAll('.proto-tab');
  const viewSections = document.querySelectorAll('.view-section');

  function switchView(viewId) {
    protoTabs.forEach(t => t.classList.toggle('active', t.dataset.view === viewId));
    viewSections.forEach(s => s.classList.toggle('active', s.id === viewId));
  }

  protoTabs.forEach(tab => {
    tab.addEventListener('click', () => switchView(tab.dataset.view));
  });

  // 2. Display TV: Live Clock & Countdown
  const tvClock = document.getElementById('tvClock');
  const tvLiveClock = document.getElementById('tvLiveClock');
  const tvNextCountdown = document.getElementById('tvNextCountdown');
  let nextCountdownSec = 8 * 60 + 42; // 00:08:42

  function pad(n) {
    return String(n).padStart(2, '0');
  }

  function updateClock() {
    const now = new Date();
    const h = pad(now.getHours());
    const m = pad(now.getMinutes());
    const s = pad(now.getSeconds());
    if (tvClock) tvClock.innerHTML = `${h}:${m}<span class="tv-clock-sec">:${s}</span>`;
    if (tvLiveClock) tvLiveClock.textContent = `${h}:${m} WIB`;

    if (nextCountdownSec > 0) nextCountdownSec--;
    const ch = pad(Math.floor(nextCountdownSec / 3600));
    const cm = pad(Math.floor((nextCountdownSec % 3600) / 60));
    const cs = pad(nextCountdownSec % 60);
    if (tvNextCountdown) tvNextCountdown.textContent = `- ${ch}:${cm}:${cs}`;
  }
  updateClock();
  setInterval(updateClock, 1000);

  // 3. Display TV: Auto Carousel Slides
  const slides = document.querySelectorAll('.tv-slide');
  let currentSlide = 0;

  function showSlide(idx) {
    currentSlide = idx % slides.length;
    slides.forEach((s, i) => s.classList.toggle('active', i === currentSlide));
  }

  document.querySelectorAll('.tv-dot').forEach(dot => {
    dot.addEventListener('click', () => showSlide(Number(dot.dataset.goto)));
  });

  setInterval(() => {
    if (currentTvMode === 'normal') {
      showSlide(currentSlide + 1);
    }
  }, 6500);

  // 4. Display TV: Context-Aware Mode Simulator
  const tvModeBtns = document.querySelectorAll('.tv-mode-btn');
  const overlayIqomah = document.getElementById('overlayIqomah');
  const overlayKhusyuk = document.getElementById('overlayKhusyuk');
  const overlayLive = document.getElementById('overlayLive');
  const iqomahTimerEl = document.getElementById('iqomahTimer');
  const btnToggleLiveAdmin = document.getElementById('btnToggleLiveAdmin');

  let currentTvMode = 'normal';
  let iqomahSec = 9 * 60 + 48;

  setInterval(() => {
    if (currentTvMode === 'iqomah' && iqomahSec > 0) {
      iqomahSec--;
      const m = pad(Math.floor(iqomahSec / 60));
      const s = pad(iqomahSec % 60);
      if (iqomahTimerEl) iqomahTimerEl.textContent = `${m}:${s}`;
    }
  }, 1000);

  function setTvMode(mode) {
    currentTvMode = mode;
    tvModeBtns.forEach(b => b.classList.toggle('active', b.dataset.tvMode === mode));
    overlayIqomah.classList.toggle('active', mode === 'iqomah');
    overlayKhusyuk.classList.toggle('active', mode === 'khusyuk');
    overlayLive.classList.toggle('active', mode === 'live');

    if (btnToggleLiveAdmin) {
      if (mode === 'live') {
        btnToggleLiveAdmin.textContent = '⏹️ Hentikan Live Kajian (Aktif)';
        btnToggleLiveAdmin.classList.add('btn-danger');
        btnToggleLiveAdmin.classList.remove('btn-outline');
      } else {
        btnToggleLiveAdmin.textContent = '🔴 Mulai Live Kajian';
        btnToggleLiveAdmin.classList.remove('btn-danger');
        btnToggleLiveAdmin.classList.add('btn-outline');
      }
    }
  }

  tvModeBtns.forEach(btn => {
    btn.addEventListener('click', () => setTvMode(btn.dataset.tvMode));
  });

  if (btnToggleLiveAdmin) {
    btnToggleLiveAdmin.addEventListener('click', () => {
      const next = currentTvMode === 'live' ? 'normal' : 'live';
      setTvMode(next);
      if (next === 'live') {
        openModal(
          'Live Kajian Diaktifkan',
          `<p>Status <strong>LIVE SEKARANG</strong> telah disinkronkan secara otomatis ke:</p>
           <ul style="margin:10px 0 14px 18px;line-height:1.8;">
             <li><strong>Display TV Serambi &amp; Lantai 2</strong> (otomatis memutar feed kajian)</li>
             <li><strong>Website masjidalfalahgadang.com</strong> (banner LIVE tampil di beranda)</li>
           </ul>
           <button class="btn btn-primary btn-sm" onclick="closeModal();document.querySelector('[data-view=view-tv]').click();">Lihat Layar Display TV →</button>`
        );
      }
    });
  }

  // 5. Modal Helper
  const modalBackdrop = document.getElementById('modalBackdrop');
  const modalTitle = document.getElementById('modalTitle');
  const modalBody = document.getElementById('modalBody');
  const btnCloseModal = document.getElementById('btnCloseModal');

  window.openModal = function (title, html) {
    modalTitle.textContent = title;
    modalBody.innerHTML = html;
    modalBackdrop.classList.add('open');
  };

  window.closeModal = function () {
    modalBackdrop.classList.remove('open');
  };

  btnCloseModal.addEventListener('click', closeModal);
  modalBackdrop.addEventListener('click', e => {
    if (e.target === modalBackdrop) closeModal();
  });

  // 6. Laporan Jumat Generator Modal
  const btnLaporanJumat = document.getElementById('btnLaporanJumat');
  if (btnLaporanJumat) {
    btnLaporanJumat.addEventListener('click', () => {
      openModal(
        'Pratinjau Laporan Jumat Otomatis',
        `<div style="background:var(--cream-50);border:1px solid var(--cream-200);border-radius:12px;padding:16px;margin-bottom:14px;">
          <div style="text-align:center;border-bottom:1px solid var(--cream-200);padding-bottom:10px;margin-bottom:10px;">
            <strong style="font-size:15px;color:var(--emerald-950);">LAPORAN KEUANGAN PEKANAN MASJID AL FALAH GADANG</strong><br/>
            <span style="font-size:12px;color:var(--slate-500);">Jumat, 25 Desember 2026 / 15 Jumadil Akhir 1448 H</span>
          </div>
          <div style="display:flex;justify-content:space-between;padding:5px 0;"><span>1. Saldo Kas Operasional / Infaq</span><strong>Rp 42.850.000</strong></div>
          <div style="display:flex;justify-content:space-between;padding:5px 0;"><span>2. Saldo Dana Zakat (8 Asnaf)</span><strong>Rp 18.400.000</strong></div>
          <div style="display:flex;justify-content:space-between;padding:5px 0;"><span>3. Pokok Dana Wakaf Produktif</span><strong>Rp 125.000.000</strong></div>
          <div style="display:flex;justify-content:space-between;padding:5px 0;"><span>4. Saldo Dana Sosial &amp; Yatim</span><strong>Rp 11.200.000</strong></div>
          <div style="margin-top:10px;padding-top:8px;border-top:1px dashed var(--cream-200);font-size:12px;color:var(--emerald-800);">
            * Penyaluran Zakat Desember: 25 KK wilayah RW 03 (data mustahik diprivasi sesuai prinsip Hifdzul 'Irdh).
          </div>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
          <button class="btn btn-outline btn-sm" onclick="alert('File PDF Laporan Jumat siap diunduh / dicetak untuk papan pengumuman.')">⬇️ Ekspor PDF / Gambar</button>
          <button class="btn btn-primary btn-sm" onclick="alert('Laporan Jumat berhasil dipublikasikan ke masjidalfalahgadang.com dan Display TV!');closeModal();">🌐 Tayangkan ke Web &amp; TV</button>
        </div>`
      );
    });
  }

  // 7. Portal Donatur: Akad, Fee Calculator & Zakat Calculator
  const akadOpts = document.querySelectorAll('.akad-opt');
  const selectedAkadText = document.getElementById('selectedAkadText');
  const donasiNominal = document.getElementById('donasiNominal');
  const nominalChips = document.querySelectorAll('.chip');
  const feeAmountLabel = document.getElementById('feeAmountLabel');
  const totalBayarLabel = document.getElementById('totalBayarLabel');
  const feeRadios = document.querySelectorAll('input[name="feeMode"]');
  let currentAkad = 'Infaq Operasional Masjid';

  function formatRp(num) {
    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
  }

  function recalcDonation() {
    const val = Math.max(0, Number(donasiNominal.value) || 0);
    const fee = Math.round(val * 0.007);
    const mode = document.querySelector('input[name="feeMode"]:checked').value;
    feeAmountLabel.textContent = formatRp(fee);
    totalBayarLabel.textContent = formatRp(mode === 'donor' ? val + fee : val);
  }

  akadOpts.forEach(opt => {
    opt.addEventListener('click', () => {
      akadOpts.forEach(o => o.classList.remove('active'));
      opt.classList.add('active');
      currentAkad = opt.dataset.akad;
      selectedAkadText.textContent = currentAkad;
    });
  });

  nominalChips.forEach(chip => {
    chip.addEventListener('click', () => {
      nominalChips.forEach(c => c.classList.remove('active'));
      chip.classList.add('active');
      donasiNominal.value = chip.dataset.val;
      recalcDonation();
    });
  });

  donasiNominal.addEventListener('input', recalcDonation);
  feeRadios.forEach(r => r.addEventListener('change', recalcDonation));
  recalcDonation();

  // Zakat Calculator
  const zakatIncome = document.getElementById('zakatIncome');
  const zakatResult = document.getElementById('zakatResult');
  const btnUseZakat = document.getElementById('btnUseZakat');

  function calcZakat() {
    const inc = Math.max(0, Number(zakatIncome.value) || 0);
    const zakat = Math.round(inc * 0.025);
    zakatResult.textContent = formatRp(zakat);
    return zakat;
  }
  zakatIncome.addEventListener('input', calcZakat);
  calcZakat();

  btnUseZakat.addEventListener('click', () => {
    const z = calcZakat();
    donasiNominal.value = z;
    nominalChips.forEach(c => c.classList.remove('active'));
    // Automatically select Zakat Maal akad
    akadOpts.forEach(o => {
      const isZakat = o.dataset.akad.includes('Zakat');
      o.classList.toggle('active', isZakat);
      if (isZakat) {
        currentAkad = o.dataset.akad;
        selectedAkadText.textContent = currentAkad;
      }
    });
    recalcDonation();
  });

  // QRIS & E-Receipt Simulation
  const btnBayarQris = document.getElementById('btnBayarQris');
  btnBayarQris.addEventListener('click', () => {
    if (!document.getElementById('akadCheck').checked) {
      alert('Mohon centang Ikrar Akad terlebih dahulu agar akad donasi jelas.');
      return;
    }
    const val = Number(donasiNominal.value) || 0;
    const total = totalBayarLabel.textContent;
    openModal(
      'QRIS & Bukti Donasi Digital (E-Receipt)',
      `<div style="text-align:center;">
        <span class="badge badge-emerald">AKAD TERCATAT: ${currentAkad}</span>
        <div class="qr-box" style="margin:14px auto;"></div>
        <div style="font-size:20px;font-weight:800;color:var(--emerald-950);">${total}</div>
        <p style="font-size:12.5px;color:var(--slate-600);margin-top:4px;">
          Donasi pokok <strong>${formatRp(val)}</strong> masuk langsung ke buku kas <strong>${currentAkad}</strong>.
        </p>
        <div style="background:var(--cream-50);border:1px solid var(--cream-200);border-radius:10px;padding:10px;font-size:12px;margin-top:12px;text-align:left;">
          No. Referensi: <strong>AFG-20261225-0842</strong><br/>
          Status: Menunggu scan QRIS (E-Receipt otomatis terkirim ke WhatsApp/Email setelah terverifikasi).
        </div>
      </div>`
    );
  });

  // 8. PWA Marbot Interactive Checklist
  const marbotChks = document.querySelectorAll('.marbot-chk');
  const marbotProgress = document.getElementById('marbotProgress');

  function updateMarbotCount() {
    let done = 0;
    marbotChks.forEach(c => {
      c.closest('.check-item').classList.toggle('done', c.checked);
      if (c.checked) done++;
    });
    if (marbotProgress) marbotProgress.textContent = `${done} / ${marbotChks.length} Selesai`;
  }

  marbotChks.forEach(c => c.addEventListener('change', updateMarbotCount));

  // 9. Modul Masjid Ramah Musafir 24 Jam (OCR Identitas & Foto Wajah)
  const sampleKtps = [
    {
      nik: '3578041405920003',
      nama: 'Hendra Wijaya Pratama',
      ttl: 'Surabaya, 14-05-1992',
      kota: 'Kota Surabaya',
      alamat: 'Jl. Dharmahusada Indah No. 24, Gubeng, Surabaya'
    },
    {
      nik: '3374062208880001',
      nama: 'Ahmad Syarifuddin',
      ttl: 'Semarang, 22-08-1988',
      kota: 'Kota Semarang',
      alamat: 'Jl. Pandanaran Barat RT 03/05, Semarang Tengah'
    },
    {
      nik: '3509190911950007',
      nama: 'Rizky Ramadhan',
      ttl: 'Jember, 09-11-1995',
      kota: 'Kab. Jember',
      alamat: 'Perum Kaliwates Asri Blok C-12, Kab. Jember'
    }
  ];

  let ktpSampleIdx = 0;
  let hasKtpScan = false;
  let hasFaceCapture = false;
  let monthlyMusafirCount = 142;

  const musafirLogs = [
    {
      id: 1,
      nama: 'Budi Santoso',
      nikMasked: '3578••••••••0004',
      kota: 'Kota Surabaya',
      keperluan: 'Menginap',
      tujuan: 'Lumajang',
      checkIn: '25 Des · 01:40 WIB',
      checkOut: null,
      status: 'aktif'
    },
    {
      id: 2,
      nama: 'Fajar Nugroho',
      nikMasked: '3404••••••••0012',
      kota: 'Kab. Sleman, DIY',
      keperluan: 'Istirahat Singkat',
      tujuan: 'Banyuwangi',
      checkIn: '25 Des · 13:15 WIB',
      checkOut: null,
      status: 'aktif'
    },
    {
      id: 3,
      nama: 'Dedi Kurniawan',
      nikMasked: '3515••••••••0009',
      kota: 'Kab. Sidoarjo',
      keperluan: 'Menginap',
      tujuan: 'Blitar',
      checkIn: '24 Des · 22:10 WIB',
      checkOut: '25 Des · 05:30 WIB',
      status: 'selesai'
    }
  ];

  const btnScanKtp = document.getElementById('btnScanKtp');
  const ktpCaptureBox = document.getElementById('ktpCaptureBox');
  const ktpFrame = document.getElementById('ktpFrame');
  const ktpPreviewText = document.getElementById('ktpPreviewText');
  const ocrStatusBadge = document.getElementById('ocrStatusBadge');

  const btnCaptureFace = document.getElementById('btnCaptureFace');
  const faceCaptureBox = document.getElementById('faceCaptureBox');
  const facePreviewIcon = document.getElementById('facePreviewIcon');
  const faceStatusText = document.getElementById('faceStatusText');

  const mNik = document.getElementById('mNik');
  const mNama = document.getElementById('mNama');
  const mTtl = document.getElementById('mTtl');
  const mKota = document.getElementById('mKota');
  const mAlamat = document.getElementById('mAlamat');
  const mKeperluan = document.getElementById('mKeperluan');
  const mTujuan = document.getElementById('mTujuan');

  const btnSimpanMusafir = document.getElementById('btnSimpanMusafir');
  const musafirTableBody = document.getElementById('musafirTableBody');
  const searchMusafir = document.getElementById('searchMusafir');
  const statMusafirAktif = document.getElementById('statMusafirAktif');
  const statMusafirBulan = document.getElementById('statMusafirBulan');
  const btnExportMusafir = document.getElementById('btnExportMusafir');

  function maskNik(nik) {
    if (!nik || nik.length < 8) return nik || '-';
    return nik.slice(0, 4) + '••••••••' + nik.slice(-4);
  }

  function renderMusafirTable(filterText = '') {
    if (!musafirTableBody) return;
    const q = filterText.trim().toLowerCase();
    const filtered = musafirLogs.filter(
      m =>
        m.nama.toLowerCase().includes(q) ||
        m.kota.toLowerCase().includes(q) ||
        m.tujuan.toLowerCase().includes(q)
    );

    musafirTableBody.innerHTML = filtered
      .map(m => {
        const statusCell =
          m.status === 'aktif'
            ? `<span class="badge badge-emerald" style="margin-bottom:6px;">Sedang Singgah</span><br/>
               <button class="btn btn-outline btn-sm" data-checkout="${m.id}" style="padding:4px 9px;font-size:11px;">Check-Out</button>`
            : `<span class="badge badge-slate">Selesai</span><br/>
               <span style="font-size:11px;color:var(--slate-400);">Keluar: ${m.checkOut}</span>`;

        return `<tr>
          <td>
            <div style="font-weight:700;color:var(--slate-900);">${m.nama}</div>
            <div style="font-size:11.5px;color:var(--slate-500);">${m.kota} · NIK ${m.nikMasked}</div>
            <div style="font-size:11px;color:var(--emerald-700);margin-top:2px;">🪪 Foto KTP &amp; 🤳 Wajah Terenkripsi</div>
          </td>
          <td>
            <span class="badge ${m.keperluan === 'Menginap' ? 'badge-gold' : 'badge-blue'}">${m.keperluan}</span>
            <div style="font-size:11.5px;color:var(--slate-600);margin-top:4px;">Masuk: ${m.checkIn}</div>
            <div style="font-size:11px;color:var(--slate-500);">Tujuan: ${m.tujuan}</div>
          </td>
          <td>${statusCell}</td>
        </tr>`;
      })
      .join('');

    const aktifCount = musafirLogs.filter(m => m.status === 'aktif').length;
    if (statMusafirAktif) statMusafirAktif.textContent = `${aktifCount} Orang`;
    if (statMusafirBulan) statMusafirBulan.textContent = String(monthlyMusafirCount);

    musafirTableBody.querySelectorAll('[data-checkout]').forEach(btn => {
      btn.addEventListener('click', () => {
        const id = Number(btn.dataset.checkout);
        const item = musafirLogs.find(x => x.id === id);
        if (item) {
          const now = new Date();
          item.status = 'selesai';
          item.checkOut = `25 Des · ${pad(now.getHours())}:${pad(now.getMinutes())} WIB`;
          renderMusafirTable(searchMusafir ? searchMusafir.value : '');
        }
      });
    });
  }

  if (btnScanKtp) {
    btnScanKtp.addEventListener('click', () => {
      ktpFrame.classList.add('scanning');
      ocrStatusBadge.textContent = 'Memindai OCR...';
      ocrStatusBadge.className = 'badge badge-gold';

      setTimeout(() => {
        ktpFrame.classList.remove('scanning');
        const data = sampleKtps[ktpSampleIdx % sampleKtps.length];
        ktpSampleIdx++;

        mNik.value = data.nik;
        mNama.value = data.nama;
        mTtl.value = data.ttl;
        mKota.value = data.kota;
        mAlamat.value = data.alamat;

        hasKtpScan = true;
        ktpCaptureBox.classList.add('captured');
        ktpPreviewText.innerHTML = `<strong style="color:#6ee7b7;">✓ Foto e-KTP Terbaca (OCR 99%)</strong><br/><span style="font-size:11px;color:#e2e8f0;">${data.nama} · ${data.kota}</span>`;
        ocrStatusBadge.textContent = 'OCR Berhasil ✓';
        ocrStatusBadge.className = 'badge badge-emerald';
      }, 700);
    });
  }

  if (btnCaptureFace) {
    btnCaptureFace.addEventListener('click', () => {
      hasFaceCapture = true;
      faceCaptureBox.classList.add('captured');
      facePreviewIcon.textContent = '😊';
      faceStatusText.innerHTML = '<span style="color:#6ee7b7;font-weight:700;">✓ Foto Wajah Tersimpan</span>';
    });
  }

  if (btnSimpanMusafir) {
    btnSimpanMusafir.addEventListener('click', () => {
      if (!mNama.value.trim() || !mNik.value.trim()) {
        alert('Silakan klik "Foto & Baca OCR Otomatis" terlebih dahulu untuk memindai identitas musafir.');
        return;
      }
      if (!hasFaceCapture) {
        alert('Silakan klik "Ambil Foto Wajah" terlebih dahulu untuk dokumentasi keamanan.');
        return;
      }

      const now = new Date();
      musafirLogs.unshift({
        id: Date.now(),
        nama: mNama.value.trim(),
        nikMasked: maskNik(mNik.value.trim()),
        kota: mKota.value.trim() || 'Luar Kota',
        keperluan: mKeperluan.value,
        tujuan: mTujuan.value.trim() || '-',
        checkIn: `25 Des · ${pad(now.getHours())}:${pad(now.getMinutes())} WIB`,
        checkOut: null,
        status: 'aktif'
      });

      monthlyMusafirCount++;
      renderMusafirTable(searchMusafir ? searchMusafir.value : '');

      // Reset form & capture preview
      mNik.value = '';
      mNama.value = '';
      mTtl.value = '';
      mKota.value = '';
      mAlamat.value = '';
      hasKtpScan = false;
      hasFaceCapture = false;
      ktpCaptureBox.classList.remove('captured');
      faceCaptureBox.classList.remove('captured');
      ktpPreviewText.innerHTML = '🪪 Posisikan KTP / SIM di dalam bingkai<br/><span style="font-size:11px;color:#94a3b8;">Sistem membaca NIK, Nama &amp; Alamat otomatis</span>';
      facePreviewIcon.textContent = '👤';
      faceStatusText.textContent = 'Belum diambil';
      ocrStatusBadge.textContent = 'Menunggu Scan';
      ocrStatusBadge.className = 'badge badge-slate';

      openModal(
        'Check-In Musafir Berhasil Dicatat',
        `<p>Ahlan wa Sahlan! Data musafir beserta <strong>foto identitas (OCR)</strong> dan <strong>foto wajah</strong> telah disimpan dengan aman ke arsip terenkripsi Masjid Al-Falah Gadang.</p>
         <p style="font-size:12.5px;color:var(--slate-500);margin-top:8px;">Semoga perjalanan Anda lancar dan penuh berkah.</p>`
      );
    });
  }

  if (searchMusafir) {
    searchMusafir.addEventListener('input', () => renderMusafirTable(searchMusafir.value));
  }

  if (btnExportMusafir) {
    btnExportMusafir.addEventListener('click', () => {
      openModal(
        'Laporan Layanan Masjid Ramah Musafir 24 Jam',
        `<div style="background:var(--cream-50);border:1px solid var(--cream-200);border-radius:12px;padding:14px;margin-bottom:14px;">
          <div style="font-weight:800;color:var(--emerald-950);margin-bottom:8px;">Ringkasan Laporan Periode Desember 2026</div>
          <div style="display:flex;justify-content:space-between;padding:4px 0;"><span>Total Musafir Singgah</span><strong>${monthlyMusafirCount} Orang</strong></div>
          <div style="display:flex;justify-content:space-between;padding:4px 0;"><span>Musafir Menginap (Bermalam)</span><strong>64 Orang (45%)</strong></div>
          <div style="display:flex;justify-content:space-between;padding:4px 0;"><span>Istirahat Singkat &amp; Ibadah</span><strong>${monthlyMusafirCount - 64} Orang (55%)</strong></div>
          <div style="display:flex;justify-content:space-between;padding:4px 0;"><span>Asal Terbanyak</span><strong>Surabaya, Sidoarjo, Jember, DIY</strong></div>
          <div style="margin-top:10px;padding-top:8px;border-top:1px dashed var(--cream-200);font-size:11.5px;color:var(--emerald-800);">
            * Ekspor detail (dengan NIK, foto identitas &amp; foto wajah) hanya tersedia untuk Takmir berwenang dan tercatat di Audit Log untuk kebutuhan laporan resmi/keamanan.
          </div>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;">
          <button class="btn btn-outline btn-sm" onclick="alert('Laporan Agregat Publik (tanpa data pribadi) siap dibagikan ke donatur/website.')">📊 Ekspor Agregat (Publik)</button>
          <button class="btn btn-primary btn-sm" onclick="alert('Laporan Lengkap (PDF/Excel + lampiran identitas teraudit) berhasil diunduh.');closeModal();">🔐 Ekspor Detail (Resmi/Keamanan)</button>
        </div>`
      );
    });
  }

  renderMusafirTable();

  // 10. Dashboard Takmir: 3 Design Option Switcher & Cross-Variant Actions
  const takmirOptBtns = document.querySelectorAll('[data-takmir-opt]');
  const takmirVariants = document.querySelectorAll('.takmir-variant');

  takmirOptBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const targetId = btn.dataset.takmirOpt;
      takmirOptBtns.forEach(b => b.classList.toggle('active', b === btn));
      takmirVariants.forEach(v => v.classList.toggle('active', v.id === targetId));
    });
  });

  // Wire secondary Laporan Jumat & Live Kajian buttons across all 3 variants
  document.querySelectorAll('.js-laporan-jumat').forEach(el => {
    if (el.id !== 'btnLaporanJumat') {
      el.addEventListener('click', () => btnLaporanJumat && btnLaporanJumat.click());
    }
  });

  document.querySelectorAll('.js-toggle-live').forEach(el => {
    if (el.id !== 'btnToggleLiveAdmin') {
      el.addEventListener('click', () => btnToggleLiveAdmin && btnToggleLiveAdmin.click());
    }
  });

  // Opsi B: Filterable Transaction Table by Pos Dana
  const saasFilterChips = document.querySelectorAll('#saasFilterChips .filter-chip');
  const saasTxRows = document.querySelectorAll('#saasTxBody tr');

  saasFilterChips.forEach(chip => {
    chip.addEventListener('click', () => {
      const pos = chip.dataset.pos;
      saasFilterChips.forEach(c => c.classList.toggle('active', c === chip));
      saasTxRows.forEach(row => {
        row.style.display = pos === 'all' || row.dataset.pos === pos ? '' : 'none';
      });
    });
  });
});

