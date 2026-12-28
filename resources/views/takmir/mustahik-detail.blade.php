@extends('layouts.takmir')

@section('title', 'Detail Penerima Manfaat')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Hifdzul 'Irdh · Audit Log Aktif</div>
      <h1 class="page-title">Detail Penerima Manfaat</h1>
      <p class="page-sub">Akses ke halaman ini otomatis tercatat di <strong>Audit Log</strong> demi menjaga amanah &amp; privasi.</p>
    </div>
    <a href="{{ route('takmir.mustahik.index') }}" class="btn btn-ghost">← Kembali ke Daftar</a>
  </div>

  <div class="dash-grid">
    <div class="card">
      <div class="card-head">
        <div class="card-title">Biodata Terenkripsi</div>
        <span class="badge {{ $mustahik->status_verifikasi === 'disetujui' ? 'b-green' : ($mustahik->status_verifikasi === 'menunggu' ? 'b-gold' : 'b-terra') }}">
          {{ strtoupper($mustahik->status_verifikasi) }}
        </span>
      </div>

      <div class="ocr-field"><span>Nama Lengkap</span><b>{{ $mustahik->nama_encrypted }}</b></div>
      <div class="ocr-field"><span>NIK / Identitas</span><b class="num">{{ $mustahik->nik_encrypted }}</b></div>
      <div class="ocr-field"><span>Kategori</span><span class="badge b-gold">{{ $kategoriList[$mustahik->kategori_asnaf] ?? ucfirst($mustahik->kategori_asnaf) }}</span></div>
      <div class="ocr-field"><span>Alamat Lengkap</span><b>{{ $mustahik->alamat_encrypted }}</b></div>
      <div class="ocr-field" style="border-bottom:0;"><span>Wilayah Agregat Publik</span><b>{{ $mustahik->wilayah_agregat }}</b></div>

      <div style="display:flex;gap:8px;margin-top:16px;padding-top:14px;border-top:1px solid var(--line);">
        @if ($mustahik->status_verifikasi !== 'disetujui')
          <form method="POST" action="{{ route('takmir.mustahik.verify', $mustahik->id) }}" style="flex:1;">
            @csrf
            <input type="hidden" name="status_verifikasi" value="disetujui" />
            <button type="submit" class="btn btn-primary" style="width:100%;">✓ Setujui Verifikasi</button>
          </form>
        @endif
        @if ($mustahik->status_verifikasi !== 'ditolak')
          <form method="POST" action="{{ route('takmir.mustahik.verify', $mustahik->id) }}">
            @csrf
            <input type="hidden" name="status_verifikasi" value="ditolak" />
            <button type="submit" class="btn btn-danger">✕ Tolak</button>
          </form>
        @endif
      </div>
    </div>

    <div class="card">
      <div class="card-head">
        <div class="card-title">Riwayat Penyaluran Zakat &amp; Santunan</div>
      </div>
      <table class="table">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Pos &amp; Kategori</th>
            <th>Keterangan</th>
            <th>Nominal</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($riwayatBantuan as $tx)
            <tr>
              <td>{{ $tx->tanggal_transaksi?->format('d M Y') }}</td>
              <td>
                <div class="t-main">{{ $tx->posDana->nama_pos ?? '-' }}</div>
                <div class="t-sub">{{ $tx->kategoriPenggunaan->nama_kategori ?? $tx->akad }}</div>
              </td>
              <td>{{ $tx->keterangan }}</td>
              <td class="num t-in">Rp {{ number_format((float) $tx->nominal_pokok, 0, ',', '.') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="empty-note" style="padding:22px;text-align:center;">
                Belum ada penyaluran individu tercatat untuk penerima manfaat ini.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
