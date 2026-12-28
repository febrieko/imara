@extends('layouts.takmir')

@section('title', 'Data Penerima Manfaat (Mustahik & Yatim)')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Hifdzul 'Irdh · AES-256</div>
      <h1 class="page-title">Penerima Manfaat (Mustahik &amp; Yatim)</h1>
      <p class="page-sub">
        Identitas pribadi dienkripsi <strong>AES-256</strong> · Hanya dapat diakses pengurus takmir berwenang &amp; tercatat di Audit Log.
      </p>
    </div>
    <button type="button" class="btn btn-primary" onclick="document.getElementById('modalAddMustahik').classList.add('open')">
      + Tambah Penerima Manfaat
    </button>
  </div>

  <!-- 4 KPI Cards -->
  <div class="funds">
    <div class="fund">
      <div class="fund-ico" style="background:var(--mint);color:var(--emerald);">🛡️</div>
      <div class="fund-name">Total Terdaftar</div>
      <div class="fund-val num">{{ $stats['total'] }} KK/Org</div>
    </div>
    <div class="fund">
      <div class="fund-ico" style="background:var(--mint);color:var(--jade);">✓</div>
      <div class="fund-name">Disetujui (Aktif)</div>
      <div class="fund-val num">{{ $stats['disetujui'] }}</div>
    </div>
    <div class="fund">
      <div class="fund-ico" style="background:var(--gold-soft);color:#8a6a14;">⏳</div>
      <div class="fund-name">Menunggu Verifikasi</div>
      <div class="fund-val num">{{ $stats['menunggu'] }}</div>
    </div>
    <div class="fund">
      <div class="fund-ico" style="background:var(--plum-soft);color:var(--plum);">🤝</div>
      <div class="fund-name">Yatim &amp; Sosial</div>
      <div class="fund-val num">{{ $stats['yatim'] }}</div>
    </div>
  </div>

  <div class="card">
    <form method="GET" action="{{ route('takmir.mustahik.index') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:space-between;margin-bottom:16px;">
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <select name="status" class="input" style="width:auto;padding:8px 12px;" onchange="this.form.submit()">
          <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
          <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu Verifikasi</option>
          <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
          <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>

        <select name="kategori" class="input" style="width:auto;padding:8px 12px;" onchange="this.form.submit()">
          <option value="semua">Semua Kategori (Asnaf &amp; Yatim)</option>
          @foreach ($kategoriList as $k => $lbl)
            <option value="{{ $k }}" {{ $kategori === $k ? 'selected' : '' }}>{{ $lbl }}</option>
          @endforeach
        </select>
      </div>

      <div style="display:flex;gap:6px;">
        <input type="text" name="q" value="{{ $q }}" class="input" style="width:220px;padding:8px 12px;" placeholder="Cari nama / wilayah RW..." />
        <button type="submit" class="btn btn-ghost">Cari</button>
      </div>
    </form>

    <table class="table">
      <thead>
        <tr>
          <th>Penerima (Privat)</th>
          <th>Kategori</th>
          <th>Wilayah Agregat</th>
          <th>Riwayat Bantuan</th>
          <th>Status &amp; Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($mustahiks as $m)
          @php
            $nik = $m->nik_encrypted ?? '';
            $maskedNik = strlen($nik) >= 8 ? substr($nik, 0, 4) . '••••••••' . substr($nik, -4) : $nik;
            $bantuan = $bantuanCounts[$m->id] ?? null;
          @endphp
          <tr>
            <td>
              <div class="t-main">{{ $m->nama_encrypted }}</div>
              <div class="t-sub">NIK {{ $maskedNik }} · {{ $m->alamat_encrypted }}</div>
            </td>
            <td>
              <span class="badge {{ $m->kategori_asnaf === 'yatim_sosial' ? 'b-plum' : 'b-gold' }}">
                {{ $kategoriList[$m->kategori_asnaf] ?? ucfirst($m->kategori_asnaf) }}
              </span>
            </td>
            <td><strong>{{ $m->wilayah_agregat }}</strong></td>
            <td>
              @if ($bantuan)
                <div class="t-main" style="color:var(--jade);">{{ $bantuan->jml }}x Diterima</div>
                <div class="t-sub num">Total Rp {{ number_format((float) $bantuan->total_nominal, 0, ',', '.') }}</div>
              @else
                <span class="empty-note">Belum tercatat</span>
              @endif
            </td>
            <td>
              <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                @if ($m->status_verifikasi === 'disetujui')
                  <span class="badge b-green">✓ Disetujui</span>
                @elseif ($m->status_verifikasi === 'menunggu')
                  <span class="badge b-gold">⏳ Menunggu</span>
                  <form method="POST" action="{{ route('takmir.mustahik.verify', $m->id) }}">
                    @csrf
                    <input type="hidden" name="status_verifikasi" value="disetujui" />
                    <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                  </form>
                @else
                  <span class="badge b-terra">✕ Ditolak</span>
                @endif

                <a href="{{ route('takmir.mustahik.show', $m->id) }}" class="btn btn-ghost btn-sm">Detail &amp; Riwayat</a>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="empty-note" style="text-align:center;padding:24px;">Belum ada data penerima manfaat sesuai filter.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <!-- Modal Tambah Penerima Manfaat -->
  <div class="modal-bg" id="modalAddMustahik" role="dialog" aria-modal="true">
    <div class="modal-box">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <div>
          <h3 class="serif" style="font-size:20px;font-weight:600;">Tambah Penerima Manfaat</h3>
          <div class="empty-note">Otomatis muncul pada pilihan Kas Keluar Dana Zakat &amp; Sosial</div>
        </div>
        <button type="button" class="icon-btn" onclick="document.getElementById('modalAddMustahik').classList.remove('open')">✕</button>
      </div>

      <form method="POST" action="{{ route('takmir.mustahik.store') }}">
        @csrf
        <div class="grid-2">
          <div class="field">
            <label class="label">NIK / No. Identitas *</label>
            <input type="text" name="nik" class="input" placeholder="16 digit NIK..." required />
          </div>
          <div class="field">
            <label class="label">Nama Lengkap *</label>
            <input type="text" name="nama" class="input" placeholder="Nama penerima..." required />
          </div>
        </div>

        <div class="field">
          <label class="label">Alamat Lengkap (Privat / Terenkripsi) *</label>
          <input type="text" name="alamat" class="input" placeholder="Jl. Gadang Gang ... RT/RW ..." required />
        </div>

        <div class="grid-2">
          <div class="field">
            <label class="label">Wilayah Agregat Publik *</label>
            <input type="text" name="wilayah_agregat" class="input" placeholder="RW 03 Gadang" required />
          </div>
          <div class="field">
            <label class="label">Kategori (8 Asnaf / Yatim) *</label>
            <select name="kategori_asnaf" class="input" required>
              @foreach ($kategoriList as $k => $lbl)
                <option value="{{ $k }}">{{ $lbl }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="field">
          <label class="label">Status Verifikasi</label>
          <select name="status_verifikasi" class="input" required>
            <option value="disetujui">Langsung Disetujui (Terverifikasi Takmir)</option>
            <option value="menunggu">Menunggu Verifikasi</option>
          </select>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">
          ✓ Simpan Data Penerima Manfaat (Enkripsi AES-256)
        </button>
      </form>
    </div>
  </div>
@endsection
