<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Masjid;
use App\Models\Mustahik;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MustahikController extends Controller
{
    public const KATEGORI_LIST = [
        'fakir' => 'Fakir (Asnaf)',
        'miskin' => 'Miskin (Asnaf)',
        'amil' => 'Amil (Asnaf)',
        'mualaf' => 'Mualaf (Asnaf)',
        'riqab' => 'Riqab (Asnaf)',
        'gharimin' => 'Gharimin (Asnaf)',
        'fisabilillah' => 'Fisabilillah (Asnaf)',
        'ibnu_sabil' => 'Ibnu Sabil (Asnaf)',
        'yatim_sosial' => 'Anak Yatim / Sosial',
    ];

    private function currentMasjid(): Masjid
    {
        if (auth()->check() && auth()->user()->masjid_id) {
            return Masjid::findOrFail(auth()->user()->masjid_id);
        }

        return Masjid::where('slug', 'al-falah-gadang')->firstOrFail();
    }

    public function index(Request $request): View
    {
        $masjid = $this->currentMasjid();
        $status = (string) $request->query('status', 'semua');
        $kategori = (string) $request->query('kategori', 'semua');
        $q = trim((string) $request->query('q', ''));

        $query = Mustahik::where('masjid_id', $masjid->id)->latest();

        if ($status !== 'semua' && in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status_verifikasi', $status);
        }

        if ($kategori !== 'semua' && array_key_exists($kategori, self::KATEGORI_LIST)) {
            $query->where('kategori_asnaf', $kategori);
        }

        $mustahiks = $query->get();

        if ($q !== '') {
            $needle = Str::lower($q);
            $mustahiks = $mustahiks->filter(function (Mustahik $m) use ($needle) {
                return Str::contains(Str::lower($m->nama_encrypted ?? ''), $needle)
                    || Str::contains(Str::lower($m->wilayah_agregat ?? ''), $needle)
                    || Str::contains(Str::lower($m->alamat_encrypted ?? ''), $needle);
            })->values();
        }

        $all = Mustahik::where('masjid_id', $masjid->id)->get(['id', 'status_verifikasi', 'kategori_asnaf']);
        $stats = [
            'total' => $all->count(),
            'disetujui' => $all->where('status_verifikasi', 'disetujui')->count(),
            'menunggu' => $all->where('status_verifikasi', 'menunggu')->count(),
            'yatim' => $all->where('kategori_asnaf', 'yatim_sosial')->count(),
        ];

        $bantuanCounts = Transaksi::where('masjid_id', $masjid->id)
            ->whereNotNull('mustahik_id')
            ->selectRaw('mustahik_id, COUNT(*) as jml, SUM(nominal_pokok) as total_nominal')
            ->groupBy('mustahik_id')
            ->get()
            ->keyBy('mustahik_id');

        $kategoriList = self::KATEGORI_LIST;

        return view('takmir.mustahik', compact(
            'masjid',
            'mustahiks',
            'stats',
            'bantuanCounts',
            'kategoriList',
            'status',
            'kategori',
            'q'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'nik' => ['required', 'string', 'min:8', 'max:32'],
            'nama' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'wilayah_agregat' => ['required', 'string', 'max:100'],
            'kategori_asnaf' => ['required', 'in:' . implode(',', array_keys(self::KATEGORI_LIST))],
            'status_verifikasi' => ['required', 'in:menunggu,disetujui'],
        ]);

        $cleanNik = preg_replace('/\s+/', '', $validated['nik']);
        $nikHash = hash_hmac('sha256', $cleanNik, config('app.key'));

        $exists = Mustahik::where('masjid_id', $masjid->id)
            ->where('nik_hash', $nikHash)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Penerima manfaat dengan NIK tersebut sudah terdaftar di sistem masjid ini.')->withInput();
        }

        $mustahik = Mustahik::create([
            'masjid_id' => $masjid->id,
            'nik_encrypted' => $cleanNik,
            'nik_hash' => $nikHash,
            'nama_encrypted' => $validated['nama'],
            'alamat_encrypted' => $validated['alamat'],
            'wilayah_agregat' => $validated['wilayah_agregat'],
            'kategori_asnaf' => $validated['kategori_asnaf'],
            'status_verifikasi' => $validated['status_verifikasi'],
            'diverifikasi_oleh' => $validated['status_verifikasi'] === 'disetujui' ? auth()->id() : null,
        ]);

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'tambah_mustahik',
            'target_tabel' => 'mustahiks',
            'target_id' => $mustahik->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Data penerima manfaat berhasil ditambahkan (identitas dienkripsi AES-256).');
    }

    public function verify(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:disetujui,ditolak,menunggu'],
        ]);

        $mustahik = Mustahik::where('masjid_id', $masjid->id)->findOrFail($id);
        $mustahik->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'diverifikasi_oleh' => auth()->id(),
        ]);

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'verifikasi_mustahik_' . $validated['status_verifikasi'],
            'target_tabel' => 'mustahiks',
            'target_id' => $mustahik->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Status verifikasi penerima manfaat berhasil diperbarui.');
    }

    public function show(Request $request, int $id): View
    {
        $masjid = $this->currentMasjid();
        $mustahik = Mustahik::where('masjid_id', $masjid->id)->findOrFail($id);

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'view_detail_mustahik',
            'target_tabel' => 'mustahiks',
            'target_id' => $mustahik->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        $riwayatBantuan = Transaksi::with(['posDana', 'kategoriPenggunaan'])
            ->where('masjid_id', $masjid->id)
            ->where('mustahik_id', $mustahik->id)
            ->latest('tanggal_transaksi')
            ->get();

        $kategoriList = self::KATEGORI_LIST;

        return view('takmir.mustahik-detail', compact('masjid', 'mustahik', 'riwayatBantuan', 'kategoriList'));
    }
}

