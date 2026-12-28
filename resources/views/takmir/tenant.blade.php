@extends('layouts.takmir')

@section('title', 'Kelola Tenant Masjid (Multi-Tenant)')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Superadmin · Multi-Tenant</div>
      <h1 class="page-title">Kelola Tenant Masjid</h1>
      <p class="page-sub">
        Tambah masjid baru langsung dari web—sistem otomatis membuatkan <strong>Kode Tenant</strong>, <strong>4 Pos Dana Syariat</strong>, <strong>Display TV</strong>, dan <strong>Akun Admin Takmir</strong> pertama.
      </p>
    </div>
  </div>

  <div class="dash-grid">
    <!-- Daftar Masjid Terdaftar -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">Daftar Masjid Terdaftar</div>
          <div class="card-sub">{{ $tenants->count() }} masjid aktif di sistem IMARA</div>
        </div>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>Kode &amp; Nama Masjid</th>
            <th>Display TV</th>
            <th>Statistik</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($tenants as $t)
            <tr>
              <td>
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                  <span class="badge b-gold">{{ $t->kode_masjid }}</span>
                  @if ($t->id === $masjid->id)
                    <span class="badge b-green">● Sedang Dikelola</span>
                  @endif
                </div>
                <div class="t-main" style="margin-top:4px;">{{ $t->nama }}</div>
                <div class="t-sub">{{ $t->kota }} · {{ $t->alamat }}</div>
              </td>
              <td>
                <a href="{{ route('display.tv', ['slug' => $t->slug]) }}" target="_blank" class="badge b-sky">
                  📺 /display/{{ $t->slug }}
                </a>
              </td>
              <td>
                <div class="t-main num">{{ $t->users_count }} Akun</div>
                <div class="t-sub num">{{ $t->transaksis_count }} Transaksi</div>
              </td>
              <td>
                @if ($t->id !== $masjid->id)
                  <form method="POST" action="{{ route('takmir.tenant.switch', $t->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">🔄 Kelola Masjid Ini</button>
                  </form>
                @else
                  <a href="{{ route('takmir.identitas.index') }}" class="btn btn-ghost btn-sm">⚙️ Profil</a>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Form Tambah Masjid (Tenant) Baru -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">+ Daftarkan Masjid Baru</div>
          <div class="card-sub">Otomatis isolasi data per masjid</div>
        </div>
      </div>

      <form method="POST" action="{{ route('takmir.tenant.store') }}">
        @csrf
        <div class="field">
          <label class="label">Nama Resmi Masjid *</label>
          <input type="text" name="nama" class="input" placeholder="Masjid Agung Baiturrahman" required />
        </div>
        <div class="grid-2">
          <div class="field">
            <label class="label">Kota / Kabupaten *</label>
            <input type="text" name="kota" class="input" placeholder="Kota Malang" required />
          </div>
          <div class="field">
            <label class="label">No. Telp / WA Takmir</label>
            <input type="text" name="no_telp" class="input" placeholder="0812xxxxxxxx" />
          </div>
        </div>
        <div class="field">
          <label class="label">Alamat Lengkap *</label>
          <input type="text" name="alamat" class="input" placeholder="Jl. Merdeka Timur No. 1" required />
        </div>

        <label style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:700;margin-bottom:14px;cursor:pointer;">
          <input type="checkbox" name="fitur_musafir_24j" value="1" checked />
          Aktifkan Layanan Ramah Musafir 24 Jam
        </label>

        <div class="divider"></div>
        <div style="font-size:12.5px;font-weight:800;color:var(--emerald);margin-bottom:10px;">
          Akun Admin Takmir Pertama (Untuk Masjid Ini)
        </div>

        <div class="field">
          <label class="label">Nama Ketua / Admin Takmir *</label>
          <input type="text" name="admin_name" class="input" placeholder="H. Ahmad Syafi'i" required />
        </div>
        <div class="field">
          <label class="label">Email Login Admin *</label>
          <input type="email" name="admin_email" class="input" placeholder="admin@masjidbaru.com" required />
        </div>
        <div class="field">
          <label class="label">Kata Sandi Awal (Min. 8 Karakter) *</label>
          <input type="password" name="admin_password" class="input" minlength="8" placeholder="Minimal 8 karakter..." required />
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">✓ Buat Tenant Masjid Baru</button>
      </form>
    </div>
  </div>
@endsection
