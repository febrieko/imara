@extends('layouts.takmir')

@section('title', 'Masjid Ramah Musafir 24 Jam (OCR KTP & Foto Wajah)')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Layanan 24 Jam · Client-Side OCR</div>
      <h1 class="page-title">Masjid Ramah Musafir — Buka 24 Jam</h1>
      <p class="page-sub">Pindai e-KTP langsung di browser (0% beban server cPanel) &amp; foto wajah terenkripsi <strong>AES-256</strong>.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="{{ route('takmir.musafir.laporan', ['mode' => 'agregat']) }}" class="btn btn-ghost">📊 Laporan Agregat (Publik)</a>
      <a href="{{ route('takmir.musafir.laporan', ['mode' => 'detail']) }}" class="btn btn-gold">🔐 Laporan Detail (Resmi)</a>
    </div>
  </div>

  <!-- 3 KPI Cards -->
  <div class="funds" style="grid-template-columns:repeat(3,1fr);">
    <div class="fund">
      <div class="fund-ico" style="background:var(--mint);color:var(--emerald);">🧳</div>
      <div class="fund-name">Sedang Singgah / Menginap</div>
      <div class="fund-val num">{{ $musafirAktif }} Orang</div>
    </div>
    <div class="fund">
      <div class="fund-ico" style="background:var(--gold-soft);color:#8a6a14;">📅</div>
      <div class="fund-name">Total Bulan Ini</div>
      <div class="fund-val num">{{ $totalBulanIni }} Orang</div>
    </div>
    <div class="fund">
      <div class="fund-ico" style="background:var(--sky-soft);color:var(--sky);">🛏️</div>
      <div class="fund-name">Menginap (Bermalam)</div>
      <div class="fund-val num">{{ $totalMenginap }} Orang</div>
    </div>
  </div>

  <div class="dash-grid">
    <!-- Left: Scan Zone + OCR Form -->
    <div class="card">
      <div class="card-head">
        <div class="card-title">Check-In Musafir Baru</div>
        <span class="badge b-green" id="ocrBadge">Siap Scan OCR</span>
      </div>

      <form method="POST" action="{{ route('takmir.musafir.store') }}" id="musafirForm">
        @csrf
        <input type="hidden" name="foto_identitas_data" id="fotoIdentitasData" />
        <input type="hidden" name="foto_wajah_data" id="fotoWajahData" />
        <input type="hidden" name="ocr_raw" id="ocrRawInput" />

        <div class="scan-zone" style="margin-bottom:16px;">
          <div class="grid-2">
            <div>
              <div style="font-size:11px;font-weight:700;color:var(--gold-2);margin-bottom:6px;">1. FOTO IDENTITAS (e-KTP / SIM)</div>
              <div class="id-card" id="ktpCardFrame">
                <div class="laser"></div>
                <img id="ktpPreview" style="display:none;width:100%;height:100%;object-fit:cover;" alt="Pratinjau KTP" />
                <div id="ktpPlaceholder" style="padding:10px;font-size:12px;color:#cde0d7;">
                  🪪 Pilih foto e-KTP dari kamera<br/>
                  <span style="opacity:.7;font-size:11px;">Diproses Tesseract.js di browser</span>
                </div>
              </div>
              <input type="file" id="ktpFileInput" accept="image/*" capture="environment" style="display:none;" />
              <div style="display:flex;gap:6px;margin-top:8px;">
                <button type="button" class="btn btn-gold btn-sm" style="flex:1;" onclick="document.getElementById('ktpFileInput').click()">📷 Foto / Pilih KTP</button>
                <button type="button" class="btn btn-ghost btn-sm" id="btnRunOcr" disabled>🔍 OCR</button>
              </div>
            </div>

            <div style="display:flex;flex-direction:column;justify-content:space-between;">
              <div style="font-size:11px;font-weight:700;color:#8de7bf;margin-bottom:6px;">2. FOTO WAJAH (LIVE)</div>
              <div class="face-oval" id="faceOvalWrap" style="overflow:hidden;position:relative;">
                <span id="facePlaceholder">👤</span>
                <video id="faceVideo" style="display:none;width:100%;height:100%;object-fit:cover;" autoplay playsinline></video>
                <img id="facePreview" style="display:none;width:100%;height:100%;object-fit:cover;" alt="Pratinjau Wajah" />
              </div>
              <input type="file" id="faceFileInput" accept="image/*" capture="user" style="display:none;" />
              <div style="display:flex;gap:6px;margin-top:8px;">
                <button type="button" class="btn btn-soft btn-sm" id="btnStartFaceCam" style="flex:1;">🎥 Kamera</button>
                <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('faceFileInput').click()">📁 File</button>
              </div>
            </div>
          </div>
        </div>

        <div class="grid-2">
          <div class="field">
            <label class="label" for="mNik">NIK / No. Identitas *</label>
            <input type="text" name="nik" id="mNik" class="input num" placeholder="16 digit NIK..." required />
          </div>
          <div class="field">
            <label class="label" for="mNama">Nama Lengkap *</label>
            <input type="text" name="nama" id="mNama" class="input" placeholder="Nama sesuai KTP..." required />
          </div>
        </div>

        <div class="grid-2">
          <div class="field">
            <label class="label" for="mTtl">Tempat, Tanggal Lahir</label>
            <input type="text" name="ttl" id="mTtl" class="input" placeholder="Surabaya, 14-05-1992" />
          </div>
          <div class="field">
            <label class="label" for="mKota">Kota / Daerah Asal</label>
            <input type="text" name="kota_asal" id="mKota" class="input" placeholder="Kota Surabaya" />
          </div>
        </div>

        <div class="field">
          <label class="label" for="mAlamat">Alamat Lengkap (Sesuai Identitas)</label>
          <input type="text" name="alamat" id="mAlamat" class="input" placeholder="Alamat lengkap sesuai KTP/SIM..." />
        </div>

        <div class="grid-2">
          <div class="field">
            <label class="label" for="mKeperluan">Keperluan Singgah *</label>
            <select name="keperluan" id="mKeperluan" class="input" required>
              <option value="menginap">Menginap (Bermalam)</option>
              <option value="istirahat_singkat">Istirahat Singkat &amp; Ibadah</option>
            </select>
          </div>
          <div class="field">
            <label class="label" for="mTujuan">Tujuan Perjalanan</label>
            <input type="text" name="tujuan_perjalanan" id="mTujuan" class="input" placeholder="Blitar / Lumajang" />
          </div>
        </div>

        <div class="grid-2">
          <div class="field">
            <label class="label" for="mJk">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="mJk" class="input">
              <option value="Laki-laki">Laki-laki</option>
              <option value="Perempuan">Perempuan</option>
            </select>
          </div>
          <div class="field">
            <label class="label" for="mHp">No. HP Darurat (Opsional)</label>
            <input type="text" name="no_hp" id="mHp" class="input" placeholder="08xxxxxxxxxx" />
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">
          ✓ Simpan Check-In Musafir (Enkripsi AES-256)
        </button>
      </form>
    </div>

    <!-- Right: Riwayat Musafir Singgah -->
    <div class="card">
      <div class="card-head" style="flex-wrap:wrap;">
        <div>
          <div class="card-title">Riwayat Musafir Singgah</div>
          <div class="card-sub">Foto identitas &amp; wajah tersimpan terenkripsi</div>
        </div>
        <form method="GET" action="{{ route('takmir.musafir.index') }}" style="display:flex;gap:6px;">
          <input type="text" name="q" value="{{ $q }}" class="input" placeholder="Cari nama / kota..." style="padding:7px 10px;width:180px;" />
          <button type="submit" class="btn btn-ghost btn-sm">Cari</button>
        </form>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>Musafir &amp; Identitas</th>
            <th>Kunjungan</th>
            <th>Status &amp; Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($kunjungans as $k)
            @php
              $nik = $k->profile?->nik_encrypted ?? '';
              $maskedNik = strlen($nik) >= 8 ? substr($nik, 0, 4) . '••••••••' . substr($nik, -4) : $nik;
            @endphp
            <tr>
              <td>
                <div class="t-main">{{ $k->profile?->nama_encrypted ?? '-' }}</div>
                <div class="t-sub">{{ $k->profile?->kota_asal }} · NIK {{ $maskedNik }}</div>
                <div style="display:flex;gap:6px;margin-top:5px;flex-wrap:wrap;">
                  @if ($k->foto_identitas_path)
                    <a href="{{ route('takmir.musafir.photo', ['id' => $k->id, 'type' => 'ktp']) }}" target="_blank" class="badge b-green">🪪 KTP</a>
                  @endif
                  @if ($k->foto_wajah_path)
                    <a href="{{ route('takmir.musafir.photo', ['id' => $k->id, 'type' => 'wajah']) }}" target="_blank" class="badge b-sky">🤳 Wajah</a>
                  @endif
                </div>
              </td>
              <td>
                <span class="badge {{ $k->keperluan === 'menginap' ? 'b-gold' : 'b-sky' }}">
                  {{ $k->keperluan === 'menginap' ? 'Menginap' : 'Istirahat Singkat' }}
                </span>
                <div class="t-sub" style="margin-top:4px;">Masuk: {{ $k->check_in_at?->format('d M · H:i') }} WIB</div>
                <div class="t-sub">Tujuan: {{ $k->tujuan_perjalanan }}</div>
              </td>
              <td>
                @if ($k->status === 'aktif')
                  <span class="badge b-green" style="margin-bottom:6px;">Sedang Singgah</span>
                  <form method="POST" action="{{ route('takmir.musafir.checkout', $k->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm">Check-Out</button>
                  </form>
                @else
                  <span class="badge b-gray">Selesai</span>
                  <div class="t-sub" style="margin-top:3px;">Keluar: {{ $k->check_out_at?->format('d M · H:i') }}</div>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="3" class="empty-note" style="text-align:center;padding:24px;">Belum ada data musafir.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
<script>
  const ktpFileInput = document.getElementById('ktpFileInput');
  const ktpPreview = document.getElementById('ktpPreview');
  const ktpPlaceholder = document.getElementById('ktpPlaceholder');
  const ktpCardFrame = document.getElementById('ktpCardFrame');
  const btnRunOcr = document.getElementById('btnRunOcr');
  const ocrBadge = document.getElementById('ocrBadge');
  const fotoIdentitasData = document.getElementById('fotoIdentitasData');
  const ocrRawInput = document.getElementById('ocrRawInput');

  let currentKtpDataUrl = null;

  function compressImageToDataUrl(file, maxWidth = 1000, quality = 0.82) {
    return new Promise((resolve) => {
      const reader = new FileReader();
      reader.onload = (e) => {
        const img = new Image();
        img.onload = () => {
          const scale = Math.min(1, maxWidth / img.width);
          const canvas = document.createElement('canvas');
          canvas.width = Math.round(img.width * scale);
          canvas.height = Math.round(img.height * scale);
          canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
          resolve(canvas.toDataURL('image/jpeg', quality));
        };
        img.src = e.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  function preprocessForOcr(dataUrl) {
    return new Promise((resolve) => {
      const img = new Image();
      img.onload = () => {
        const canvas = document.createElement('canvas');
        canvas.width = img.width;
        canvas.height = img.height;
        const ctx = canvas.getContext('2d');
        ctx.filter = 'grayscale(100%) contrast(155%)';
        ctx.drawImage(img, 0, 0);
        resolve(canvas.toDataURL('image/png'));
      };
      img.src = dataUrl;
    });
  }

  function parseIndonesianKtp(rawText) {
    const lines = rawText.split(/\r?\n/).map(l => l.trim()).filter(Boolean);
    const joined = lines.join('\n');

    const nikMatch = joined.replace(/[Oo]/g, '0').match(/\b(\d{16})\b/);
    if (nikMatch) document.getElementById('mNik').value = nikMatch[1];

    for (const line of lines) {
      const upper = line.toUpperCase();
      if (upper.includes('NAMA')) {
        const val = line.replace(/^.*NAMA\s*[:;.-]?\s*/i, '').trim();
        if (val.length > 2) document.getElementById('mNama').value = val;
      } else if (upper.includes('TEMPAT') || upper.includes('LAHIR')) {
        const val = line.replace(/^.*LAHIR\s*[:;.-]?\s*/i, '').trim();
        if (val.length > 3) document.getElementById('mTtl').value = val;
      } else if (upper.includes('ALAMAT')) {
        const val = line.replace(/^.*ALAMAT\s*[:;.-]?\s*/i, '').trim();
        if (val.length > 3) document.getElementById('mAlamat').value = val;
      } else if (upper.includes('KOTA ') || upper.includes('KABUPATEN ')) {
        document.getElementById('mKota').value = line.replace(/^PROVINSI\s+/i, '').trim();
      } else if (upper.includes('PEREMPUAN')) {
        document.getElementById('mJk').value = 'Perempuan';
      } else if (upper.includes('LAKI')) {
        document.getElementById('mJk').value = 'Laki-laki';
      }
    }
  }

  async function runClientSideOcr() {
    if (!currentKtpDataUrl || typeof Tesseract === 'undefined') {
      ocrBadge.textContent = 'Isi Manual (OCR Offline)';
      return;
    }
    ktpCardFrame.classList.add('scanning');
    ocrBadge.textContent = 'Memindai OCR Lokal...';
    ocrBadge.className = 'badge b-gold';
    btnRunOcr.disabled = true;

    try {
      const processed = await preprocessForOcr(currentKtpDataUrl);
      const result = await Tesseract.recognize(processed, 'ind', {
        logger: (m) => {
          if (m.status === 'recognizing text') {
            ocrBadge.textContent = 'OCR ' + Math.round(m.progress * 100) + '%';
          }
        }
      });
      const text = result.data.text || '';
      ocrRawInput.value = text;
      parseIndonesianKtp(text);
      ocrBadge.textContent = 'OCR Selesai ✓';
      ocrBadge.className = 'badge b-green';
    } catch (err) {
      ocrBadge.textContent = 'OCR Gagal — Isi Manual';
      ocrBadge.className = 'badge b-terra';
    } finally {
      ktpCardFrame.classList.remove('scanning');
      btnRunOcr.disabled = false;
    }
  }

  ktpFileInput.addEventListener('change', async (e) => {
    const file = e.target.files[0];
    if (!file) return;
    currentKtpDataUrl = await compressImageToDataUrl(file);
    fotoIdentitasData.value = currentKtpDataUrl;
    ktpPreview.src = currentKtpDataUrl;
    ktpPreview.style.display = 'block';
    ktpPlaceholder.style.display = 'none';
    btnRunOcr.disabled = false;
    runClientSideOcr();
  });

  btnRunOcr.addEventListener('click', runClientSideOcr);

  const btnStartFaceCam = document.getElementById('btnStartFaceCam');
  const faceVideo = document.getElementById('faceVideo');
  const facePreview = document.getElementById('facePreview');
  const facePlaceholder = document.getElementById('facePlaceholder');
  const faceFileInput = document.getElementById('faceFileInput');
  const fotoWajahData = document.getElementById('fotoWajahData');
  let faceStream = null;

  btnStartFaceCam.addEventListener('click', async () => {
    if (faceStream) {
      const canvas = document.createElement('canvas');
      canvas.width = faceVideo.videoWidth || 480;
      canvas.height = faceVideo.videoHeight || 360;
      canvas.getContext('2d').drawImage(faceVideo, 0, 0, canvas.width, canvas.height);
      const dataUrl = canvas.toDataURL('image/jpeg', 0.82);
      fotoWajahData.value = dataUrl;
      facePreview.src = dataUrl;
      facePreview.style.display = 'block';
      faceVideo.style.display = 'none';
      faceStream.getTracks().forEach(t => t.stop());
      faceStream = null;
      btnStartFaceCam.textContent = '🎥 Ulangi';
      return;
    }

    try {
      faceStream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
      faceVideo.srcObject = faceStream;
      faceVideo.style.display = 'block';
      facePreview.style.display = 'none';
      facePlaceholder.style.display = 'none';
      btnStartFaceCam.textContent = '📸 Jepret';
    } catch (err) {
      alert('Kamera tidak tersedia di browser ini (atau butuh HTTPS). Silakan gunakan tombol "📁 File".');
    }
  });

  faceFileInput.addEventListener('change', async (e) => {
    const file = e.target.files[0];
    if (!file) return;
    const dataUrl = await compressImageToDataUrl(file, 720, 0.82);
    fotoWajahData.value = dataUrl;
    facePreview.src = dataUrl;
    facePreview.style.display = 'block';
    facePlaceholder.style.display = 'none';
  });
</script>
@endpush
