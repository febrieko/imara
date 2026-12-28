@extends('layouts.takmir')

@section('title', 'Laporan Jumat Otomatis')

@section('content')
  <div class="page-head no-print">
    <div>
      <div class="eyebrow">Pelaporan Otomatis</div>
      <h1 class="page-title">Laporan Keuangan Pekanan (Jumat)</h1>
      <p class="page-sub">Dihasilkan otomatis dari 4 buku kas terpisah {{ $masjid->nama }} — siap cetak A4 atau simpan PDF.</p>
    </div>
    <div style="display:flex;gap:8px;">
      <a href="{{ route('takmir.dashboard') }}" class="btn btn-ghost">← Kembali</a>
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
        <div style="font-size:12.5px;color:#5a6962;">{{ $masjid->alamat }}</div>
        @if ($masjid->no_telp || $masjid->website || $masjid->no_rekening)
          <div style="font-size:11.5px;color:#7a6838;margin-top:2px;">
            {{ collect([$masjid->no_telp ? 'Telp/WA: ' . $masjid->no_telp : null, $masjid->website, $masjid->no_rekening ? ($masjid->nama_bank . ': ' . $masjid->no_rekening) : null])->filter()->implode(' · ') }}
          </div>
        @endif
      </div>
    </div>

    <div style="text-align:center;margin-bottom:18px;">
      <div class="serif" style="font-size:17px;font-weight:600;">LAPORAN POSISI KEUANGAN &amp; LAYANAN PEKANAN</div>
      <div style="font-size:12px;color:#6b7a73;">Per {{ now()->translatedFormat('l, d F Y, H:i') }} WIB</div>
    </div>

    <h4>A. Posisi Saldo per Pos Dana Syariat (Terpisah)</h4>
    @foreach ($posDanas as $pos)
      <div class="paper-row">
        <div>
          <strong>{{ $pos->nama_pos }}</strong>
          <div style="font-size:11.5px;color:#6b7a73;">{{ $pos->deskripsi_aturan }}</div>
        </div>
        <strong class="num">Rp {{ number_format((float) $pos->saldo_saat_ini, 0, ',', '.') }}</strong>
      </div>
    @endforeach

    <h4>B. Ringkasan Layanan Sosial &amp; Musafir (Agregat Hifdzul 'Irdh)</h4>
    <div class="paper-row">
      <span>Mustahik terverifikasi aktif (identitas diprivasi)</span>
      <strong>{{ $totalMustahikDisetujui }} KK</strong>
    </div>
    <div class="paper-row">
      <span>Musafir singgah &amp; menginap bulan ini (Layanan 24 Jam)</span>
      <strong>{{ $totalMusafirBulanIni }} Orang</strong>
    </div>

    <h4>C. Rekap Donasi Natura / Makanan, Minuman &amp; Bahan Masakan (Non-Tunai)</h4>
    <div style="font-size:11.5px;color:#6b7a73;margin-bottom:6px;">Tercatat terpisah dari 4 buku kas uang di atas (tidak memengaruhi saldo rupiah).</div>
    @forelse ($donasiNaturas as $dn)
      <div class="paper-row">
        <div>
          <strong>{{ $dn->nama_item }}</strong>
          <span style="font-size:11.5px;color:#6b7a73;">({{ $dn->programMasjid->nama_program ?? ucwords(str_replace('_', ' ', $dn->program)) }} · {{ $dn->nama_donatur }})</span>
        </div>
        <strong class="num">{{ rtrim(rtrim(number_format($dn->jumlah, 2, ',', '.'), '0'), ',') }} {{ $dn->satuan }}</strong>
      </div>
    @empty
      <div style="font-size:12.5px;color:#6b7a73;">Belum ada donasi natura tercatat bulan ini.</div>
    @endforelse

    <div class="sign">
      <div>Mengetahui,<br/><strong>Ketua Takmir</strong><div class="sp"></div><strong>H. Abdullah Syukur</strong></div>
      <div>{{ $masjid->kota ?? 'Kota Malang' }}, {{ now()->translatedFormat('d F Y') }}<br/><strong>Bendahara Masjid</strong><div class="sp"></div><strong>H. Slamet Raharjo</strong></div>
    </div>
  </div>
@endsection
