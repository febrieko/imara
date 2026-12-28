@extends('layouts.takmir')

@section('title', 'Donasi Natura — Makanan, Minuman & Bahan Masakan')

@section('content')
  <div class="page-head">
    <div>
      <div class="eyebrow">Non-Tunai · Terpisah dari Kas Uang</div>
      <h1 class="page-title">Donasi Natura (Makanan &amp; Sayur)</h1>
      <p class="page-sub">
        Pencatatan amanah non-tunai untuk program <strong>Makan Siang Gratis</strong>, <strong>Buka Bersama</strong> &amp; <strong>Musafir 24 Jam</strong> dalam papan status 3 kolom.
      </p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="{{ route('takmir.laporan-jumat') }}" class="btn btn-ghost">📜 Rekap Laporan Jumat</a>
      <button type="button" class="btn btn-primary" onclick="document.getElementById('modalNatura').classList.add('open')">+ Catat Kiriman Natura</button>
    </div>
  </div>

  <!-- 4 KPI Ringkas -->
  <div class="funds">
    <div class="fund">
      <div class="fund-ico" style="background:var(--mint);color:var(--emerald);">📦</div>
      <div class="fund-name">Total Kiriman (Bln Ini)</div>
      <div class="fund-val num">{{ $stats['total_donasi'] }} Kiriman</div>
    </div>
    <div class="fund">
      <div class="fund-ico" style="background:var(--gold-soft);color:#8a6a14;">🍱</div>
      <div class="fund-name">Makanan Jadi</div>
      <div class="fund-val num">{{ number_format($stats['makanan_porsi'], 0, ',', '.') }} Porsi</div>
    </div>
    <div class="fund">
      <div class="fund-ico" style="background:var(--sky-soft);color:var(--sky);">🥬</div>
      <div class="fund-name">Bahan Masakan</div>
      <div class="fund-val num">{{ number_format($stats['bahan_kg'], 1, ',', '.') }} Kg</div>
    </div>
    <div class="fund">
      <div class="fund-ico" style="background:var(--plum-soft);color:var(--plum);">✨</div>
      <div class="fund-name">Estimasi Nilai Impact</div>
      <div class="fund-val num">Rp {{ number_format((float) $stats['estimasi_total'], 0, ',', '.') }}</div>
    </div>
  </div>

  <!-- Filter Program -->
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:10px;flex-wrap:wrap;">
    <form method="GET" action="{{ route('takmir.natura.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;">
      <select name="program_id" class="input" style="width:auto;padding:8px 12px;" onchange="this.form.submit()">
        <option value="semua">Semua Program Masjid</option>
        @foreach ($allPrograms as $prog)
          <option value="{{ $prog->id }}" {{ (string) $programId === (string) $prog->id ? 'selected' : '' }}>
            {{ $prog->nama_program }}{{ !$prog->is_active ? ' (Nonaktif)' : '' }}
          </option>
        @endforeach
      </select>
    </form>
    <a href="{{ route('takmir.program.index') }}" style="font-size:12.5px;font-weight:700;color:var(--jade);">⚙️ Kelola Program Dinamis →</a>
  </div>

  <!-- KANBAN 3 KOLOM -->
  @php
    $cols = [
      'diterima' => ['title' => '📥 Diterima', 'next' => 'diolah', 'nextLabel' => '🍳 Masak / Olah'],
      'diolah' => ['title' => '🍳 Diolah di Dapur', 'next' => 'disalurkan', 'nextLabel' => '✓ Tandai Disalurkan'],
      'disalurkan' => ['title' => '✓ Disalurkan', 'next' => null, 'nextLabel' => null],
    ];
  @endphp
  <div class="kanban">
    @foreach ($cols as $colKey => $colCfg)
      @php
        $colItems = $items->where('status', $colKey);
      @endphp
      <div class="kcol">
        <div class="kcol-head">
          <b>{{ $colCfg['title'] }}</b>
          <span class="badge b-gray">{{ $colItems->count() }}</span>
        </div>

        @forelse ($colItems as $it)
          @php
            $ico = match($it->kategori_barang) {
              'minuman' => ['🥤', 'var(--sky-soft)'],
              'bahan_masakan' => ['🥬', 'var(--mint)'],
              'lainnya' => ['📦', 'var(--plum-soft)'],
              default => ['🍱', 'var(--gold-soft)'],
            };
          @endphp
          <div class="kcard">
            <div class="kcard-top">
              <div class="food-ico" style="background:{{ $ico[1] }};">{{ $ico[0] }}</div>
              <div style="flex:1;min-width:0;">
                <div class="t-main">{{ $it->nama_item }}</div>
                <div class="kcard-qty num">{{ rtrim(rtrim(number_format($it->jumlah, 2, ',', '.'), '0'), ',') }} {{ $it->satuan }}</div>
                <div class="t-sub">{{ $it->programMasjid->nama_program ?? ucwords(str_replace('_', ' ', $it->program)) }} · {{ $it->nama_donatur }}</div>
                @if ($it->catatan_penyaluran)
                  <div style="font-size:11.5px;color:var(--muted);margin-top:4px;">{{ $it->catatan_penyaluran }}</div>
                @endif
              </div>
            </div>

            @if ($colKey === 'diterima')
              <div style="display:flex;gap:6px;margin-top:10px;">
                @if ($it->kategori_barang === 'bahan_masakan')
                  <form method="POST" action="{{ route('takmir.natura.status', $it->id) }}" style="flex:1;">
                    @csrf
                    <input type="hidden" name="status" value="diolah" />
                    <button type="submit" class="btn btn-soft btn-sm" style="width:100%;">🍳 Olah</button>
                  </form>
                @endif
                <form method="POST" action="{{ route('takmir.natura.status', $it->id) }}" style="flex:1;">
                  @csrf
                  <input type="hidden" name="status" value="disalurkan" />
                  <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">✓ Salurkan</button>
                </form>
              </div>
            @elseif ($colKey === 'diolah')
              <form method="POST" action="{{ route('takmir.natura.status', $it->id) }}" style="margin-top:10px;">
                @csrf
                <input type="hidden" name="status" value="disalurkan" />
                <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">✓ Tandai Disalurkan</button>
              </form>
            @else
              <div style="font-size:11px;color:var(--faint);margin-top:8px;">Disalurkan: {{ $it->disalurkan_pada?->format('d M · H:i') }} WIB</div>
            @endif
          </div>
        @empty
          <div class="empty-note" style="text-align:center;padding:24px 8px;">Belum ada item.</div>
        @endforelse
      </div>
    @endforeach
  </div>

  <!-- MODAL TAMBAH KIRIMAN NATURA -->
  <div class="modal-bg" id="modalNatura" role="dialog" aria-modal="true">
    <div class="modal-box">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <div>
          <h3 class="serif" style="font-size:20px;font-weight:600;">Catat Donasi Natura</h3>
          <div style="font-size:12px;color:var(--muted);">Tercatat terpisah dari kas uang masjid</div>
        </div>
        <button type="button" class="icon-btn" onclick="document.getElementById('modalNatura').classList.remove('open')">✕</button>
      </div>

      <form method="POST" action="{{ route('takmir.natura.store') }}">
        @csrf
        <input type="hidden" name="program_masjid_id" id="naturaProgram" value="{{ $activePrograms->first()->id ?? '' }}" />
        <input type="hidden" name="kategori_barang" id="naturaKategori" value="makanan_jadi" />

        <div class="field">
          <label class="label">1. Program Masjid *</label>
          <div class="chips">
            @foreach ($activePrograms as $idx => $prog)
              <button type="button" class="chip {{ $idx === 0 ? 'on' : '' }}" data-pick-prog="{{ $prog->id }}">{{ $prog->nama_program }}</button>
            @endforeach
          </div>
        </div>

        <div class="field">
          <label class="label">2. Kategori Barang *</label>
          <div class="chips">
            @foreach ($kategoris as $k => $lbl)
              <button type="button" class="chip {{ $k === 'makanan_jadi' ? 'on' : '' }}" data-pick-kat="{{ $k }}">{{ $lbl }}</button>
            @endforeach
          </div>
        </div>

        <div class="field">
          <label class="label">3. Nama Barang / Makanan *</label>
          <input type="text" name="nama_item" class="input" placeholder="Nasi Kotak / Sayur Bayam / Air Mineral" required />
        </div>

        <div class="grid-2">
          <div class="field">
            <label class="label">Jumlah *</label>
            <input type="number" name="jumlah" class="input" step="0.5" min="0.5" placeholder="50" required />
          </div>
          <div class="field">
            <label class="label">Satuan *</label>
            <select name="satuan" id="naturaSatuan" class="input" required>
              <option value="Porsi">Porsi</option>
              <option value="Box">Box / Kotak</option>
              <option value="Kg">Kg (Kilogram)</option>
              <option value="Dus">Dus / Karton</option>
              <option value="Ikat">Ikat</option>
              <option value="Karung">Karung</option>
              <option value="Liter">Liter / Galon</option>
            </select>
          </div>
        </div>

        <div class="grid-2">
          <div class="field">
            <label class="label">Donatur (Default: Hamba Allah)</label>
            <input type="text" name="nama_donatur" class="input" placeholder="Hamba Allah" />
          </div>
          <div class="field">
            <label class="label">Estimasi Nilai (Rp, Opsional)</label>
            <input type="number" name="estimasi_nilai" class="input" min="0" step="10000" placeholder="0" />
          </div>
        </div>

        <div class="field">
          <label class="label">Catatan Penyaluran</label>
          <input type="text" name="catatan_penyaluran" class="input" placeholder="Untuk jamaah & musafir ba'da Dzuhur" />
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">✓ Simpan Donasi Natura</button>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const progInput = document.getElementById('naturaProgram');
  const katInput = document.getElementById('naturaKategori');
  const satuanSelect = document.getElementById('naturaSatuan');

  document.querySelectorAll('[data-pick-prog]').forEach(btn => {
    btn.addEventListener('click', () => {
      progInput.value = btn.dataset.pickProg;
      document.querySelectorAll('[data-pick-prog]').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
    });
  });

  const defaultSatuanByKat = { makanan_jadi: 'Porsi', minuman: 'Dus', bahan_masakan: 'Kg', lainnya: 'Box' };
  document.querySelectorAll('[data-pick-kat]').forEach(btn => {
    btn.addEventListener('click', () => {
      const k = btn.dataset.pickKat;
      katInput.value = k;
      document.querySelectorAll('[data-pick-kat]').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
      if (defaultSatuanByKat[k]) satuanSelect.value = defaultSatuanByKat[k];
    });
  });
</script>
@endpush
