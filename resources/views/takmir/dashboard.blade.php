@extends('layouts.takmir')

@section('title', 'Dashboard Utama')

@section('content')
  @php
    $totalSemuaPos = $posDanas->sum(fn ($p) => (float) $p->saldo_saat_ini);
  @endphp

  <!-- HERO MIHRAB & PRAYER RING -->
  <div class="hero">
    <div class="hero-main pattern">
      <div class="arch"></div>
      <div class="arch two"></div>
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;position:relative;flex-wrap:wrap;">
        <div>
          <div style="font-size:11.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--gold-2);font-weight:700;">
            {{ now()->translatedFormat('l, d F Y') }} · {{ $masjid->kode_masjid }}
          </div>
          <h1 class="hero-greet" style="margin-top:6px;">
            Assalamu'alaikum, <em>Pengurus Takmir</em>
          </h1>
        </div>
        <div class="hero-arab">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
      </div>

      <div class="hero-stats">
        <div class="hero-stat">
          <div class="v num">Rp {{ number_format($totalSemuaPos / 1000000, 2, ',', '.') }} jt</div>
          <div class="l">Total 4 Buku Kas Terpisah</div>
        </div>
        <div class="hero-stat">
          <div class="v num">{{ $musafirAktif }}</div>
          <div class="l">Musafir Sedang Singgah</div>
        </div>
        <div class="hero-stat">
          <div class="v num">{{ $mustahikMenunggu }}</div>
          <div class="l">Mustahik Menunggu Verifikasi</div>
        </div>
      </div>
    </div>

    <div class="prayer-card">
      <div class="ring-wrap">
        <div class="ring">
          <svg width="112" height="112" viewBox="0 0 112 112">
            <circle cx="56" cy="56" r="48" fill="none" stroke="var(--line-2)" stroke-width="8"></circle>
            <circle cx="56" cy="56" r="48" fill="none" stroke="var(--emerald)" stroke-width="8" stroke-dasharray="301.6" stroke-dashoffset="78" stroke-linecap="round"></circle>
          </svg>
          <div class="ring-txt">
            <div>
              <b class="num" id="dashClock">{{ now()->format('H:i') }}</b>
              <span>WIB</span>
            </div>
          </div>
        </div>
        <div>
          <div class="eyebrow">Jadwal Sholat</div>
          <div style="font-family:var(--f-display);font-size:20px;font-weight:600;margin-top:2px;">{{ $masjid->kota }}</div>
          <div style="font-size:12px;color:var(--muted);margin-top:2px;">
            {{ $masjid->latitude ?? '-' }}, {{ $masjid->longitude ?? '-' }}
          </div>
          <div style="margin-top:8px;display:flex;gap:6px;flex-wrap:wrap;">
            <span class="badge b-green">● TV Serambi Online</span>
            @if ($displayConfig?->live_mode_aktif)
              <span class="badge b-terra">🔴 LIVE AKTIF</span>
            @endif
          </div>
        </div>
      </div>

      <div class="prayer-list">
        <div class="p-slot"><div class="n">Subuh</div><div class="t num">03:54</div></div>
        <div class="p-slot"><div class="n">Syuruq</div><div class="t num">05:14</div></div>
        <div class="p-slot"><div class="n">Dzuhur</div><div class="t num">11:36</div></div>
        <div class="p-slot"><div class="n">Ashar</div><div class="t num">15:25</div></div>
        <div class="p-slot"><div class="n">Maghrib</div><div class="t num">17:51</div></div>
        <div class="p-slot next"><div class="n">Isya</div><div class="t num">19:06</div></div>
      </div>
    </div>
  </div>

  <!-- 4 KARTU POS DANA SYARIAT TERPISAH -->
  <div class="funds">
    @foreach ($posDanas as $pos)
      @php
        $cfg = match($pos->kategori_syariah) {
          'zakat' => [
            'ico' => '🌾', 'bg' => 'var(--gold-soft)', 'col' => '#8a6a14',
            'badge' => 'b-gold', 'tag' => '8 Asnaf', 'stroke' => 'var(--gold)',
            'path' => 'M2 10 L16 14 L28 9 L42 18 L54 12 L64 15',
          ],
          'wakaf' => [
            'ico' => '🏛️', 'bg' => 'var(--sky-soft)', 'col' => 'var(--sky)',
            'badge' => 'b-sky', 'tag' => 'Pokok Abadi', 'stroke' => 'var(--sky)',
            'path' => 'M2 24 L18 22 L32 18 L48 12 L64 6',
          ],
          'sosial' => [
            'ico' => '🤝', 'bg' => 'var(--plum-soft)', 'col' => 'var(--plum)',
            'badge' => 'b-plum', 'tag' => 'Tematik', 'stroke' => 'var(--plum)',
            'path' => 'M2 18 L15 15 L30 19 L46 11 L64 8',
          ],
          default => [
            'ico' => '🕌', 'bg' => 'var(--mint)', 'col' => 'var(--emerald)',
            'badge' => 'b-green', 'tag' => 'Bebas', 'stroke' => 'var(--jade)',
            'path' => 'M2 22 L14 18 L26 20 L38 11 L50 13 L64 4',
          ],
        };
      @endphp
      <div class="fund">
        <svg class="spark" width="66" height="28" viewBox="0 0 66 28">
          <path d="{{ $cfg['path'] }}" fill="none" stroke="{{ $cfg['stroke'] }}" stroke-width="2.2" stroke-linecap="round"/>
        </svg>
        <div class="fund-ico" style="background:{{ $cfg['bg'] }};color:{{ $cfg['col'] }};">{{ $cfg['ico'] }}</div>
        <div class="fund-name">{{ $pos->nama_pos }}</div>
        <div class="fund-val num">Rp {{ number_format((float) $pos->saldo_saat_ini, 0, ',', '.') }}</div>
        <div class="fund-foot">
          <span style="font-size:11px;color:var(--muted);">{{ \Illuminate\Support\Str::limit($pos->deskripsi_aturan, 32) }}</span>
          <span class="badge {{ $cfg['badge'] }}">{{ $cfg['tag'] }}</span>
        </div>
      </div>
    @endforeach
  </div>

  <!-- MAIN DASHBOARD GRID -->
  <div class="dash-grid">
    <!-- Left Column: Mutasi Terbaru -->
    <div class="card">
      <div class="card-head">
        <div>
          <div class="card-title">Mutasi Terbaru per Pos Dana</div>
          <div class="card-sub">Transaksi terkunci — kesalahan diperbaiki lewat Jurnal Pembalik</div>
        </div>
        <a href="{{ route('takmir.laporan-jumat') }}" class="btn btn-ghost btn-sm">📜 Laporan Jumat</a>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Pos &amp; Detail</th>
            <th>Nominal</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($transaksis as $tx)
            @php
              $cat = $tx->posDana->kategori_syariah ?? 'operasional';
              $bClass = match($cat) {
                'zakat' => 'b-gold',
                'wakaf' => 'b-sky',
                'sosial' => 'b-plum',
                default => 'b-green',
              };
            @endphp
            <tr>
              <td style="white-space:nowrap;">{{ $tx->tanggal_transaksi?->format('d M') }}</td>
              <td>
                <span class="badge {{ $bClass }}">{{ $tx->posDana->nama_pos ?? '-' }}</span>
                <div class="t-main" style="margin-top:4px;">{{ $tx->keterangan }}</div>
                <div class="t-sub">
                  Akad: {{ $tx->akad }} · {{ strtoupper($tx->metode_bayar) }}
                  @if ($tx->kategoriPenggunaan)
                    · <strong>{{ $tx->kategoriPenggunaan->nama_kategori }}</strong>
                  @endif
                </div>
                @if ($tx->asnaf_kategori || $tx->penerima_ringkasan_publik)
                  <div style="font-size:11.5px;color:var(--emerald);margin-top:3px;">
                    @if ($tx->asnaf_kategori)
                      <span class="badge b-gold" style="padding:1px 6px;font-size:10px;">Asnaf: {{ ucfirst(str_replace('_', ' ', $tx->asnaf_kategori)) }}</span>
                    @endif
                    @if ($tx->penerima_ringkasan_publik)
                      <span>Penerima: <strong>{{ $tx->penerima_ringkasan_publik }}</strong></span>
                    @endif
                  </div>
                @endif
                @if (!empty($tx->detail_penggunaan_json))
                  <div style="display:flex;gap:5px;flex-wrap:wrap;margin-top:4px;">
                    @foreach ($tx->detail_penggunaan_json as $lbl => $val)
                      <span class="badge b-gray" style="font-size:10px;padding:2px 7px;">{{ $lbl }}: {{ $val }}</span>
                    @endforeach
                  </div>
                @endif
              </td>
              <td class="num {{ $tx->tipe === 'masuk' ? 't-in' : 't-out' }}" style="white-space:nowrap;">
                {{ $tx->tipe === 'masuk' ? '+' : '-' }} Rp {{ number_format((float) $tx->nominal_pokok, 0, ',', '.') }}
              </td>
              <td style="white-space:nowrap;">
                @if ($tx->koreksi_dari_id)
                  <span class="badge b-sky">↺ Pembalik</span>
                @elseif ($tx->is_dikoreksi)
                  <span class="badge b-gray">✓ Dikoreksi</span>
                @else
                  <button
                    type="button"
                    class="btn btn-danger btn-sm"
                    onclick="openKoreksiModal({{ $tx->id }}, @js($tx->keterangan), @js(($tx->tipe === 'masuk' ? '+' : '-') . ' Rp ' . number_format((float) $tx->nominal_pokok, 0, ',', '.')))"
                  >
                    ↺ Koreksi
                  </button>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--muted);">Belum ada transaksi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Right Column: Quick Actions, Bar Chart & Privacy Shield -->
    <div style="display:flex;flex-direction:column;gap:18px;">
      <div class="card">
        <div class="card-head">
          <div class="card-title">Aksi Cepat Takmir</div>
        </div>
        <div class="quick">
          <button type="button" class="quick-btn" onclick="openTxWizard()">
            <span class="q-ico">💸</span>
            <b>Catat Kas</b>
            <span>Drawer 4 langkah</span>
          </button>
          <a href="{{ route('takmir.musafir.index') }}" class="quick-btn">
            <span class="q-ico">🪪</span>
            <b>Scan Musafir</b>
            <span>OCR KTP + Wajah</span>
          </a>
          <a href="{{ route('takmir.natura.index') }}" class="quick-btn">
            <span class="q-ico">🍱</span>
            <b>Donasi Natura</b>
            <span>Makanan &amp; Sayur</span>
          </a>
          <form method="POST" action="{{ route('takmir.toggle-live') }}" style="display:contents;">
            @csrf
            <button type="submit" class="quick-btn">
              <span class="q-ico">{{ $displayConfig?->live_mode_aktif ? '⏹️' : '🔴' }}</span>
              <b>{{ $displayConfig?->live_mode_aktif ? 'Stop Live' : 'Live Kajian' }}</b>
              <span>{{ $displayConfig?->live_mode_aktif ? 'Sedang Tayang' : 'Sinkron TV & Web' }}</span>
            </button>
          </form>
        </div>
      </div>

      <div class="card">
        <div class="card-head">
          <div>
            <div class="card-title">Arus Masuk per Pos Dana</div>
            <div class="card-sub">Data real-time database</div>
          </div>
        </div>
        @php
          $chartCols = [
            ['key' => 'operasional', 'label' => 'Infaq', 'color' => 'var(--emerald)'],
            ['key' => 'zakat', 'label' => 'Zakat', 'color' => 'var(--gold)'],
            ['key' => 'wakaf', 'label' => 'Wakaf', 'color' => 'var(--sky)'],
            ['key' => 'sosial', 'label' => 'Sosial', 'color' => 'var(--plum)'],
          ];
        @endphp
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;align-items:end;height:145px;padding:12px 6px 0;border-bottom:1px solid var(--line);">
          @foreach ($chartCols as $col)
            @php
              $val = (float) ($inflowByCategory[$col['key']] ?? 0);
              $pct = max(10, round(($val / $maxInflow) * 100));
            @endphp
            <div style="display:flex;flex-direction:column;align-items:center;gap:6px;height:100%;justify-content:flex-end;">
              <span class="num" style="font-size:11px;font-weight:700;">{{ number_format($val / 1000000, 1, ',', '.') }} jt</span>
              <div style="width:100%;max-width:44px;height:{{ $pct }}%;border-radius:8px 8px 0 0;background:{{ $col['color'] }};"></div>
              <span style="font-size:11px;color:var(--muted);">{{ $col['label'] }}</span>
            </div>
          @endforeach
        </div>
      </div>

      <div class="card" style="background:var(--mint-2);border-color:var(--mint);">
        <div style="font-size:14px;font-weight:800;color:var(--emerald);">🛡️ Privasi Mustahik &amp; Musafir Aktif</div>
        <p style="font-size:12.5px;color:var(--muted);margin-top:6px;line-height:1.55;">
          Identitas penerima zakat serta foto e-KTP &amp; wajah musafir 24 jam dienkripsi <strong>AES-256</strong> di penyimpanan privat server.
        </p>
      </div>
    </div>
  </div>

  <!-- SLIDE-OVER DRAWER WIZARD (CATAT TRANSAKSI 4 LANGKAH RAMAH TABLET) -->
  <div class="scrim" id="scrimTx" onclick="closeTxWizard()"></div>
  <aside class="drawer" id="modalTx" role="dialog" aria-modal="true" aria-labelledby="wizTitle">
    <div class="drawer-head">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
        <div>
          <div class="eyebrow">Pencatatan Kas Syariah</div>
          <h3 id="wizTitle" class="serif" style="font-size:22px;font-weight:600;">Catat Transaksi Kas</h3>
        </div>
        <button type="button" class="icon-btn" onclick="closeTxWizard()">✕</button>
      </div>

      <div class="stepper">
        <div class="step on" data-step-nav="1"><i></i>1. Pos &amp; Jenis</div>
        <div class="step" data-step-nav="2"><i></i>2. Nominal</div>
        <div class="step" data-step-nav="3"><i></i>3. Detail</div>
        <div class="step" data-step-nav="4"><i></i>4. Konfirmasi</div>
      </div>
    </div>

    <form method="POST" action="{{ route('takmir.transaksi.store') }}" id="txWizardForm" style="display:flex;flex-direction:column;flex:1;min-height:0;">
      @csrf
      <input type="hidden" name="tipe" id="wizTipe" value="masuk" />
      <input type="hidden" name="pos_dana_id" id="wizPosId" value="{{ $posDanas->first()->id ?? '' }}" />
      <input type="hidden" name="kategori_penggunaan_id" id="wizKategoriId" value="" />
      <input type="hidden" name="asnaf_kategori" id="wizAsnaf" value="" />
      <input type="hidden" name="metode_bayar" id="wizMetode" value="tunai" />

      <div class="drawer-body">
        <!-- STEP 1 -->
        <div class="wpane on" data-pane="1">
          <label class="label">1. Pilih Jenis Transaksi</label>
          <div class="pick-grid" style="margin-bottom:18px;">
            <button type="button" class="pick on" data-pick-tipe="masuk">
              <b>📥 Kas Masuk (+)</b>
              <small>Infaq, zakat, wakaf, atau santunan</small>
            </button>
            <button type="button" class="pick" data-pick-tipe="keluar">
              <b>📤 Kas Keluar (-)</b>
              <small>Utilitas, honor, atau penyaluran</small>
            </button>
          </div>

          <label class="label">2. Pilih Pos Dana Syariat (Terpisah)</label>
          <div class="pick-grid">
            @foreach ($posDanas as $idx => $pos)
              <button
                type="button"
                class="pick {{ $idx === 0 ? 'on' : '' }}"
                data-pick-pos="{{ $pos->id }}"
                data-pos-name="{{ $pos->nama_pos }}"
                data-pos-cat="{{ $pos->kategori_syariah }}"
                data-pos-saldo="{{ (float) $pos->saldo_saat_ini }}"
                data-pos-abadi="{{ $pos->pokok_abadi ? '1' : '0' }}"
              >
                <div style="display:flex;justify-content:space-between;align-items:center;gap:4px;">
                  <b>{{ $pos->nama_pos }}</b>
                  @if ($pos->pokok_abadi)
                    <span class="badge b-sky">Abadi</span>
                  @elseif ($pos->terkunci_asnaf)
                    <span class="badge b-gold">8 Asnaf</span>
                  @endif
                </div>
                <div class="num" style="font-weight:800;color:var(--emerald);margin-top:2px;">
                  Rp {{ number_format((float) $pos->saldo_saat_ini, 0, ',', '.') }}
                </div>
                <small>{{ $pos->deskripsi_aturan }}</small>
              </button>
            @endforeach
          </div>

          <div id="wizWakafWarn" style="display:none;margin-top:12px;padding:10px 12px;border-radius:12px;background:var(--terra-soft);color:var(--terra);font-size:12.5px;font-weight:700;">
            ⚠ Pokok Dana Wakaf bersifat abadi dan tidak dapat dipilih untuk Kas Keluar.
          </div>
        </div>

        <!-- STEP 2 -->
        <div class="wpane" data-pane="2">
          <div class="money-box">
            <div style="font-size:11.5px;color:var(--muted);font-weight:700;">NOMINAL POKOK (RUPIAH)</div>
            <input type="number" name="nominal_pokok" id="wizNominal" class="money-input num" min="1000" step="1000" placeholder="0" required />
          </div>

          <div class="chips" style="margin-bottom:20px;justify-content:center;">
            <button type="button" class="chip" data-quick-nom="50000">Rp 50 rb</button>
            <button type="button" class="chip" data-quick-nom="100000">Rp 100 rb</button>
            <button type="button" class="chip" data-quick-nom="250000">Rp 250 rb</button>
            <button type="button" class="chip" data-quick-nom="500000">Rp 500 rb</button>
            <button type="button" class="chip" data-quick-nom="1000000">Rp 1 jt</button>
            <button type="button" class="chip" data-quick-nom="2500000">Rp 2,5 jt</button>
          </div>

          <label class="label">Metode Pembayaran</label>
          <div class="grid-3">
            <button type="button" class="pick on" data-pick-metode="tunai" style="text-align:center;align-items:center;">
              <div style="font-size:20px;">💵</div><b>Tunai</b>
            </button>
            <button type="button" class="pick" data-pick-metode="qris" style="text-align:center;align-items:center;">
              <div style="font-size:20px;">📱</div><b>QRIS</b>
            </button>
            <button type="button" class="pick" data-pick-metode="transfer" style="text-align:center;align-items:center;">
              <div style="font-size:20px;">🏦</div><b>Transfer</b>
            </button>
          </div>
        </div>

        <!-- STEP 3 -->
        <div class="wpane" data-pane="3">
          <div id="wizKeluarKategoriWrap" style="display:none;margin-bottom:16px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
              <label class="label" style="margin-bottom:0;">1. Pilih Kategori Pengeluaran *</label>
              <a href="{{ route('takmir.kategori.index') }}" style="font-size:11.5px;font-weight:700;color:var(--jade);">⚙️ Kelola Master →</a>
            </div>
            <div id="wizKategoriChips" class="chips" style="margin-bottom:10px;"></div>

            <div id="wizDynamicFieldsWrap" style="display:none;padding:14px;border-radius:14px;background:var(--surface);border:1.5px solid var(--line);margin-top:10px;">
              <div style="font-size:12px;font-weight:800;color:var(--emerald);margin-bottom:10px;" id="wizDynamicFieldsTitle">Detail Pengeluaran</div>
              <div id="wizDynamicFieldsGrid" class="grid-2"></div>
            </div>
          </div>

          <div id="wizAsnafWrap" style="display:none;margin-bottom:16px;">
            <label class="label">2. Kategori 8 Asnaf Penerima Zakat *</label>
            <div id="wizAsnafChips" class="chips">
              @foreach (['fakir' => 'Fakir', 'miskin' => 'Miskin', 'amil' => 'Amil', 'mualaf' => 'Mualaf', 'riqab' => 'Riqab', 'gharimin' => 'Gharimin', 'fisabilillah' => 'Fisabilillah', 'ibnu_sabil' => 'Ibnu Sabil'] as $k => $lbl)
                <button type="button" class="chip" data-pick-asnaf="{{ $k }}">{{ $lbl }}</button>
              @endforeach
            </div>
          </div>

          <div id="wizPenerimaWrap" style="display:none;margin-bottom:16px;padding:14px;border-radius:14px;background:var(--mint-2);border:1px solid var(--mint);">
            <label class="label" style="color:var(--emerald);">Data Penerima Manfaat *</label>
            <div class="grid-2" style="margin-bottom:12px;">
              <button type="button" class="chip on" data-penerima-mode="kolektif" style="text-align:center;">👥 Kolektif / Program</button>
              <button type="button" class="chip" data-penerima-mode="individu" style="text-align:center;">👤 Mustahik Individu</button>
            </div>

            <div id="penerimaKolektifFields" class="grid-2">
              <div>
                <label class="label" for="wizJumlahPenerima">Jumlah Penerima</label>
                <input type="number" name="jumlah_penerima" id="wizJumlahPenerima" class="input" min="1" value="1" />
              </div>
              <div>
                <label class="label" for="wizRingkasanPublik">Ringkasan Publik</label>
                <input type="text" name="penerima_ringkasan_publik" id="wizRingkasanPublik" class="input" placeholder="Mis: 14 Anak Yatim" />
              </div>
            </div>

            <div id="penerimaIndividuFields" style="display:none;">
              <label class="label" for="wizMustahikId">Pilih Mustahik Terdaftar</label>
              <select name="mustahik_id" id="wizMustahikId" class="input">
                <option value="">— Pilih Mustahik —</option>
                @foreach ($mustahiks as $m)
                  <option value="{{ $m->id }}">{{ $m->nama_encrypted }} ({{ ucfirst($m->kategori_asnaf) }} · {{ $m->wilayah_agregat }})</option>
                @endforeach
              </select>
            </div>
          </div>

          <div id="wizMasukAkadWrap" style="margin-bottom:14px;">
            <label class="label">Template Akad Cepat</label>
            <div id="akadTemplates" class="chips"></div>
          </div>

          <div class="field">
            <label class="label" for="wizAkad">Akad Transaksi *</label>
            <input type="text" name="akad" id="wizAkad" class="input" placeholder="Contoh: Infaq Operasional Masjid" required />
          </div>
          <div class="field">
            <label class="label" for="wizKet">Keterangan Detail</label>
            <input type="text" name="keterangan" id="wizKet" class="input" placeholder="Contoh: Kotak Jumat Pekan IV" />
          </div>
        </div>

        <!-- STEP 4 -->
        <div class="wpane" data-pane="4">
          <div class="receipt">
            <div class="receipt-row"><span>Jenis Transaksi</span><b id="sumTipe">-</b></div>
            <div class="receipt-row"><span>Pos Dana Syariat</span><b id="sumPos">-</b></div>
            <div class="receipt-row" id="sumRowKategori" style="display:none;"><span>Kategori Penggunaan</span><b id="sumKategori">-</b></div>
            <div class="receipt-row" id="sumRowDetail" style="display:none;"><span>Detail Pengeluaran</span><b id="sumDetail" style="text-align:right;">-</b></div>
            <div class="receipt-row" id="sumRowAsnaf" style="display:none;"><span>Kategori 8 Asnaf</span><b id="sumAsnaf">-</b></div>
            <div class="receipt-row" id="sumRowPenerima" style="display:none;"><span>Penerima Manfaat</span><b id="sumPenerima">-</b></div>
            <div class="receipt-row"><span>Nominal Pokok</span><b id="sumNominal" class="num" style="font-size:18px;">Rp 0</b></div>
            <div class="receipt-row"><span>Metode Pembayaran</span><b id="sumMetode">-</b></div>
            <div class="receipt-row"><span>Akad</span><b id="sumAkad">-</b></div>
            <div class="receipt-row"><span>Keterangan</span><b id="sumKet">-</b></div>
            <div class="receipt-row" style="background:var(--mint-2);margin:10px -20px -20px;padding:14px 20px;border-radius:0 0 18px 18px;">
              <span>Estimasi Saldo Sesudah</span>
              <b id="sumSaldoAfter" class="num" style="color:var(--emerald);font-size:16px;">Rp 0</b>
            </div>
          </div>
        </div>
      </div>

      <div class="drawer-foot">
        <button type="button" class="btn btn-ghost" id="btnWizPrev" style="visibility:hidden;">← Sebelumnya</button>
        <span id="wizCounter" style="font-size:12px;font-weight:700;color:var(--muted);">Langkah 1 dari 4</span>
        <button type="button" class="btn btn-primary" id="btnWizNext">Lanjut →</button>
        <button type="submit" class="btn btn-gold" id="btnWizSubmit" style="display:none;">✓ Konfirmasi &amp; Simpan</button>
      </div>
    </form>
  </aside>

  <!-- MODAL KOREKSI JURNAL PEMBALIK -->
  <div class="modal-bg" id="modalKoreksi" role="dialog" aria-modal="true">
    <div class="modal-box" style="max-width:460px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <div>
          <h3 class="serif" style="font-size:20px;font-weight:600;">Koreksi Transaksi (Jurnal Pembalik)</h3>
          <div style="font-size:12px;color:var(--muted);">Transaksi asli tidak dihapus demi amanah audit</div>
        </div>
        <button type="button" class="icon-btn" onclick="document.getElementById('modalKoreksi').classList.remove('open')">✕</button>
      </div>

      <div style="background:var(--surface);border:1px solid var(--line);border-radius:14px;padding:14px;margin-bottom:14px;font-size:13px;">
        <div>Transaksi: <strong id="korKet">-</strong></div>
        <div style="margin-top:4px;">Nominal: <strong id="korNom" class="num">-</strong></div>
      </div>

      <form method="POST" id="koreksiForm">
        @csrf
        <div class="field">
          <label class="label" for="alasanKoreksi">Alasan Koreksi *</label>
          <input type="text" name="alasan_koreksi" id="alasanKoreksi" class="input" placeholder="Contoh: Salah input nominal, seharusnya Rp 500.000" required />
        </div>
        <button type="submit" class="btn btn-danger" style="width:100%;padding:12px;">
          ↺ Buat Jurnal Pembalik Sekarang
        </button>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const scrimTx = document.getElementById('scrimTx');
  const modalTx = document.getElementById('modalTx');
  const wizTipe = document.getElementById('wizTipe');
  const wizPosId = document.getElementById('wizPosId');
  const wizKategoriId = document.getElementById('wizKategoriId');
  const wizAsnaf = document.getElementById('wizAsnaf');
  const wizMetode = document.getElementById('wizMetode');
  const wizNominal = document.getElementById('wizNominal');
  const wizAkad = document.getElementById('wizAkad');
  const wizKet = document.getElementById('wizKet');
  const wizJumlahPenerima = document.getElementById('wizJumlahPenerima');
  const wizRingkasanPublik = document.getElementById('wizRingkasanPublik');
  const wizMustahikId = document.getElementById('wizMustahikId');
  const btnWizPrev = document.getElementById('btnWizPrev');
  const btnWizNext = document.getElementById('btnWizNext');
  const btnWizSubmit = document.getElementById('btnWizSubmit');
  const wizCounter = document.getElementById('wizCounter');
  const wizWakafWarn = document.getElementById('wizWakafWarn');

  const kategoriByPos = @json($kategoriByPos);
  const masterOptions = @json($masterOptions);

  let currentStep = 1;
  let penerimaMode = 'kolektif';
  let selectedKategoriObj = null;
  let selectedPosMeta = { id: '', name: '', cat: 'operasional', saldo: 0, abadi: false };

  const akadPresetMap = {
    operasional_masuk: ['Infaq Kotak Jumat', 'Infaq Operasional Masjid', 'Infaq Parkir & Kebersihan'],
    zakat_masuk: ['Zakat Maal', 'Zakat Profesi', 'Zakat Fitrah'],
    wakaf_masuk: ['Wakaf Tunai Produktif', 'Wakaf Pengembangan Area Musafir'],
    sosial_masuk: ['Santunan Anak Yatim', 'Donasi Program Ramah Musafir 24J', 'Dana Tanggap Bencana']
  };

  function fmtRp(n) {
    return 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
  }

  function syncInitialPosMeta() {
    const firstSelected = document.querySelector('[data-pick-pos].on') || document.querySelector('[data-pick-pos]');
    if (firstSelected) {
      selectedPosMeta = {
        id: firstSelected.dataset.pickPos,
        name: firstSelected.dataset.posName,
        cat: firstSelected.dataset.posCat,
        saldo: Number(firstSelected.dataset.posSaldo) || 0,
        abadi: firstSelected.dataset.posAbadi === '1'
      };
      wizPosId.value = firstSelected.dataset.pickPos;
    }
  }
  syncInitialPosMeta();

  function refreshWakafGuard() {
    const isKeluar = wizTipe.value === 'keluar';
    document.querySelectorAll('[data-pick-pos]').forEach(card => {
      card.classList.toggle('locked', isKeluar && card.dataset.posAbadi === '1');
    });
    wizWakafWarn.style.display = (isKeluar && selectedPosMeta.abadi) ? 'block' : 'none';
  }

  function renderDynamicCategoryFields(kat) {
    const wrap = document.getElementById('wizDynamicFieldsWrap');
    const title = document.getElementById('wizDynamicFieldsTitle');
    const grid = document.getElementById('wizDynamicFieldsGrid');

    if (!kat || !Array.isArray(kat.fields) || kat.fields.length === 0) {
      wrap.style.display = 'none';
      grid.innerHTML = '';
      return;
    }

    title.textContent = `Detail Khusus: ${kat.nama} (${kat.jenis})`;
    grid.innerHTML = kat.fields.map(f => {
      const reqAttr = f.required ? 'required' : '';
      const star = f.required ? ' *' : '';
      const opts = f.source && Array.isArray(masterOptions[f.source]) ? masterOptions[f.source] : [];

      if (opts.length > 0) {
        const optionHtml = opts.map((opt, idx) => `<option value="${opt}" ${idx === 0 ? 'selected' : ''}>${opt}</option>`).join('');
        return `<div>
          <label class="label">${f.label}${star}</label>
          <select name="detail_penggunaan[${f.key}]" data-dyn-label="${f.label}" data-dyn-req="${f.required ? '1' : '0'}" class="input dyn-field-input" ${reqAttr}>${optionHtml}</select>
        </div>`;
      }

      const defVal = f.type === 'month' ? new Date().toISOString().slice(0, 7) : (f.type === 'date' ? new Date().toISOString().slice(0, 10) : '');
      return `<div>
        <label class="label">${f.label}${star}</label>
        <input type="${f.type || 'text'}" name="detail_penggunaan[${f.key}]" data-dyn-label="${f.label}" data-dyn-req="${f.required ? '1' : '0'}" class="input dyn-field-input" value="${defVal}" placeholder="Isi ${f.label}..." ${reqAttr} />
      </div>`;
    }).join('');
    wrap.style.display = 'block';
  }

  function renderKategoriChips() {
    const list = kategoriByPos[selectedPosMeta.id] || [];
    const wrap = document.getElementById('wizKategoriChips');
    if (list.length === 0) {
      wrap.innerHTML = '<div style="font-size:12.5px;color:var(--terra);">Belum ada kategori di Master Kategori untuk pos ini.</div>';
      renderDynamicCategoryFields(null);
      return;
    }

    wrap.innerHTML = list.map(k => `
      <button type="button" class="chip ${String(wizKategoriId.value) === String(k.id) ? 'on' : ''}" data-pick-kat="${k.id}">
        ${k.nama}
      </button>
    `).join('');

    wrap.querySelectorAll('[data-pick-kat]').forEach(btn => {
      btn.addEventListener('click', () => {
        const kat = list.find(x => String(x.id) === String(btn.dataset.pickKat));
        selectedKategoriObj = kat || null;
        wizKategoriId.value = kat ? kat.id : '';
        wrap.querySelectorAll('[data-pick-kat]').forEach(b => b.classList.remove('on'));
        btn.classList.add('on');
        if (kat && (!wizAkad.value.trim() || wizAkad.dataset.auto === '1')) {
          wizAkad.value = kat.nama;
          wizAkad.dataset.auto = '1';
        }
        renderDynamicCategoryFields(selectedKategoriObj);
      });
    });

    renderDynamicCategoryFields(selectedKategoriObj);
  }

  function renderStep3Dynamic() {
    const isKeluar = wizTipe.value === 'keluar';
    const isZakat = selectedPosMeta.cat === 'zakat';
    const isSosial = selectedPosMeta.cat === 'sosial';

    document.getElementById('wizKeluarKategoriWrap').style.display = isKeluar ? 'block' : 'none';
    document.getElementById('wizAsnafWrap').style.display = (isKeluar && isZakat) ? 'block' : 'none';
    document.getElementById('wizPenerimaWrap').style.display = (isKeluar && (isZakat || isSosial)) ? 'block' : 'none';
    document.getElementById('wizMasukAkadWrap').style.display = isKeluar ? 'none' : 'block';

    if (isKeluar) {
      renderKategoriChips();
    } else {
      const key = `${selectedPosMeta.cat}_masuk`;
      const list = akadPresetMap[key] || ['Infaq Operasional Masjid', 'Donasi Program Masjid'];
      const wrap = document.getElementById('akadTemplates');
      wrap.innerHTML = list.map(label => `<button type="button" class="chip" data-akad-tpl="${label}">${label}</button>`).join('');
      wrap.querySelectorAll('[data-akad-tpl]').forEach(btn => {
        btn.addEventListener('click', () => {
          wizAkad.value = btn.dataset.akadTpl;
          if (!wizKet.value.trim()) wizKet.value = btn.dataset.akadTpl;
          wrap.querySelectorAll('[data-akad-tpl]').forEach(b => b.classList.remove('on'));
          btn.classList.add('on');
        });
      });
    }
  }

  document.querySelectorAll('[data-pick-asnaf]').forEach(btn => {
    btn.addEventListener('click', () => {
      wizAsnaf.value = btn.dataset.pickAsnaf;
      document.querySelectorAll('[data-pick-asnaf]').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
    });
  });

  document.querySelectorAll('[data-penerima-mode]').forEach(btn => {
    btn.addEventListener('click', () => {
      penerimaMode = btn.dataset.penerimaMode;
      document.querySelectorAll('[data-penerima-mode]').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
      document.getElementById('penerimaKolektifFields').style.display = penerimaMode === 'kolektif' ? 'grid' : 'none';
      document.getElementById('penerimaIndividuFields').style.display = penerimaMode === 'individu' ? 'block' : 'none';
      if (penerimaMode === 'kolektif') wizMustahikId.value = '';
      else wizRingkasanPublik.value = '';
    });
  });

  function renderSummary() {
    const nom = Number(wizNominal.value) || 0;
    const isMasuk = wizTipe.value === 'masuk';
    const isKeluar = !isMasuk;
    document.getElementById('sumTipe').innerHTML = isMasuk
      ? '<span style="color:var(--jade);">📥 Kas Masuk (+)</span>'
      : '<span style="color:var(--terra);">📤 Kas Keluar (-)</span>';
    document.getElementById('sumPos').textContent = selectedPosMeta.name;

    document.getElementById('sumRowKategori').style.display = isKeluar ? 'flex' : 'none';
    document.getElementById('sumKategori').textContent = selectedKategoriObj ? `${selectedKategoriObj.nama} (${selectedKategoriObj.jenis})` : '-';

    const dynPairs = [];
    document.querySelectorAll('.dyn-field-input').forEach(inp => {
      if (inp.value.trim()) dynPairs.push(`${inp.dataset.dynLabel}: ${inp.value.trim()}`);
    });
    document.getElementById('sumRowDetail').style.display = (isKeluar && dynPairs.length > 0) ? 'flex' : 'none';
    document.getElementById('sumDetail').textContent = dynPairs.join(' · ');

    document.getElementById('sumRowAsnaf').style.display = (isKeluar && selectedPosMeta.cat === 'zakat') ? 'flex' : 'none';
    document.getElementById('sumAsnaf').textContent = wizAsnaf.value ? wizAsnaf.value.replace('_', ' ').toUpperCase() : '-';

    const needsPenerima = isKeluar && (selectedPosMeta.cat === 'zakat' || selectedPosMeta.cat === 'sosial');
    document.getElementById('sumRowPenerima').style.display = needsPenerima ? 'flex' : 'none';
    if (needsPenerima) {
      if (penerimaMode === 'individu' && wizMustahikId.selectedIndex > 0) {
        document.getElementById('sumPenerima').textContent = wizMustahikId.options[wizMustahikId.selectedIndex].text;
      } else {
        document.getElementById('sumPenerima').textContent = `${wizRingkasanPublik.value.trim()} (${wizJumlahPenerima.value || 1} penerima)`;
      }
    }

    const sumNomEl = document.getElementById('sumNominal');
    sumNomEl.textContent = (isMasuk ? '+ ' : '- ') + fmtRp(nom);
    sumNomEl.style.color = isMasuk ? 'var(--jade)' : 'var(--terra)';
    document.getElementById('sumMetode').textContent = wizMetode.value.toUpperCase();
    document.getElementById('sumAkad').textContent = wizAkad.value.trim() || '-';
    document.getElementById('sumKet').textContent = wizKet.value.trim() || wizAkad.value.trim() || '-';
    const afterSaldo = isMasuk ? selectedPosMeta.saldo + nom : selectedPosMeta.saldo - nom;
    document.getElementById('sumSaldoAfter').textContent = fmtRp(afterSaldo);
  }

  function goToStep(step) {
    currentStep = step;
    document.querySelectorAll('.wpane').forEach(p => p.classList.toggle('on', Number(p.dataset.pane) === step));
    document.querySelectorAll('[data-step-nav]').forEach(s => {
      const n = Number(s.dataset.stepNav);
      s.classList.toggle('on', n === step);
      s.classList.toggle('done', n < step);
    });
    btnWizPrev.style.visibility = step === 1 ? 'hidden' : 'visible';
    btnWizNext.style.display = step < 4 ? 'inline-flex' : 'none';
    btnWizSubmit.style.display = step === 4 ? 'inline-flex' : 'none';
    wizCounter.textContent = `Langkah ${step} dari 4`;

    if (step === 3) renderStep3Dynamic();
    if (step === 4) renderSummary();
  }

  window.openTxWizard = function () {
    goToStep(1);
    refreshWakafGuard();
    scrimTx.classList.add('open');
    modalTx.classList.add('open');
  };

  window.closeTxWizard = function () {
    scrimTx.classList.remove('open');
    modalTx.classList.remove('open');
  };

  document.querySelectorAll('[data-pick-tipe]').forEach(btn => {
    btn.addEventListener('click', () => {
      const tipe = btn.dataset.pickTipe;
      wizTipe.value = tipe;
      wizKategoriId.value = '';
      selectedKategoriObj = null;
      document.querySelectorAll('[data-pick-tipe]').forEach(b => b.classList.remove('on', 'out'));
      btn.classList.add('on');
      if (tipe === 'keluar') btn.classList.add('out');
      refreshWakafGuard();
    });
  });

  document.querySelectorAll('[data-pick-pos]').forEach(btn => {
    btn.addEventListener('click', () => {
      if (wizTipe.value === 'keluar' && btn.dataset.posAbadi === '1') {
        wizWakafWarn.style.display = 'block';
        return;
      }
      document.querySelectorAll('[data-pick-pos]').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
      wizPosId.value = btn.dataset.pickPos;
      wizKategoriId.value = '';
      selectedKategoriObj = null;
      selectedPosMeta = {
        id: btn.dataset.pickPos,
        name: btn.dataset.posName,
        cat: btn.dataset.posCat,
        saldo: Number(btn.dataset.posSaldo) || 0,
        abadi: btn.dataset.posAbadi === '1'
      };
      wizWakafWarn.style.display = 'none';
    });
  });

  document.querySelectorAll('[data-quick-nom]').forEach(btn => {
    btn.addEventListener('click', () => {
      wizNominal.value = btn.dataset.quickNom;
      document.querySelectorAll('[data-quick-nom]').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
    });
  });

  document.querySelectorAll('[data-pick-metode]').forEach(btn => {
    btn.addEventListener('click', () => {
      wizMetode.value = btn.dataset.pickMetode;
      document.querySelectorAll('[data-pick-metode]').forEach(b => b.classList.remove('on'));
      btn.classList.add('on');
    });
  });

  wizAkad.addEventListener('input', () => { wizAkad.dataset.auto = '0'; });

  btnWizPrev.addEventListener('click', () => {
    if (currentStep > 1) goToStep(currentStep - 1);
  });

  btnWizNext.addEventListener('click', () => {
    if (currentStep === 1 && wizTipe.value === 'keluar' && selectedPosMeta.abadi) {
      wizWakafWarn.style.display = 'block';
      return;
    }
    if (currentStep === 2) {
      const nom = Number(wizNominal.value) || 0;
      if (nom < 1000) {
        alert('Mohon masukkan nominal transaksi minimal Rp 1.000.');
        wizNominal.focus();
        return;
      }
      if (wizTipe.value === 'keluar' && nom > selectedPosMeta.saldo) {
        alert(`Saldo ${selectedPosMeta.name} (${fmtRp(selectedPosMeta.saldo)}) tidak mencukupi.`);
        return;
      }
    }
    if (currentStep === 3) {
      if (wizTipe.value === 'keluar') {
        if (!wizKategoriId.value) {
          alert('Mohon pilih Kategori & Jenis Pengeluaran terlebih dahulu.');
          return;
        }
        const dynInputs = document.querySelectorAll('.dyn-field-input');
        for (const inp of dynInputs) {
          if (inp.dataset.dynReq === '1' && !inp.value.trim()) {
            alert(`Detail "${inp.dataset.dynLabel}" wajib diisi.`);
            inp.focus();
            return;
          }
        }
        if (selectedPosMeta.cat === 'zakat' && !wizAsnaf.value) {
          alert('Untuk Kas Keluar Dana Zakat, wajib memilih kategori 8 Asnaf.');
          return;
        }
        if (selectedPosMeta.cat === 'zakat' || selectedPosMeta.cat === 'sosial') {
          if (penerimaMode === 'individu' && !wizMustahikId.value) {
            alert('Mohon pilih Mustahik / Penerima Manfaat terlebih dahulu.');
            return;
          }
          if (penerimaMode === 'kolektif' && !wizRingkasanPublik.value.trim()) {
            alert('Mohon isi Ringkasan Penerima Manfaat.');
            wizRingkasanPublik.focus();
            return;
          }
        }
      }
      if (!wizAkad.value.trim()) {
        alert('Mohon isi Akad Transaksi terlebih dahulu.');
        wizAkad.focus();
        return;
      }
    }
    if (currentStep < 4) goToStep(currentStep + 1);
  });

  const koreksiBaseUrl = @json(url('/takmir/transaksi'));
  window.openKoreksiModal = function (id, ket, nom) {
    document.getElementById('koreksiForm').action = `${koreksiBaseUrl}/${id}/koreksi`;
    document.getElementById('korKet').textContent = ket;
    document.getElementById('korNom').textContent = nom;
    document.getElementById('alasanKoreksi').value = '';
    document.getElementById('modalKoreksi').classList.add('open');
  };
</script>
@endpush
