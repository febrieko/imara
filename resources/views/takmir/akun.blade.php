@extends('layouts.takmir')

@section('title', 'Manajemen Akun Pengguna')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Keamanan Akses</div>
      <h1 class="page-title">Akun Pengguna &amp; Peran</h1>
      <p class="page-sub">
        Kelola akun login pengurus, petugas 24 jam, dan khatib. Ganti kata sandi default sebelum aplikasi digunakan secara online.
      </p>
    </div>
  </div>

  <div class="dash-grid">
    <!-- Daftar Akun Pengguna -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">Daftar Akun Pengguna</div>
          <div class="card-sub">{{ $users->count() }} akun terdaftar</div>
        </div>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>Pengguna</th>
            <th>Peran</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($users as $u)
            @php
              $initials = collect(explode(' ', $u->name))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
              $avClass = $u->role === 'takmir' ? 'gold' : ($u->role === 'khatib' ? 'sky' : '');
            @endphp
            <tr>
              <td>
                <div style="display:flex;align-items:center;gap:10px;">
                  <div class="avatar {{ $avClass }}">{{ $initials ?: 'U' }}</div>
                  <div>
                    <div class="t-main">
                      {{ $u->name }}
                      @if ($u->id === auth()->id())
                        <span class="badge b-green">Anda</span>
                      @endif
                    </div>
                    <div class="t-sub">{{ $u->email }} · {{ $u->no_hp ?? '-' }}</div>
                  </div>
                </div>
              </td>
              <td>
                <form method="POST" action="{{ route('takmir.akun.role', $u->id) }}">
                  @csrf
                  <select name="role" class="input" style="padding:6px 10px;font-size:12px;width:auto;" onchange="this.form.submit()" {{ $u->id === auth()->id() ? 'disabled' : '' }}>
                    @foreach ($roles as $r => $lbl)
                      <option value="{{ $r }}" {{ $u->role === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                    @endforeach
                  </select>
                </form>
              </td>
              <td>
                <span class="badge {{ $u->is_active ? 'b-green' : 'b-terra' }}">
                  {{ $u->is_active ? '✓ Aktif' : 'Nonaktif' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                  <button type="button" class="btn btn-ghost btn-sm" onclick="openResetModal({{ $u->id }}, @js($u->name))">
                    🔑 Reset Sandi
                  </button>
                  @if ($u->id !== auth()->id())
                    <form method="POST" action="{{ route('takmir.akun.toggle', $u->id) }}">
                      @csrf
                      <button type="submit" class="btn btn-ghost btn-sm">
                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                      </button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Form Buat Akun Baru -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">+ Buat Akun Pengguna Baru</div>
          <div class="card-sub">Setiap perubahan tercatat di Audit Log</div>
        </div>
      </div>

      <form method="POST" action="{{ route('takmir.akun.store') }}">
        @csrf
        <div class="field">
          <label class="label">Nama Lengkap *</label>
          <input type="text" name="name" class="input" placeholder="H. Slamet Raharjo" required />
        </div>
        <div class="field">
          <label class="label">Email Login *</label>
          <input type="email" name="email" class="input" placeholder="bendahara@masjidalfalahgadang.com" required />
        </div>
        <div class="field">
          <label class="label">No. HP / WhatsApp</label>
          <input type="text" name="no_hp" class="input" placeholder="08xxxxxxxxxx" />
        </div>
        <div class="field">
          <label class="label">Peran Akses *</label>
          <select name="role" class="input" required>
            @foreach ($roles as $r => $lbl)
              <option value="{{ $r }}">{{ $lbl }}</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label class="label">Kata Sandi Awal (Min. 8 Karakter) *</label>
          <input type="password" name="password" class="input" minlength="8" placeholder="Minimal 8 karakter..." required />
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">✓ Buat Akun Login</button>
      </form>
    </div>
  </div>

  <!-- Modal Reset Kata Sandi -->
  <div class="modal-bg" id="modalResetSandi" role="dialog" aria-modal="true">
    <div class="modal-box" style="max-width:440px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h3 class="serif" style="font-size:20px;font-weight:600;">Reset Kata Sandi</h3>
        <button type="button" class="icon-btn" onclick="document.getElementById('modalResetSandi').classList.remove('open')">✕</button>
      </div>
      <div class="empty-note" style="margin-bottom:14px;">
        Atur kata sandi baru untuk akun: <strong id="resetUserName" style="color:var(--text);">-</strong>
      </div>
      <form method="POST" id="resetSandiForm">
        @csrf
        <div class="field">
          <label class="label">Kata Sandi Baru (Min. 8 Karakter) *</label>
          <input type="password" name="new_password" id="resetNewPass" class="input" minlength="8" required />
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">✓ Simpan Kata Sandi Baru</button>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const resetBaseUrl = @json(url('/takmir/akun'));
  function openResetModal(id, name) {
    document.getElementById('resetSandiForm').action = `${resetBaseUrl}/${id}/reset-password`;
    document.getElementById('resetUserName').textContent = name;
    document.getElementById('resetNewPass').value = '';
    document.getElementById('modalResetSandi').classList.add('open');
  }
</script>
@endpush
