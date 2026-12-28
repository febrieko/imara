@extends('layouts.takmir')

@section('title', 'Data Master Masjid')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Fondasi Otomatisasi</div>
      <h1 class="page-title">Data Master Masjid</h1>
      <p class="page-sub">Data tetap yang otomatis mengisi pilihan di form pengeluaran, lengkap dengan foto pengurus dan foto inventaris barang.</p>
    </div>
    <a href="{{ route('takmir.dashboard') }}" class="btn btn-ghost">← Kembali</a>
  </div>

  <!-- Sakinah UI Tabs -->
  <div class="tabs">
    <a href="{{ route('takmir.master.index', ['tab' => 'utilitas']) }}" class="tab {{ $tab === 'utilitas' ? 'on' : '' }}">
      ⚡ ID Pelanggan Utilitas ({{ $utilitas->count() }})
    </a>
    <a href="{{ route('takmir.master.index', ['tab' => 'pengurus']) }}" class="tab {{ $tab === 'pengurus' ? 'on' : '' }}">
      👥 Pengurus, Marbot &amp; Khatib ({{ $pengurus->count() }})
    </a>
    <a href="{{ route('takmir.master.index', ['tab' => 'aset']) }}" class="tab {{ $tab === 'aset' ? 'on' : '' }}">
      📦 Aset &amp; Inventaris Barang ({{ $asets->count() }})
    </a>
  </div>

  <!-- TAB 1: UTILITAS -->
  @if ($tab === 'utilitas')
    <div class="dash-grid">
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px;align-content:start;">
        @forelse ($utilitas as $u)
          <div class="util-card">
            <div class="util-ico" style="background:{{ $u->jenis === 'listrik' ? 'var(--gold-soft)' : ($u->jenis === 'pdam' ? 'var(--sky-soft)' : 'var(--mint)') }};color:{{ $u->jenis === 'listrik' ? '#8a6a14' : ($u->jenis === 'pdam' ? 'var(--sky)' : 'var(--emerald)') }};">
              {{ $u->jenis === 'listrik' ? '⚡' : ($u->jenis === 'pdam' ? '💧' : '🌐') }}
            </div>
            <div>
              <div class="t-sub">{{ strtoupper($u->jenis) }} · {{ $u->nama_label }}</div>
              <div class="util-no">{{ $u->nomor_pelanggan }}</div>
              <div style="font-size:11.5px;color:var(--jade);font-weight:700;">{{ $u->provider_info ?? 'Auto-fill aktif' }}</div>
            </div>
          </div>
        @empty
          <div class="card empty-note">Belum ada data utilitas.</div>
        @endforelse
      </div>

      <div class="card">
        <div class="card-head"><div class="card-title">+ Tambah ID Pelanggan Utilitas</div></div>
        <form method="POST" action="{{ route('takmir.master.utilitas.store') }}">
          @csrf
          <div class="field">
            <label class="label">Jenis Utilitas *</label>
            <select name="jenis" class="input" required>
              <option value="listrik">⚡ Listrik PLN</option>
              <option value="pdam">💧 Air PDAM</option>
              <option value="internet">🌐 Internet / WiFi</option>
              <option value="lainnya">Lainnya</option>
            </select>
          </div>
          <div class="field">
            <label class="label">Nama / Lokasi Meteran *</label>
            <input type="text" name="nama_label" class="input" placeholder="Meteran Utama Masjid" required />
          </div>
          <div class="field">
            <label class="label">Nomor Pelanggan / IDPEL *</label>
            <input type="text" name="nomor_pelanggan" class="input" placeholder="512340098821" required />
          </div>
          <div class="field">
            <label class="label">Daya / Paket Provider</label>
            <input type="text" name="provider_info" class="input" placeholder="PLN 13.200 VA / Biznet 100 Mbps" />
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">✓ Simpan ID Pelanggan</button>
        </form>
      </div>
    </div>
  @endif

  <!-- TAB 2: PENGURUS, MARBOT & KHATIB -->
  @if ($tab === 'pengurus')
    <div class="dash-grid">
      <div class="people">
        @forelse ($pengurus as $p)
          @php
            $coverClass = $p->peran === 'marbot' ? 'gold' : (in_array($p->peran, ['khatib', 'imam']) ? 'sky' : '');
            $initials = collect(explode(' ', $p->nama))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
          @endphp
          <div class="person">
            <div class="person-cover {{ $coverClass }}">
              <div class="person-photo" style="{{ $p->foto_path ? 'padding:0;overflow:hidden;background:#fff;' : '' }}">
                @if ($p->foto_path)
                  <a href="{{ asset($p->foto_path) }}" target="_blank" style="width:100%;height:100%;display:block;">
                    <img src="{{ asset($p->foto_path) }}" alt="{{ $p->nama }}" style="width:100%;height:100%;object-fit:cover;" />
                  </a>
                @else
                  {{ $initials ?: '👤' }}
                @endif
                <form method="POST" action="{{ route('takmir.master.pengurus.foto', $p->id) }}" enctype="multipart/form-data">
                  @csrf
                  <label class="cam" title="Ubah Foto">
                    📷
                    <input type="file" name="foto_file" accept="image/*" style="display:none;" onchange="this.form.submit()" />
                  </label>
                </form>
              </div>
            </div>
            <div class="person-body">
              <span class="badge {{ $p->peran === 'takmir' ? 'b-green' : ($p->peran === 'marbot' ? 'b-gold' : 'b-sky') }}">{{ ucfirst($p->peran) }}</span>
              <div style="font-weight:800;font-size:15px;margin-top:6px;">{{ $p->nama }}</div>
              <div class="t-sub">{{ $p->jabatan }}</div>
              <div class="t-sub">{{ $p->no_hp ?? '-' }}</div>
              @if ($p->honor_standar > 0)
                <div style="margin-top:6px;font-size:12px;font-weight:700;color:var(--emerald);" class="num">
                  Honor: Rp {{ number_format((float) $p->honor_standar, 0, ',', '.') }}
                </div>
              @endif
            </div>
          </div>
        @empty
          <div class="card empty-note">Belum ada data pengurus.</div>
        @endforelse
      </div>

      <div class="card">
        <div class="card-head"><div class="card-title">+ Tambah Pengurus / Marbot / Khatib</div></div>
        <form method="POST" action="{{ route('takmir.master.pengurus.store') }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="foto_data" id="pengurusFotoData" />
          <div class="field">
            <label class="label">Nama Lengkap *</label>
            <input type="text" name="nama" class="input" required />
          </div>
          <div class="field">
            <label class="label">Peran *</label>
            <select name="peran" class="input" required>
              <option value="takmir">Takmir (Pengurus)</option>
              <option value="marbot">Marbot / Petugas Jaga 24 Jam</option>
              <option value="imam">Imam Rawatib</option>
              <option value="khatib">Khatib / Pemateri Kajian</option>
            </select>
          </div>
          <div class="field">
            <label class="label">Jabatan / Bidang *</label>
            <input type="text" name="jabatan" class="input" placeholder="Bendahara / Marbot Shift Malam" required />
          </div>
          <div class="grid-2">
            <div class="field">
              <label class="label">No. HP / WA</label>
              <input type="text" name="no_hp" class="input" placeholder="08xxxxxxxxxx" />
            </div>
            <div class="field">
              <label class="label">Honor Standar (Rp)</label>
              <input type="number" name="honor_standar" class="input" min="0" step="50000" value="0" />
            </div>
          </div>
          <div class="field">
            <label class="label">Foto Pengurus (Dikompres di Browser)</label>
            <input type="file" name="foto_file" id="pengurusFotoInput" accept="image/*" class="input" style="padding:8px;" />
            <img id="pengurusFotoPreview" style="display:none;max-height:90px;border-radius:12px;margin-top:8px;" alt="Pratinjau" />
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">✓ Simpan Data Master</button>
        </form>
      </div>
    </div>
  @endif

  <!-- TAB 3: ASET & INVENTARIS BARANG -->
  @if ($tab === 'aset')
    <div class="dash-grid">
      <div class="assets">
        @forelse ($asets as $a)
          <div class="asset">
            <div class="asset-photo" style="background:var(--surface);">
              @if ($a->foto_path)
                <a href="{{ asset($a->foto_path) }}" target="_blank" style="width:100%;height:100%;display:block;">
                  <img src="{{ asset($a->foto_path) }}" alt="{{ $a->nama_barang }}" style="width:100%;height:100%;object-fit:cover;" />
                </a>
              @else
                📦
              @endif
              <span class="badge b-gray tag">{{ $a->kode_aset }}</span>
              <span class="badge {{ $a->kondisi === 'baik' ? 'b-green' : ($a->kondisi === 'perlu_perbaikan' ? 'b-gold' : 'b-terra') }} cond">
                {{ $a->kondisi === 'baik' ? '✓ Baik' : ($a->kondisi === 'perlu_perbaikan' ? '⚠ Perbaikan' : '✕ Rusak') }}
              </span>
            </div>
            <div class="asset-body">
              <div style="font-weight:800;">{{ $a->nama_barang }}</div>
              <div class="t-sub">{{ $a->lokasi }} · {{ $a->jumlah }} Unit</div>
              @if ($a->nilai_perolehan > 0)
                <div style="margin-top:6px;font-weight:700;font-size:12.5px;" class="num">Rp {{ number_format((float) $a->nilai_perolehan, 0, ',', '.') }}</div>
              @endif
              <div style="display:flex;gap:6px;align-items:center;margin-top:10px;flex-wrap:wrap;">
                <form method="POST" action="{{ route('takmir.master.aset.kondisi', $a->id) }}" style="flex:1;">
                  @csrf
                  <select name="kondisi" class="input" style="padding:5px 8px;font-size:12px;" onchange="this.form.submit()">
                    <option value="baik" {{ $a->kondisi === 'baik' ? 'selected' : '' }}>✓ Baik</option>
                    <option value="perlu_perbaikan" {{ $a->kondisi === 'perlu_perbaikan' ? 'selected' : '' }}>⚠ Perbaikan</option>
                    <option value="rusak" {{ $a->kondisi === 'rusak' ? 'selected' : '' }}>✕ Rusak</option>
                  </select>
                </form>
                <form method="POST" action="{{ route('takmir.master.aset.foto', $a->id) }}" enctype="multipart/form-data">
                  @csrf
                  <label class="btn btn-ghost btn-sm" style="cursor:pointer;">
                    📷
                    <input type="file" name="foto_file" accept="image/*" style="display:none;" onchange="this.form.submit()" />
                  </label>
                </form>
              </div>
            </div>
          </div>
        @empty
          <div class="card empty-note">Belum ada data aset masjid.</div>
        @endforelse
      </div>

      <div class="card">
        <div class="card-head"><div class="card-title">+ Tambah Aset Barang Masjid</div></div>
        <form method="POST" action="{{ route('takmir.master.aset.store') }}" enctype="multipart/form-data">
          @csrf
          <input type="hidden" name="foto_data" id="asetFotoData" />
          <div class="grid-2">
            <div class="field">
              <label class="label">Kode Aset *</label>
              <input type="text" name="kode_aset" class="input" placeholder="AST-005" required />
            </div>
            <div class="field">
              <label class="label">Nama Barang *</label>
              <input type="text" name="nama_barang" class="input" placeholder="AC Standing 5 PK" required />
            </div>
          </div>
          <div class="grid-2">
            <div class="field">
              <label class="label">Kategori *</label>
              <input type="text" name="kategori" class="input" placeholder="Pendingin / Audio" required />
            </div>
            <div class="field">
              <label class="label">Lokasi *</label>
              <input type="text" name="lokasi" class="input" placeholder="Ruang Utama" required />
            </div>
          </div>
          <div class="grid-3">
            <div class="field">
              <label class="label">Jumlah *</label>
              <input type="number" name="jumlah" class="input" min="1" value="1" required />
            </div>
            <div class="field">
              <label class="label">Kondisi *</label>
              <select name="kondisi" class="input" required>
                <option value="baik">Baik</option>
                <option value="perlu_perbaikan">Perbaikan</option>
                <option value="rusak">Rusak</option>
              </select>
            </div>
            <div class="field">
              <label class="label">Nilai (Rp)</label>
              <input type="number" name="nilai_perolehan" class="input" min="0" value="0" />
            </div>
          </div>
          <div class="field">
            <label class="label">Foto Barang (Dikompres di Browser)</label>
            <input type="file" name="foto_file" id="asetFotoInput" accept="image/*" class="input" style="padding:8px;" />
            <img id="asetFotoPreview" style="display:none;max-height:90px;border-radius:12px;margin-top:8px;" alt="Pratinjau" />
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;">✓ Simpan Aset Masjid</button>
        </form>
      </div>
    </div>
  @endif
@endsection

@push('scripts')
<script>
  function bindCompressPreview(inputId, hiddenId, previewId) {
    const inp = document.getElementById(inputId);
    if (!inp) return;
    inp.addEventListener('change', (e) => {
      const file = e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        const img = new Image();
        img.onload = () => {
          const scale = Math.min(1, 720 / img.width);
          const canvas = document.createElement('canvas');
          canvas.width = Math.round(img.width * scale);
          canvas.height = Math.round(img.height * scale);
          canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
          const dataUrl = canvas.toDataURL('image/jpeg', 0.82);
          document.getElementById(hiddenId).value = dataUrl;
          const prev = document.getElementById(previewId);
          prev.src = dataUrl;
          prev.style.display = 'block';
        };
        img.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  }
  bindCompressPreview('pengurusFotoInput', 'pengurusFotoData', 'pengurusFotoPreview');
  bindCompressPreview('asetFotoInput', 'asetFotoData', 'asetFotoPreview');
</script>
@endpush
