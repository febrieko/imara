@extends('layouts.takmir')

@section('title', 'Laporan Layanan Musafir 24 Jam')

@section('content')
  <div class="page-head no-print">
    <div>
      <div class="eyebrow">Arsip &amp; Pelaporan</div>
      <h1 class="page-title">Laporan Layanan Musafir 24 Jam</h1>
      <p class="page-sub">
        Mode: <strong>{{ $mode === 'detail' ? 'Detail Resmi / Keamanan (Teraudit)' : 'Agregat Publik (Tanpa Data Pribadi)' }}</strong>
      </p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="{{ route('takmir.musafir.index') }}" class="btn btn-ghost">← Kembali</a>
      @if ($mode === 'detail')
        <a href="{{ route('takmir.musafir.laporan', ['mode' => 'agregat']) }}" class="btn btn-ghost">Ubah ke Agregat Publik</a>
      @else
        <a href="{{ route('takmir.musafir.laporan', ['mode' => 'detail']) }}" class="btn btn-ghost">🔐 Buka Detail Resmi</a>
      @endif
      <button type="button" class="btn btn-gold" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
    </div>
  </div>

  <div class="paper">
    <div class="kop">
      @if ($masjid->logo_path)
        <div class="kop-logo" style="padding:3px;overflow:hidden;">
          <img src="{{ asset($masjid->logo_path) }}" alt="Logo {{ $masjid->nama }}" style="width:100%;height:100%;object-fit:cover;border-radius:28px 28px 9px 9px;background:#fff;" />
        </div>
      @else
        <div class="kop-logo">ف</div>
      @endif
      <div>
        <div class="serif" style="font-size:21px;font-weight:600;color:#0b2a22;">{{ strtoupper($masjid->nama) }}</div>
        <div style="font-size:12.5px;color:#5a6962;">Laporan Program Masjid Ramah Musafir 24 Jam · Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
      </div>
    </div>

    <h4>A. Ringkasan Kunjungan Musafir</h4>
    <div class="paper-row"><span>Total Musafir Tercatat</span><strong class="num">{{ $kunjungans->count() }} Orang</strong></div>
    <div class="paper-row"><span>Menginap (Bermalam)</span><strong class="num">{{ $kunjungans->where('keperluan', 'menginap')->count() }} Orang</strong></div>
    <div class="paper-row"><span>Istirahat Singkat &amp; Ibadah</span><strong class="num">{{ $kunjungans->where('keperluan', 'istirahat_singkat')->count() }} Orang</strong></div>

    <h4>B. Sebaran Daerah Asal (Agregat)</h4>
    <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
      @foreach ($kotaCounts as $kota => $jml)
        <span class="badge b-green">{{ $kota }}: {{ $jml }}</span>
      @endforeach
    </div>

    @if ($mode === 'detail')
      <h4 style="color:#c0603a;">C. Daftar Detail Musafir (Rahasia — Khusus Takmir &amp; Keamanan)</h4>
      <table class="table">
        <thead>
          <tr>
            <th>Nama Lengkap</th>
            <th>NIK</th>
            <th>Kota Asal</th>
            <th>Keperluan &amp; Tujuan</th>
            <th>Waktu</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($kunjungans as $k)
            <tr>
              <td class="t-main">{{ $k->profile?->nama_encrypted }}</td>
              <td class="num">{{ $k->profile?->nik_encrypted }}</td>
              <td>{{ $k->profile?->kota_asal }}</td>
              <td>{{ $k->keperluan }} → {{ $k->tujuan_perjalanan }}</td>
              <td>{{ $k->check_in_at?->format('d/m/Y H:i') }} — {{ $k->check_out_at?->format('d/m/Y H:i') ?? 'Aktif' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <div style="margin-top:16px;padding:12px 14px;border-radius:10px;background:#eef8f2;border:1px solid #d9efe4;font-size:12.5px;color:#0f5132;">
        🛡️ <strong>Prinsip Hifdzul 'Irdh:</strong> Laporan agregat ini aman dibagikan ke donatur atau website karena tidak menampilkan NIK, nama, alamat, maupun foto pribadi musafir.
      </div>
    @endif
  </div>
@endsection
