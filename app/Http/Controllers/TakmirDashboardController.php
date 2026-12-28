<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\AuditLog;
use App\Models\DisplayConfig;
use App\Models\DonasiNatura;
use App\Models\KategoriPenggunaan;
use App\Models\Masjid;
use App\Models\MasterUtilitas;
use App\Models\MusafirKunjungan;
use App\Models\Mustahik;
use App\Models\PengurusMasjid;
use App\Models\PosDana;
use App\Models\Transaksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TakmirDashboardController extends Controller
{
    private function currentMasjid(): Masjid
    {
        if (auth()->check() && auth()->user()->masjid_id) {
            return Masjid::findOrFail(auth()->user()->masjid_id);
        }

        return Masjid::where('slug', 'al-falah-gadang')->firstOrFail();
    }

    public function index(): View
    {
        $masjid = $this->currentMasjid();

        $posDanas = PosDana::with('kategoriPenggunaans')
            ->where('masjid_id', $masjid->id)
            ->orderByRaw("CASE kategori_syariah WHEN 'operasional' THEN 1 WHEN 'zakat' THEN 2 WHEN 'wakaf' THEN 3 ELSE 4 END")
            ->get();

        $transaksis = Transaksi::with(['posDana', 'kategoriPenggunaan', 'mustahik'])
            ->where('masjid_id', $masjid->id)
            ->latest('tanggal_transaksi')
            ->limit(10)
            ->get();

        $mustahiks = Mustahik::where('masjid_id', $masjid->id)
            ->orderBy('status_verifikasi')
            ->get();

        // Hitung arus masuk per pos dana (30 hari terakhir) untuk grafik batang
        $inflowByCategory = Transaksi::select('pos_danas.kategori_syariah', DB::raw('SUM(transaksis.nominal_pokok) as total'))
            ->join('pos_danas', 'transaksis.pos_dana_id', '=', 'pos_danas.id')
            ->where('transaksis.masjid_id', $masjid->id)
            ->where('transaksis.tipe', 'masuk')
            ->where('transaksis.status', 'terverifikasi')
            ->groupBy('pos_danas.kategori_syariah')
            ->pluck('total', 'kategori_syariah');

        $maxInflow = max(1, (float) $inflowByCategory->max());

        $musafirAktif = MusafirKunjungan::where('masjid_id', $masjid->id)
            ->where('status', 'aktif')
            ->count();

        $mustahikMenunggu = Mustahik::where('masjid_id', $masjid->id)
            ->where('status_verifikasi', 'menunggu')
            ->count();

        $displayConfig = DisplayConfig::where('masjid_id', $masjid->id)->first();

        $kategoriByPos = $posDanas->mapWithKeys(fn ($p) => [
            $p->id => $p->kategoriPenggunaans->map(fn ($k) => [
                'id' => $k->id,
                'jenis' => $k->jenis_pengeluaran,
                'nama' => $k->nama_kategori,
                'fields' => $k->field_schema_json ?? [],
            ])->values()->all(),
        ])->all();

        $utilitasAll = MasterUtilitas::where('masjid_id', $masjid->id)->where('is_active', true)->get();
        $pengurusAll = PengurusMasjid::where('masjid_id', $masjid->id)->where('is_active', true)->get();
        $asetsAll = Aset::where('masjid_id', $masjid->id)->orderBy('kode_aset')->get();

        $masterOptions = [
            'utilitas_listrik' => $utilitasAll->where('jenis', 'listrik')
                ->map(fn ($u) => $u->nomor_pelanggan . ' — ' . $u->nama_label . ($u->provider_info ? ' (' . $u->provider_info . ')' : ''))
                ->values()->all(),
            'utilitas_pdam' => $utilitasAll->where('jenis', 'pdam')
                ->map(fn ($u) => $u->nomor_pelanggan . ' — ' . $u->nama_label)
                ->values()->all(),
            'utilitas_internet' => $utilitasAll->where('jenis', 'internet')
                ->map(fn ($u) => $u->nomor_pelanggan . ' — ' . $u->nama_label . ($u->provider_info ? ' (' . $u->provider_info . ')' : ''))
                ->values()->all(),
            'master_marbot' => $pengurusAll->where('peran', 'marbot')
                ->map(fn ($p) => $p->nama . ' (' . $p->jabatan . ')')
                ->values()->all(),
            'master_khatib' => $pengurusAll->whereIn('peran', ['khatib', 'imam'])
                ->map(fn ($p) => $p->nama . ' (' . $p->jabatan . ')')
                ->values()->all(),
            'master_aset' => $asetsAll
                ->map(fn ($a) => $a->kode_aset . ' · ' . $a->nama_barang . ' (' . $a->lokasi . ')')
                ->values()->all(),
        ];

        return view('takmir.dashboard', compact(
            'masjid',
            'posDanas',
            'kategoriByPos',
            'masterOptions',
            'transaksis',
            'mustahiks',
            'inflowByCategory',
            'maxInflow',
            'musafirAktif',
            'mustahikMenunggu',
            'displayConfig'
        ));
    }

    public function storeKategoriPenggunaan(Request $request): JsonResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'pos_dana_id' => ['required', 'integer', 'exists:pos_danas,id'],
            'nama_kategori' => ['required', 'string', 'min:3', 'max:120'],
        ]);

        PosDana::where('masjid_id', $masjid->id)->findOrFail($validated['pos_dana_id']);

        $kategori = KategoriPenggunaan::firstOrCreate(
            [
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $validated['pos_dana_id'],
                'nama_kategori' => trim($validated['nama_kategori']),
            ],
            ['is_active' => true]
        );

        return response()->json([
            'id' => $kategori->id,
            'pos_dana_id' => $kategori->pos_dana_id,
            'nama_kategori' => $kategori->nama_kategori,
        ], 201);
    }

    public function storeTransaksi(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'pos_dana_id' => ['required', 'integer', 'exists:pos_danas,id'],
            'kategori_penggunaan_id' => ['nullable', 'integer', 'exists:kategori_penggunaans,id'],
            'mustahik_id' => ['nullable', 'integer', 'exists:mustahiks,id'],
            'asnaf_kategori' => ['nullable', 'in:fakir,miskin,amil,mualaf,riqab,gharimin,fisabilillah,ibnu_sabil'],
            'jumlah_penerima' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'penerima_ringkasan_publik' => ['nullable', 'string', 'max:180'],
            'detail_penggunaan' => ['nullable', 'array'],
            'detail_penggunaan.*' => ['nullable', 'string', 'max:200'],
            'tipe' => ['required', 'in:masuk,keluar'],
            'akad' => ['required', 'string', 'max:150'],
            'nominal_pokok' => ['required', 'numeric', 'min:1000'],
            'metode_bayar' => ['required', 'in:tunai,qris,transfer'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            DB::transaction(function () use ($masjid, $validated, $request) {
                $pos = PosDana::where('masjid_id', $masjid->id)
                    ->where('id', $validated['pos_dana_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($validated['tipe'] === 'keluar' && $pos->pokok_abadi) {
                    throw new \RuntimeException('Aturan Syariat: Pokok Dana Wakaf bersifat abadi dan tidak dapat ditarik langsung.');
                }

                if ($validated['tipe'] === 'keluar' && empty($validated['kategori_penggunaan_id'])) {
                    throw new \RuntimeException('Mohon pilih Kategori Penggunaan untuk transaksi Kas Keluar.');
                }

                $detailPenggunaanClean = null;
                if ($validated['tipe'] === 'keluar' && ! empty($validated['kategori_penggunaan_id'])) {
                    $kategori = KategoriPenggunaan::where('masjid_id', $masjid->id)
                        ->where('pos_dana_id', $pos->id)
                        ->findOrFail($validated['kategori_penggunaan_id']);

                    $schema = $kategori->field_schema_json ?? [];
                    $submitted = $validated['detail_penggunaan'] ?? [];
                    $detailMap = [];

                    foreach ($schema as $field) {
                        $key = $field['key'] ?? '';
                        $label = $field['label'] ?? $key;
                        $val = trim((string) ($submitted[$key] ?? ''));
                        if (! empty($field['required']) && $val === '') {
                            throw new \RuntimeException('Detail "' . $label . '" wajib diisi untuk kategori ' . $kategori->nama_kategori . '.');
                        }
                        if ($val !== '') {
                            $detailMap[$label] = $val;
                        }
                    }

                    if (! empty($detailMap)) {
                        $detailPenggunaanClean = $detailMap;
                    }
                }

                if ($validated['tipe'] === 'keluar' && $pos->kategori_syariah === 'zakat') {
                    if (empty($validated['asnaf_kategori'])) {
                        throw new \RuntimeException('Kas Keluar Dana Zakat wajib memilih kategori 8 Asnaf.');
                    }
                    if (empty($validated['mustahik_id']) && empty($validated['penerima_ringkasan_publik'])) {
                        throw new \RuntimeException('Kas Keluar Dana Zakat wajib mencantumkan penerima manfaat (Mustahik atau Ringkasan Kolektif).');
                    }
                }

                if ($validated['tipe'] === 'keluar' && $pos->kategori_syariah === 'sosial') {
                    if (empty($validated['mustahik_id']) && empty($validated['penerima_ringkasan_publik'])) {
                        throw new \RuntimeException('Kas Keluar Dana Sosial / Santunan Yatim wajib mencantumkan data penerima manfaat.');
                    }
                }

                if ($validated['tipe'] === 'keluar' && (float) $pos->saldo_saat_ini < (float) $validated['nominal_pokok']) {
                    throw new \RuntimeException('Saldo pada pos dana "' . $pos->nama_pos . '" tidak mencukupi.');
                }

                $ringkasanPublik = $validated['penerima_ringkasan_publik'] ?? null;
                $jumlahPenerima = $validated['jumlah_penerima'] ?? null;

                if (! empty($validated['mustahik_id'])) {
                    $mustahik = Mustahik::where('masjid_id', $masjid->id)->findOrFail($validated['mustahik_id']);
                    $jumlahPenerima = $jumlahPenerima ?: 1;
                    $ringkasanPublik = $ringkasanPublik ?: ('1 KK Penerima (' . $mustahik->wilayah_agregat . ')');
                }

                $tx = Transaksi::create([
                    'masjid_id' => $masjid->id,
                    'pos_dana_id' => $pos->id,
                    'kategori_penggunaan_id' => $validated['tipe'] === 'keluar' ? ($validated['kategori_penggunaan_id'] ?? null) : null,
                    'mustahik_id' => $validated['tipe'] === 'keluar' ? ($validated['mustahik_id'] ?? null) : null,
                    'asnaf_kategori' => $validated['tipe'] === 'keluar' ? ($validated['asnaf_kategori'] ?? null) : null,
                    'jumlah_penerima' => $validated['tipe'] === 'keluar' ? $jumlahPenerima : null,
                    'penerima_ringkasan_publik' => $validated['tipe'] === 'keluar' ? $ringkasanPublik : null,
                    'detail_penggunaan_json' => $validated['tipe'] === 'keluar' ? $detailPenggunaanClean : null,
                    'user_id' => auth()->id(),
                    'tipe' => $validated['tipe'],
                    'akad' => $validated['akad'],
                    'nominal_pokok' => $validated['nominal_pokok'],
                    'biaya_admin' => 0,
                    'penanggung_admin' => 'tidak_ada',
                    'metode_bayar' => $validated['metode_bayar'],
                    'status' => 'terverifikasi',
                    'keterangan' => $validated['keterangan'] ?: $validated['akad'],
                    'tanggal_transaksi' => now(),
                ]);

                if ($validated['tipe'] === 'masuk') {
                    $pos->increment('saldo_saat_ini', $validated['nominal_pokok']);
                } else {
                    $pos->decrement('saldo_saat_ini', $validated['nominal_pokok']);
                }

                // Perbarui version_hash agar Display TV (Smart Polling) otomatis memuat saldo terbaru
                DisplayConfig::where('masjid_id', $masjid->id)->update([
                    'version_hash' => hash('sha256', 'tx-' . $tx->id . '-' . now()->timestamp),
                ]);

                AuditLog::create([
                    'masjid_id' => $masjid->id,
                    'user_id' => auth()->id(),
                    'aksi' => 'catat_transaksi_' . $validated['tipe'],
                    'target_tabel' => 'transaksis',
                    'target_id' => $tx->id,
                    'ip_address' => $request->ip(),
                    'created_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return back()->with('success', 'Transaksi berhasil dicatat ke buku kas terpisah sesuai akad.');
    }

    public function koreksiTransaksi(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'alasan_koreksi' => ['required', 'string', 'min:5', 'max:300'],
        ]);

        try {
            DB::transaction(function () use ($masjid, $id, $validated, $request) {
                $original = Transaksi::where('masjid_id', $masjid->id)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($original->is_dikoreksi || $original->koreksi_dari_id !== null) {
                    throw new \RuntimeException('Transaksi ini sudah dikoreksi atau merupakan jurnal pembalik.');
                }

                $pos = PosDana::where('masjid_id', $masjid->id)
                    ->where('id', $original->pos_dana_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $reversalTipe = $original->tipe === 'masuk' ? 'keluar' : 'masuk';

                if ($reversalTipe === 'keluar' && (float) $pos->saldo_saat_ini < (float) $original->nominal_pokok) {
                    throw new \RuntimeException('Saldo pos dana tidak mencukupi untuk membuat jurnal pembalik.');
                }

                $reversal = Transaksi::create([
                    'masjid_id' => $masjid->id,
                    'pos_dana_id' => $pos->id,
                    'koreksi_dari_id' => $original->id,
                    'kategori_penggunaan_id' => $original->kategori_penggunaan_id,
                    'mustahik_id' => $original->mustahik_id,
                    'asnaf_kategori' => $original->asnaf_kategori,
                    'jumlah_penerima' => $original->jumlah_penerima,
                    'penerima_ringkasan_publik' => $original->penerima_ringkasan_publik,
                    'detail_penggunaan_json' => $original->detail_penggunaan_json,
                    'user_id' => auth()->id(),
                    'tipe' => $reversalTipe,
                    'akad' => 'Koreksi / Jurnal Pembalik #' . $original->id,
                    'nominal_pokok' => $original->nominal_pokok,
                    'biaya_admin' => 0,
                    'penanggung_admin' => 'tidak_ada',
                    'metode_bayar' => $original->metode_bayar,
                    'status' => 'terverifikasi',
                    'keterangan' => 'Jurnal Pembalik #' . $original->id . ' — Alasan: ' . trim($validated['alasan_koreksi']),
                    'tanggal_transaksi' => now(),
                ]);

                $original->update(['is_dikoreksi' => true]);

                if ($reversalTipe === 'masuk') {
                    $pos->increment('saldo_saat_ini', $original->nominal_pokok);
                } else {
                    $pos->decrement('saldo_saat_ini', $original->nominal_pokok);
                }

                DisplayConfig::where('masjid_id', $masjid->id)->update([
                    'version_hash' => hash('sha256', 'koreksi-' . $reversal->id . '-' . now()->timestamp),
                ]);

                AuditLog::create([
                    'masjid_id' => $masjid->id,
                    'user_id' => auth()->id(),
                    'aksi' => 'koreksi_transaksi_pembalik',
                    'target_tabel' => 'transaksis',
                    'target_id' => $original->id,
                    'ip_address' => $request->ip(),
                    'created_at' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Jurnal pembalik berhasil dicatat. Saldo pos dana telah disesuaikan dan tercatat di Audit Log.');
    }

    public function toggleLive(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $config = DisplayConfig::where('masjid_id', $masjid->id)->firstOrFail();

        $newState = ! $config->live_mode_aktif;
        $config->update([
            'live_mode_aktif' => $newState,
            'version_hash' => hash('sha256', 'live-' . ($newState ? '1' : '0') . '-' . now()->timestamp),
        ]);

        return back()->with(
            'success',
            $newState
                ? 'Mode LIVE KAJIAN diaktifkan! Display TV & Widget Website akan otomatis tersinkronisasi.'
                : 'Mode LIVE KAJIAN dihentikan. Display TV kembali ke mode normal.'
        );
    }

    public function laporanJumat(): View
    {
        $masjid = $this->currentMasjid();
        $posDanas = PosDana::where('masjid_id', $masjid->id)
            ->orderByRaw("CASE kategori_syariah WHEN 'operasional' THEN 1 WHEN 'zakat' THEN 2 WHEN 'wakaf' THEN 3 ELSE 4 END")
            ->get();

        $transaksis = Transaksi::with('posDana')
            ->where('masjid_id', $masjid->id)
            ->latest('tanggal_transaksi')
            ->limit(15)
            ->get();

        $totalMustahikDisetujui = Mustahik::where('masjid_id', $masjid->id)
            ->where('status_verifikasi', 'disetujui')
            ->count();

        $totalMusafirBulanIni = MusafirKunjungan::where('masjid_id', $masjid->id)
            ->whereMonth('check_in_at', now()->month)
            ->count();

        $donasiNaturas = DonasiNatura::with('programMasjid')
            ->where('masjid_id', $masjid->id)
            ->whereMonth('diterima_pada', now()->month)
            ->latest('diterima_pada')
            ->get();

        return view('takmir.laporan-jumat', compact(
            'masjid',
            'posDanas',
            'transaksis',
            'totalMustahikDisetujui',
            'totalMusafirBulanIni',
            'donasiNaturas'
        ));
    }
}

