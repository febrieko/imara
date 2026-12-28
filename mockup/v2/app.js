/* =====================================================================
   SAKINAH UI v2 — Interaktivitas Mockup Lengkap (12 Halaman + Drawer)
   ===================================================================== */

// 1. Toast Notification
function showToast(msg) {
  const el = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  el.classList.add('show');
  clearTimeout(window._toastTimer);
  window._toastTimer = setTimeout(() => el.classList.remove('show'), 3200);
}

// 2. Navigation (12 Views)
function goTo(viewName) {
  document.querySelectorAll('.view').forEach(v => v.classList.toggle('active', v.id === 'view-' + viewName));
  document.querySelectorAll('.nav-item[data-go]').forEach(n => n.classList.toggle('active', n.dataset.go === viewName));
  document.getElementById('sidebar').classList.remove('open');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

document.querySelectorAll('[data-go]').forEach(el => {
  el.addEventListener('click', () => goTo(el.dataset.go));
});

// Mobile Sidebar Toggle
document.getElementById('btnMenu').addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
});

// 3. Dark / Light Mode Toggle
document.getElementById('btnTheme').addEventListener('click', () => {
  const html = document.documentElement;
  const isDark = html.getAttribute('data-theme') === 'dark';
  html.setAttribute('data-theme', isDark ? 'light' : 'dark');
  document.getElementById('btnTheme').textContent = isDark ? '🌙' : '☀️';
});

// 4. Master Tabs
document.querySelectorAll('[data-mtab]').forEach(tab => {
  tab.addEventListener('click', () => {
    document.querySelectorAll('[data-mtab]').forEach(t => t.classList.toggle('on', t === tab));
    document.querySelectorAll('.tpane').forEach(p => p.classList.toggle('on', p.id === tab.dataset.mtab));
  });
});

// 5. Live Clock
function pad(n) { return String(n).padStart(2, '0'); }
function tickClock() {
  const now = new Date();
  const hm = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
  const dClock = document.getElementById('dashClock');
  const tvClock = document.getElementById('tvBigClock');
  if (dClock) dClock.textContent = hm;
  if (tvClock) tvClock.textContent = hm;
}
tickClock();
setInterval(tickClock, 1000);

// 6. Dashboard Transactions + Koreksi Jurnal Pembalik Simulation
const txList = [
  { id: 1, tgl: '25 Des', pos: 'Kas Operasional', badge: 'b-green', ket: 'QRIS Kotak Jumat Pekan IV', nom: 4650000, tipe: 'masuk', rev: false },
  { id: 2, tgl: '24 Des', pos: 'Dana Zakat', badge: 'b-gold', ket: 'Penyaluran 25 KK RW 03 (Agregat)', nom: 7500000, tipe: 'keluar', rev: false },
  { id: 3, tgl: '23 Des', pos: 'Wakaf Produktif', badge: 'b-sky', ket: 'Wakaf Tunai Area Musafir', nom: 5000000, tipe: 'masuk', rev: false },
  { id: 4, tgl: '23 Des', pos: 'Kas Operasional', badge: 'b-green', ket: 'Listrik PLN (IDPEL 512340098821)', nom: 1820000, tipe: 'keluar', rev: false },
];

function fmtRp(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }

function renderDashTx() {
  const body = document.getElementById('dashTxBody');
  body.innerHTML = txList.map(tx => `
    <tr>
      <td>${tx.tgl}</td>
      <td>
        <span class="badge ${tx.badge}">${tx.pos}</span>
        <div class="t-main" style="margin-top:3px;">${tx.ket}</div>
      </td>
      <td class="num ${tx.tipe === 'masuk' ? 't-in' : 't-out'}">${tx.tipe === 'masuk' ? '+' : '-'} ${fmtRp(tx.nom)}</td>
      <td>
        ${tx.isReversal ? '<span class="badge b-sky">↺ Jurnal Pembalik</span>' :
          tx.rev ? '<span class="badge b-gray">✓ Dikoreksi</span>' :
          `<button class="btn btn-danger btn-sm" onclick="reverseTx(${tx.id})">↺ Koreksi</button>`}
      </td>
    </tr>
  `).join('');
}

window.reverseTx = function (id) {
  const orig = txList.find(t => t.id === id);
  if (!orig || orig.rev) return;
  orig.rev = true;
  txList.unshift({
    id: Date.now(),
    tgl: 'Hari Ini',
    pos: orig.pos,
    badge: orig.badge,
    ket: `Jurnal Pembalik #${orig.id} — ${orig.ket}`,
    nom: orig.nom,
    tipe: orig.tipe === 'masuk' ? 'keluar' : 'masuk',
    isReversal: true
  });
  renderDashTx();
  showToast('Jurnal pembalik berhasil dicatat & masuk Audit Log');
};
renderDashTx();

// 7. Drawer Wizard (4 Steps)
let wStep = 1;
let wState = { tipe: 'masuk', pos: 'operasional', posNama: 'Kas Operasional', abadi: false, met: 'Tunai' };

window.openWizard = function () {
  wStep = 1;
  syncWizard();
  document.getElementById('scrim').classList.add('open');
  document.getElementById('drawer').classList.add('open');
};

window.closeWizard = function () {
  document.getElementById('scrim').classList.remove('open');
  document.getElementById('drawer').classList.remove('open');
};

function syncWizard() {
  document.querySelectorAll('.wpane').forEach(p => p.classList.toggle('on', Number(p.dataset.wp) === wStep));
  document.querySelectorAll('.stepper .step').forEach(s => {
    const n = Number(s.dataset.st);
    s.classList.toggle('on', n === wStep);
    s.classList.toggle('done', n < wStep);
  });
  document.getElementById('wPrev').style.visibility = wStep === 1 ? 'hidden' : 'visible';
  document.getElementById('wNext').style.display = wStep < 4 ? 'inline-flex' : 'none';
  document.getElementById('wSave').style.display = wStep === 4 ? 'inline-flex' : 'none';
  document.getElementById('wKeluarExtra').style.display = wState.tipe === 'keluar' ? 'block' : 'none';

  if (wStep === 4) {
    document.getElementById('rTipe').textContent = wState.tipe === 'masuk' ? '📥 Kas Masuk (+)' : '📤 Kas Keluar (-)';
    document.getElementById('rPos').textContent = wState.posNama;
    document.getElementById('rNom').textContent = fmtRp(Number(document.getElementById('wNominal').value) || 0);
    document.getElementById('rMet').textContent = wState.met;
    document.getElementById('rAkad').textContent = document.getElementById('wAkad').value || '-';
  }
}

window.stepWizard = function (delta) {
  if (delta > 0 && wStep === 1 && wState.tipe === 'keluar' && wState.abadi) {
    showToast('Pokok Dana Wakaf bersifat abadi dan tidak dapat ditarik!');
    return;
  }
  wStep = Math.min(4, Math.max(1, wStep + delta));
  syncWizard();
};

window.saveWizardTx = function () {
  const nom = Number(document.getElementById('wNominal').value) || 0;
  txList.unshift({
    id: Date.now(),
    tgl: 'Hari Ini',
    pos: wState.posNama,
    badge: wState.pos === 'zakat' ? 'b-gold' : 'b-green',
    ket: document.getElementById('wKet').value || document.getElementById('wAkad').value,
    nom,
    tipe: wState.tipe,
    rev: false
  });
  renderDashTx();
  closeWizard();
  showToast('Transaksi baru tercatat ke buku kas terpisah');
};

document.querySelectorAll('[data-wtipe]').forEach(btn => {
  btn.addEventListener('click', () => {
    wState.tipe = btn.dataset.wtipe;
    document.querySelectorAll('[data-wtipe]').forEach(b => b.classList.remove('on', 'out'));
    btn.classList.add('on');
    if (wState.tipe === 'keluar') btn.classList.add('out');
    document.querySelectorAll('[data-wpos]').forEach(p => {
      p.classList.toggle('locked', wState.tipe === 'keluar' && p.dataset.wabadi === '1');
    });
  });
});

document.querySelectorAll('[data-wpos]').forEach(btn => {
  btn.addEventListener('click', () => {
    if (wState.tipe === 'keluar' && btn.dataset.wabadi === '1') {
      showToast('Pokok Wakaf terkunci untuk Kas Keluar');
      return;
    }
    wState.pos = btn.dataset.wpos;
    wState.posNama = btn.dataset.wnama;
    wState.abadi = btn.dataset.wabadi === '1';
    document.querySelectorAll('[data-wpos]').forEach(b => b.classList.remove('on'));
    btn.classList.add('on');
  });
});

document.querySelectorAll('[data-wnom]').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('wNominal').value = btn.dataset.wnom;
    document.querySelectorAll('[data-wnom]').forEach(b => b.classList.remove('on'));
    btn.classList.add('on');
  });
});

document.querySelectorAll('[data-wmet]').forEach(btn => {
  btn.addEventListener('click', () => {
    wState.met = btn.dataset.wmet;
    document.querySelectorAll('[data-wmet]').forEach(b => b.classList.remove('on'));
    btn.classList.add('on');
  });
});

// 8. Kanban Donasi Natura
const naturaItems = [
  { id: 1, item: 'Paket Takjil Kurma & Kolak', qty: '60 Box', prog: 'Buka Bersama Gratis', donatur: 'Kel. Bpk. Hendra', status: 'diterima', ico: '🥤', bg: 'var(--gold-soft)' },
  { id: 2, item: 'Sayur Bayam, Wortel & Tahu', qty: '15 Kg', prog: 'Makan Siang Gratis', donatur: 'Ibu Hj. Siti Aminah', status: 'diolah', ico: '🥬', bg: 'var(--mint)' },
  { id: 3, item: 'Nasi Kotak Ayam Bakar', qty: '80 Porsi', prog: 'Makan Siang Gratis', donatur: 'Hamba Allah', status: 'disalurkan', ico: '🍱', bg: 'var(--sky-soft)' },
  { id: 4, item: 'Air Mineral & Kopi Sachet', qty: '12 Dus', prog: 'Musafir 24 Jam', donatur: 'Hamba Allah', status: 'disalurkan', ico: '☕', bg: 'var(--plum-soft)' },
];

function renderKanban() {
  const cols = [
    { key: 'diterima', title: '📥 Diterima', next: 'diolah', nextLabel: '🍳 Masak / Olah' },
    { key: 'diolah', title: '🍳 Diolah di Dapur', next: 'disalurkan', nextLabel: '✓ Salurkan' },
    { key: 'disalurkan', title: '✓ Disalurkan', next: null, nextLabel: null },
  ];
  document.getElementById('naturaKanban').innerHTML = cols.map(c => {
    const cards = naturaItems.filter(i => i.status === c.key);
    return `<div class="kcol">
      <div class="kcol-head"><b>${c.title}</b><span class="badge b-gray">${cards.length}</span></div>
      ${cards.map(it => `
        <div class="kcard">
          <div class="kcard-top">
            <div class="food-ico" style="background:${it.bg};">${it.ico}</div>
            <div style="flex:1;">
              <div class="t-main">${it.item}</div>
              <div class="kcard-qty num">${it.qty}</div>
              <div class="t-sub">${it.prog} · ${it.donatur}</div>
            </div>
          </div>
          ${c.next ? `<button class="btn btn-soft btn-sm" style="width:100%;margin-top:10px;" onclick="moveNatura(${it.id}, '${c.next}')">${c.nextLabel}</button>` : ''}
        </div>
      `).join('')}
    </div>`;
  }).join('');
}

window.moveNatura = function (id, nextStatus) {
  const it = naturaItems.find(x => x.id === id);
  if (it) it.status = nextStatus;
  renderKanban();
  showToast('Status donasi natura diperbarui');
};

window.addSampleNatura = function () {
  naturaItems.unshift({
    id: Date.now(),
    item: 'Sayur Sop & Ayam Segar',
    qty: '10 Kg',
    prog: 'Makan Siang Gratis',
    donatur: 'Hamba Allah',
    status: 'diterima',
    ico: '🥬',
    bg: 'var(--mint)'
  });
  renderKanban();
  showToast('Kiriman natura ditambahkan ke kolom Diterima');
};
renderKanban();

// 9. Musafir 24 Jam OCR Simulation
const musafirList = [
  { id: 1, nama: 'Budi Santoso', kota: 'Kota Surabaya', kep: 'Menginap', status: 'aktif' },
  { id: 2, nama: 'Fajar Nugroho', kota: 'Kab. Sleman, DIY', kep: 'Istirahat Singkat', status: 'aktif' },
];

function renderMusafir() {
  document.getElementById('v2MusafirCount').textContent = musafirList.filter(m => m.status === 'aktif').length + ' Aktif';
  document.getElementById('v2MusafirBody').innerHTML = musafirList.map(m => `
    <tr>
      <td><div class="t-main">${m.nama}</div><div class="t-sub">${m.kota}</div></td>
      <td><span class="badge ${m.kep === 'Menginap' ? 'b-gold' : 'b-sky'}">${m.kep}</span></td>
      <td>${m.status === 'aktif' ? `<button class="btn btn-ghost btn-sm" onclick="checkoutMusafir(${m.id})">Check-Out</button>` : '<span class="badge b-gray">Selesai</span>'}</td>
    </tr>
  `).join('');
}
window.checkoutMusafir = function (id) {
  const m = musafirList.find(x => x.id === id);
  if (m) m.status = 'selesai';
  renderMusafir();
  showToast('Check-out musafir dicatat');
};
renderMusafir();

document.getElementById('btnV2Scan').addEventListener('click', () => {
  const card = document.getElementById('v2IdCard');
  card.classList.add('scanning');
  document.getElementById('v2OcrBadge').textContent = 'Memindai OCR...';
  setTimeout(() => {
    card.classList.remove('scanning');
    document.getElementById('v2IdText').innerHTML = '<strong style="color:#8de7bf;">✓ e-KTP Terbaca (Tesseract.js)</strong>';
    document.getElementById('v2OcrBadge').textContent = 'OCR 99% ✓';
    document.getElementById('oNik').innerHTML = '3578041405920003 <span class="conf">99%</span>';
    document.getElementById('oNama').innerHTML = 'Hendra Wijaya Pratama <span class="conf">98%</span>';
    document.getElementById('oTtl').textContent = 'Surabaya, 14-05-1992';
    document.getElementById('oKota').textContent = 'Kota Surabaya';
    document.getElementById('oAlamat').textContent = 'Jl. Dharmahusada Indah No. 24';
  }, 750);
});

document.getElementById('btnV2Face').addEventListener('click', () => {
  document.getElementById('v2FaceOval').textContent = '😊';
  showToast('Foto wajah musafir tersimpan terenkripsi AES-256');
});

document.getElementById('btnV2SaveMusafir').addEventListener('click', () => {
  musafirList.unshift({ id: Date.now(), nama: 'Hendra Wijaya Pratama', kota: 'Kota Surabaya', kep: 'Menginap', status: 'aktif' });
  renderMusafir();
  showToast('Check-in musafir berhasil disimpan');
});

// 10. Live Kajian Toggle
let isLive = false;
window.toggleLiveGlobal = function () {
  isLive = !isLive;
  document.getElementById('liveDashText').textContent = isLive ? 'LIVE AKTIF 🔴' : 'Sinkron TV & Web';
  showToast(isLive ? 'Mode LIVE KAJIAN aktif di Display TV & Website!' : 'Mode LIVE KAJIAN dimatikan');
};

document.querySelectorAll('#tvModeSeg button').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('#tvModeSeg button').forEach(b => b.classList.toggle('on', b === btn));
    const scr = document.getElementById('tvPreviewScreen');
    scr.style.filter = btn.dataset.tvm === 'khusyuk' ? 'brightness(0.32)' : 'none';
    showToast('Simulasi Display TV: Mode ' + btn.textContent);
  });
});

