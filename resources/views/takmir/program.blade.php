@extends('layouts.takmir')

@section('title', 'Program Masjid Dinamis')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Manajemen Program</div>
      <h1 class="page-title">Program Masjid Dinamis</h1>
      <p class="page-sub">
        Program yang sudah memiliki transaksi terkunci dari penghapusan agar keutuhan laporan tetap terjaga—hanya bisa diganti nama atau dinonaktifkan.
      </p>
    </div>
    <a href="{{ route('takmir.natura.index') }}" class="btn btn-ghost">🍱 Ke Donasi Natura →</a>
  </div>

  <div class="dash-grid">
    <!-- Daftar Program Masjid -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">Daftar Program Masjid</div>
          <div class="card-sub">{{ $programs->count() }} program terdaftar</div>
        </div>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>Program Masjid</th>
            <th>Riwayat Transaksi</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($programs as $p)
            @php
              $totalTx = (int) $p->donasi_naturas_count + (int) $p->transaksis_count;
            @endphp
            <tr>
              <td>
                <div class="t-main">{{ $p->nama_program }}</div>
                @if ($p->deskripsi)
                  <div class="t-sub">{{ $p->deskripsi }}</div>
                @endif
              </td>
              <td>
                @if ($totalTx > 0)
                  <span class="badge b-gold">🔒 {{ $totalTx }} Transaksi</span>
                @else
                  <span class="badge b-gray">0 Transaksi</span>
                @endif
              </td>
              <td>
                <span class="badge {{ $p->is_active ? 'b-green' : 'b-terra' }}">
                  {{ $p->is_active ? '✓ Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                  <button type="button" class="btn btn-ghost btn-sm" onclick="openEditProgram({{ $p->id }}, @js($p->nama_program), @js($p->deskripsi ?? ''))">
                    ✏️ Edit
                  </button>
                  <form method="POST" action="{{ route('takmir.program.toggle', $p->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm">{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                  </form>
                  @if ($totalTx === 0)
                    <form method="POST" action="{{ route('takmir.program.destroy', $p->id) }}" onsubmit="return confirm('Hapus program {{ addslashes($p->nama_program) }}?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="empty-note" style="text-align:center;padding:20px;">Belum ada program masjid.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Form Tambah Program Baru -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">+ Tambah Program Baru</div>
          <div class="card-sub">Otomatis muncul di Donasi Natura</div>
        </div>
      </div>

      <form method="POST" action="{{ route('takmir.program.store') }}">
        @csrf
        <div class="field">
          <label class="label" for="namaProgram">Nama Program Masjid *</label>
          <input type="text" name="nama_program" id="namaProgram" class="input" placeholder="Jumat Berkah / Tebar Qurban" required />
        </div>
        <div class="field">
          <label class="label" for="deskProgram">Deskripsi Singkat</label>
          <input type="text" name="deskripsi" id="deskProgram" class="input" placeholder="Penyediaan makan siang gratis hari Jumat" />
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">✓ Simpan Program Masjid</button>
      </form>
    </div>
  </div>

  <!-- Modal Edit Nama / Deskripsi Program -->
  <div class="modal-bg" id="modalEditProgram" role="dialog" aria-modal="true">
    <div class="modal-box" style="max-width:460px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <h3 class="serif" style="font-size:20px;font-weight:600;">Edit Program Masjid</h3>
        <button type="button" class="icon-btn" onclick="document.getElementById('modalEditProgram').classList.remove('open')">✕</button>
      </div>
      <form method="POST" id="editProgramForm">
        @csrf
        @method('PUT')
        <div class="field">
          <label class="label">Nama Program *</label>
          <input type="text" name="nama_program" id="editNamaProgram" class="input" required />
        </div>
        <div class="field">
          <label class="label">Deskripsi Singkat</label>
          <input type="text" name="deskripsi" id="editDeskProgram" class="input" />
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">✓ Simpan Perubahan</button>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const baseUpdateUrl = @json(url('/takmir/program'));
  function openEditProgram(id, nama, desk) {
    document.getElementById('editProgramForm').action = `${baseUpdateUrl}/${id}`;
    document.getElementById('editNamaProgram').value = nama;
    document.getElementById('editDeskProgram').value = desk;
    document.getElementById('modalEditProgram').classList.add('open');
  }
</script>
@endpush
