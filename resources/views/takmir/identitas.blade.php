@extends('layouts.takmir')

@section('title', 'Pengaturan Identitas Masjid')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Multi-Tenant Profil</div>
      <h1 class="page-title">Identitas &amp; Profil Masjid</h1>
      <p class="page-sub">
        Logo, alamat, rekening syariah, dan teks berjalan Display TV terpusat di satu halaman—otomatis sinkron ke Laporan Jumat &amp; Halaman Login.
      </p>
    </div>
    <a href="{{ route('display.tv', ['slug' => $masjid->slug]) }}" target="_blank" class="btn btn-ghost">📺 Pratinjau Display TV →</a>
  </div>

  <form method="POST" action="{{ route('takmir.identitas.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="logo_data" id="logoDataInput" />
    <input type="hidden" name="qris_data" id="qrisDataInput" />

    <div class="dash-grid">
      <div style="display:flex;flex-direction:column;gap:18px;">
        <div class="card">
          <div class="card-head"><div class="card-title">1. Identitas Umum &amp; Lokasi</div></div>

          <div class="grid-2">
            <div class="field">
              <label class="label">Kode Tenant (Otomatis)</label>
              <input type="text" class="input" value="{{ $masjid->kode_masjid }} ({{ $masjid->slug }})" disabled />
            </div>
            <div class="field">
              <label class="label" for="namaMasjid">Nama Resmi Masjid *</label>
              <input type="text" name="nama" id="namaMasjid" class="input" value="{{ old('nama', $masjid->nama) }}" required />
            </div>
          </div>

          <div class="field">
            <label class="label" for="alamatMasjid">Alamat Lengkap *</label>
            <input type="text" name="alamat" id="alamatMasjid" class="input" value="{{ old('alamat', $masjid->alamat) }}" required />
          </div>

          <div class="grid-2">
            <div class="field">
              <label class="label" for="kotaMasjid">Kota / Kabupaten *</label>
              <input type="text" name="kota" id="kotaMasjid" class="input" value="{{ old('kota', $masjid->kota) }}" required />
            </div>
            <div class="field">
              <label class="label" for="telpMasjid">No. Telepon / WhatsApp</label>
              <input type="text" name="no_telp" id="telpMasjid" class="input" value="{{ old('no_telp', $masjid->no_telp) }}" placeholder="0812xxxxxxxx" />
            </div>
          </div>

          <div class="grid-2">
            <div class="field">
              <label class="label" for="emailMasjid">Email Resmi Masjid</label>
              <input type="email" name="email" id="emailMasjid" class="input" value="{{ old('email', $masjid->email) }}" placeholder="info@masjidalfalahgadang.com" />
            </div>
            <div class="field">
              <label class="label" for="webMasjid">Website Masjid</label>
              <input type="text" name="website" id="webMasjid" class="input" value="{{ old('website', $masjid->website) }}" placeholder="https://www.masjidalfalahgadang.com" />
            </div>
          </div>

          <div class="grid-2">
            <div class="field">
              <label class="label" for="latMasjid">Latitude (Jadwal Sholat)</label>
              <input type="number" step="0.0000001" name="latitude" id="latMasjid" class="input num" value="{{ old('latitude', $masjid->latitude) }}" />
            </div>
            <div class="field">
              <label class="label" for="lngMasjid">Longitude (Jadwal Sholat)</label>
              <input type="number" step="0.0000001" name="longitude" id="lngMasjid" class="input num" value="{{ old('longitude', $masjid->longitude) }}" />
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-head"><div class="card-title">2. Rekening Resmi &amp; Display TV</div></div>

          <div class="grid-2">
            <div class="field">
              <label class="label" for="namaBank">Nama Bank Syariah</label>
              <input type="text" name="nama_bank" id="namaBank" class="input" value="{{ old('nama_bank', $masjid->nama_bank) }}" placeholder="Bank Syariah Indonesia (BSI)" />
            </div>
            <div class="field">
              <label class="label" for="noRek">Nomor Rekening</label>
              <input type="text" name="no_rekening" id="noRek" class="input num" value="{{ old('no_rekening', $masjid->no_rekening) }}" placeholder="7123456789" />
            </div>
          </div>

          <div class="grid-2">
            <div class="field">
              <label class="label" for="anRek">Atas Nama Rekening</label>
              <input type="text" name="atas_nama_rekening" id="anRek" class="input" value="{{ old('atas_nama_rekening', $masjid->atas_nama_rekening) }}" placeholder="Takmir Masjid Al Falah Gadang" />
            </div>
            <div class="field">
              <label class="label" for="koreksiHijriah">Koreksi Hijriah (Display TV)</label>
              <select name="koreksi_hijriah" id="koreksiHijriah" class="input">
                <option value="-1" {{ ($displayConfig?->koreksi_hijriah ?? 0) == -1 ? 'selected' : '' }}>-1 Hari</option>
                <option value="0" {{ ($displayConfig?->koreksi_hijriah ?? 0) == 0 ? 'selected' : '' }}>±0 Hari (Standar)</option>
                <option value="1" {{ ($displayConfig?->koreksi_hijriah ?? 0) == 1 ? 'selected' : '' }}>+1 Hari</option>
              </select>
            </div>
          </div>

          <div class="field">
            <label class="label" for="runningText">Running Text Display TV</label>
            <input type="text" name="running_text" id="runningText" class="input" value="{{ old('running_text', $displayConfig?->running_text) }}" />
          </div>

          <label style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:700;cursor:pointer;">
            <input type="checkbox" name="fitur_musafir_24j" value="1" {{ $masjid->fitur_musafir_24j ? 'checked' : '' }} />
            Aktifkan Program Masjid Ramah Musafir 24 Jam
          </label>
        </div>
      </div>

      <div style="display:flex;flex-direction:column;gap:18px;">
        <div class="card" style="text-align:center;">
          <div class="card-title" style="margin-bottom:14px;">Logo &amp; QRIS Masjid</div>

          @if ($masjid->logo_path)
            <img src="{{ asset($masjid->logo_path) }}" id="logoPreview" style="width:82px;height:90px;object-fit:cover;border-radius:41px 41px 16px 16px;margin:0 auto 12px;display:block;border:2px solid var(--line);" alt="Logo Masjid" />
          @else
            <img id="logoPreview" style="display:none;width:82px;height:90px;object-fit:cover;border-radius:41px 41px 16px 16px;margin:0 auto 12px;" alt="Logo Masjid" />
            <div id="logoPlaceholder" class="brand-mark" style="width:82px;height:90px;font-size:40px;margin:0 auto 12px;border-radius:41px 41px 16px 16px;">ف</div>
          @endif

          <input type="file" name="logo_file" id="logoFileInput" accept="image/*" style="display:none;" />
          <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('logoFileInput').click()">🖼️ Unggah Logo Baru</button>
          <div class="empty-note" style="margin-top:6px;">Otomatis dikompres · Disimpan di <code>public/uploads/masjid/</code></div>

          <div class="divider"></div>

          @if ($masjid->qris_image_path)
            <img src="{{ asset($masjid->qris_image_path) }}" id="qrisPreview" style="max-height:150px;margin:0 auto 10px;display:block;border-radius:12px;" alt="QRIS Masjid" />
          @else
            <img id="qrisPreview" style="display:none;max-height:150px;margin:0 auto 10px;border-radius:12px;" alt="QRIS Masjid" />
            <div id="qrisPlaceholder" style="width:110px;height:110px;margin:0 auto 10px;border-radius:12px;border:5px solid #fff;box-shadow:var(--sh-1);background:repeating-conic-gradient(var(--ink) 0% 25%,#fff 0% 50%) 50%/16px 16px;"></div>
          @endif

          <input type="file" name="qris_file" id="qrisFileInput" accept="image/*" style="display:none;" />
          <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('qrisFileInput').click()">📱 Unggah Gambar QRIS</button>
        </div>

        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">✓ Simpan Identitas Masjid</button>
      </div>
    </div>
  </form>
@endsection

@push('scripts')
<script>
  function setupCompressedImage(fileInputId, hiddenInputId, previewId, placeholderId, maxWidth = 720) {
    const fileInput = document.getElementById(fileInputId);
    const hiddenInput = document.getElementById(hiddenInputId);
    const preview = document.getElementById(previewId);
    const placeholder = document.getElementById(placeholderId);

    fileInput.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        const img = new Image();
        img.onload = () => {
          const scale = Math.min(1, maxWidth / img.width);
          const canvas = document.createElement('canvas');
          canvas.width = Math.round(img.width * scale);
          canvas.height = Math.round(img.height * scale);
          canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
          const isPng = file.type === 'image/png';
          const dataUrl = canvas.toDataURL(isPng ? 'image/png' : 'image/jpeg', 0.85);
          hiddenInput.value = dataUrl;
          preview.src = dataUrl;
          preview.style.display = 'block';
          if (placeholder) placeholder.style.display = 'none';
        };
        img.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  }

  setupCompressedImage('logoFileInput', 'logoDataInput', 'logoPreview', 'logoPlaceholder', 512);
  setupCompressedImage('qrisFileInput', 'qrisDataInput', 'qrisPreview', 'qrisPlaceholder', 800);
</script>
@endpush
