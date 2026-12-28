@extends('layouts.takmir')

@section('title', 'Master Kategori & Jenis Pengeluaran')

@push('styles')
<style>
  .field-row { display:grid; grid-template-columns:1.4fr 1fr auto auto; gap:6px; align-items:center; margin-bottom:8px; }
</style>
@endpush

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Pengaturan Pengeluaran</div>
      <h1 class="page-title">Kategori &amp; Field Detail Dinamis</h1>
      <p class="page-sub">
        Ketua Takmir menentukan jenis pengeluaran dan kolom detail wajib (contoh: Listrik → Nomor Pelanggan &amp; Bulan Tagihan) sebelum dipilih pada menu Catat Transaksi.
      </p>
    </div>
    <a href="{{ route('takmir.dashboard') }}" class="btn btn-ghost">← Kembali</a>
  </div>

  <div class="dash-grid">
    <!-- Daftar Kategori Aktif -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">Daftar Kategori &amp; Field Detail</div>
          <div class="card-sub">{{ $kategoris->count() }} kategori terkonfigurasi</div>
        </div>
        <form method="GET" action="{{ route('takmir.kategori.index') }}">
          <select name="pos" class="input" style="width:auto;padding:7px 11px;font-size:12.5px;" onchange="this.form.submit()">
            <option value="all">Semua Pos Dana</option>
            @foreach ($posDanas as $p)
              <option value="{{ $p->id }}" {{ (string) $selectedPos === (string) $p->id ? 'selected' : '' }}>{{ $p->nama_pos }}</option>
            @endforeach
          </select>
        </form>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>Pos &amp; Jenis</th>
            <th>Kategori &amp; Kolom Wajib</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($kategoris as $kat)
            <tr>
              <td>
                <div class="t-main">{{ $kat->posDana->nama_pos ?? '-' }}</div>
                <span class="badge b-gray" style="margin-top:3px;">{{ $kat->jenis_pengeluaran }}</span>
              </td>
              <td>
                <div class="t-main">{{ $kat->nama_kategori }}</div>
                @if (!empty($kat->field_schema_json))
                  <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:5px;">
                    @foreach ($kat->field_schema_json as $f)
                      <span class="badge b-green">{{ $f['label'] }}{{ !empty($f['required']) ? '*' : '' }}</span>
                    @endforeach
                  </div>
                @else
                  <div class="t-sub">Tanpa kolom tambahan khusus</div>
                @endif
              </td>
              <td>
                <form method="POST" action="{{ route('takmir.kategori.toggle', $kat->id) }}">
                  @csrf
                  <button type="submit" class="btn btn-ghost btn-sm">
                    {{ $kat->is_active ? '✓ Aktif' : 'Nonaktif' }}
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Form Tambah Skema Kategori -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">+ Tambah Skema Kategori</div>
          <div class="card-sub">Atur pos dana, jenis, dan kolom wajib</div>
        </div>
      </div>

      <form method="POST" action="{{ route('takmir.kategori.master.store') }}">
        @csrf
        <div class="field">
          <label class="label">Pos Dana Syariat *</label>
          <select name="pos_dana_id" class="input" required>
            @foreach ($posDanas as $p)
              <option value="{{ $p->id }}">{{ $p->nama_pos }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label class="label">Jenis / Kelompok Pengeluaran *</label>
          <input type="text" name="jenis_pengeluaran" class="input" list="jenisPreset" placeholder="Utilitas / Tagihan Rutin" required />
          <datalist id="jenisPreset">
            <option value="Utilitas / Tagihan Rutin">
            <option value="SDM & Honor">
            <option value="Aset & Pemeliharaan">
            <option value="Layanan Jamaah & Musafir">
            <option value="Penyaluran Zakat 8 Asnaf">
            <option value="Santunan Yatim & Sosial">
          </datalist>
        </div>

        <div class="field">
          <label class="label">Nama Kategori Pengeluaran *</label>
          <input type="text" name="nama_kategori" class="input" placeholder="Listrik PLN / Air PDAM / Internet WiFi" required />
        </div>

        <div style="background:var(--surface);border:1.5px solid var(--line);border-radius:var(--r-md);padding:14px;margin-bottom:14px;">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
            <span style="font-size:12.5px;font-weight:800;color:var(--emerald);">Kolom Detail Dinamis</span>
            <button type="button" class="btn btn-ghost btn-sm" id="btnAddFieldRow">+ Tambah Field</button>
          </div>
          <div id="fieldBuilderWrap">
            <div class="field-row">
              <input type="text" name="field_labels[]" class="input" style="padding:8px 10px;font-size:12.5px;" value="Nomor Pelanggan" />
              <select name="field_types[]" class="input" style="padding:8px 8px;font-size:12.5px;">
                <option value="text">Teks</option>
                <option value="month">Bulan</option>
                <option value="date">Tanggal</option>
                <option value="number">Angka</option>
              </select>
              <select name="field_required[]" class="input" style="padding:8px 6px;font-size:12px;">
                <option value="1">Wajib</option>
                <option value="0">Opsional</option>
              </select>
              <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">✕</button>
            </div>
            <div class="field-row">
              <input type="text" name="field_labels[]" class="input" style="padding:8px 10px;font-size:12.5px;" value="Bulan Tagihan" />
              <select name="field_types[]" class="input" style="padding:8px 8px;font-size:12.5px;">
                <option value="text">Teks</option>
                <option value="month" selected>Bulan</option>
                <option value="date">Tanggal</option>
                <option value="number">Angka</option>
              </select>
              <select name="field_required[]" class="input" style="padding:8px 6px;font-size:12px;">
                <option value="1">Wajib</option>
                <option value="0">Opsional</option>
              </select>
              <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">✕</button>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;">✓ Simpan Kategori &amp; Skema Field</button>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.getElementById('btnAddFieldRow').addEventListener('click', () => {
    const wrap = document.getElementById('fieldBuilderWrap');
    const row = document.createElement('div');
    row.className = 'field-row';
    row.innerHTML = `
      <input type="text" name="field_labels[]" class="input" style="padding:8px 10px;font-size:12.5px;" placeholder="Nama Field Detail..." />
      <select name="field_types[]" class="input" style="padding:8px 8px;font-size:12.5px;">
        <option value="text">Teks</option>
        <option value="month">Bulan</option>
        <option value="date">Tanggal</option>
        <option value="number">Angka</option>
      </select>
      <select name="field_required[]" class="input" style="padding:8px 6px;font-size:12px;">
        <option value="1">Wajib</option>
        <option value="0">Opsional</option>
      </select>
      <button type="button" class="btn btn-ghost btn-sm" onclick="this.parentElement.remove()">✕</button>
    `;
    wrap.appendChild(row);
  });
</script>
@endpush
