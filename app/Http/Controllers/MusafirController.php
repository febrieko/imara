<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Masjid;
use App\Models\MusafirKunjungan;
use App\Models\MusafirProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MusafirController extends Controller
{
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
        $q = trim((string) $request->query('q', ''));

        $kunjungans = MusafirKunjungan::with('profile')
            ->where('masjid_id', $masjid->id)
            ->latest('check_in_at')
            ->limit(50)
            ->get();

        if ($q !== '') {
            $needle = Str::lower($q);
            $kunjungans = $kunjungans->filter(function (MusafirKunjungan $k) use ($needle) {
                $p = $k->profile;

                return Str::contains(Str::lower($p?->nama_encrypted ?? ''), $needle)
                    || Str::contains(Str::lower($p?->kota_asal ?? ''), $needle)
                    || Str::contains(Str::lower($k->tujuan_perjalanan ?? ''), $needle);
            })->values();
        }

        $musafirAktif = MusafirKunjungan::where('masjid_id', $masjid->id)
            ->where('status', 'aktif')
            ->count();

        $totalBulanIni = MusafirKunjungan::where('masjid_id', $masjid->id)
            ->whereMonth('check_in_at', now()->month)
            ->whereYear('check_in_at', now()->year)
            ->count();

        $totalMenginap = MusafirKunjungan::where('masjid_id', $masjid->id)
            ->whereMonth('check_in_at', now()->month)
            ->where('keperluan', 'menginap')
            ->count();

        return view('takmir.musafir', compact(
            'masjid',
            'kunjungans',
            'musafirAktif',
            'totalBulanIni',
            'totalMenginap',
            'q'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'nik' => ['required', 'string', 'min:8', 'max:32'],
            'nama' => ['required', 'string', 'max:150'],
            'ttl' => ['nullable', 'string', 'max:120'],
            'jenis_kelamin' => ['nullable', 'string', 'max:25'],
            'kota_asal' => ['nullable', 'string', 'max:120'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'keperluan' => ['required', 'in:menginap,istirahat_singkat'],
            'tujuan_perjalanan' => ['nullable', 'string', 'max:150'],
            'ocr_raw' => ['nullable', 'string', 'max:5000'],
            'foto_identitas_data' => ['nullable', 'string'],
            'foto_wajah_data' => ['nullable', 'string'],
        ]);

        $cleanNik = preg_replace('/\s+/', '', $validated['nik']);
        $nikHash = hash_hmac('sha256', $cleanNik, config('app.key'));

        // Kenali otomatis jika musafir pernah singgah sebelumnya
        $profile = MusafirProfile::firstOrCreate(
            ['masjid_id' => $masjid->id, 'nik_hash' => $nikHash],
            [
                'nik_encrypted' => $cleanNik,
                'nama_encrypted' => $validated['nama'],
                'ttl_encrypted' => $validated['ttl'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
                'kota_asal' => $validated['kota_asal'] ?? 'Luar Kota',
                'alamat_encrypted' => $validated['alamat'] ?? null,
                'no_hp_encrypted' => $validated['no_hp'] ?? null,
            ]
        );

        // Perbarui data jika ada penyempurnaan dari OCR terbaru
        $profile->update([
            'nama_encrypted' => $validated['nama'],
            'ttl_encrypted' => $validated['ttl'] ?: $profile->ttl_encrypted,
            'kota_asal' => $validated['kota_asal'] ?: $profile->kota_asal,
            'alamat_encrypted' => $validated['alamat'] ?: $profile->alamat_encrypted,
            'no_hp_encrypted' => $validated['no_hp'] ?: $profile->no_hp_encrypted,
        ]);

        // Simpan foto KTP & foto wajah secara terenkripsi AES-256 di private storage (luar public_html)
        $ktpPath = $this->storeEncryptedBase64Image($validated['foto_identitas_data'] ?? null, $masjid->id, 'ktp');
        $facePath = $this->storeEncryptedBase64Image($validated['foto_wajah_data'] ?? null, $masjid->id, 'wajah');

        $kunjungan = MusafirKunjungan::create([
            'masjid_id' => $masjid->id,
            'musafir_profile_id' => $profile->id,
            'petugas_id' => auth()->id(),
            'keperluan' => $validated['keperluan'],
            'tujuan_perjalanan' => $validated['tujuan_perjalanan'] ?? '-',
            'foto_identitas_path' => $ktpPath,
            'foto_wajah_path' => $facePath,
            'ocr_raw_encrypted' => $validated['ocr_raw'] ?? null,
            'check_in_at' => now(),
            'status' => 'aktif',
        ]);

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'checkin_musafir',
            'target_tabel' => 'musafir_kunjungans',
            'target_id' => $kunjungan->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Check-in musafir a.n. ' . $validated['nama'] . ' berhasil dicatat (foto identitas & wajah terenkripsi AES-256).');
    }

    public function checkout(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $kunjungan = MusafirKunjungan::where('masjid_id', $masjid->id)->findOrFail($id);

        $kunjungan->update([
            'status' => 'selesai',
            'check_out_at' => now(),
        ]);

        return back()->with('success', 'Check-out musafir berhasil dicatat.');
    }

    public function viewPhoto(Request $request, int $id, string $type): Response
    {
        abort_unless(in_array($type, ['ktp', 'wajah'], true), 404);

        $masjid = $this->currentMasjid();
        $kunjungan = MusafirKunjungan::where('masjid_id', $masjid->id)->findOrFail($id);
        $path = $type === 'ktp' ? $kunjungan->foto_identitas_path : $kunjungan->foto_wajah_path;

        abort_if(! $path || ! Storage::disk('local')->exists($path), 404, 'Berkas foto tidak ditemukan.');

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'view_foto_' . $type . '_musafir',
            'target_tabel' => 'musafir_kunjungans',
            'target_id' => $kunjungan->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        $encryptedPayload = Storage::disk('local')->get($path);
        $dataUri = Crypt::decryptString($encryptedPayload);

        if (preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/', $dataUri, $matches)) {
            return response(base64_decode($matches[2]), 200)
                ->header('Content-Type', $matches[1])
                ->header('Cache-Control', 'no-store, private');
        }

        abort(422, 'Format berkas foto terenkripsi tidak valid.');
    }

    public function laporan(Request $request): View
    {
        $masjid = $this->currentMasjid();
        $mode = $request->query('mode', 'agregat'); // agregat | detail

        $kunjungans = MusafirKunjungan::with('profile')
            ->where('masjid_id', $masjid->id)
            ->latest('check_in_at')
            ->get();

        if ($mode === 'detail') {
            AuditLog::create([
                'masjid_id' => $masjid->id,
                'user_id' => auth()->id(),
                'aksi' => 'view_laporan_musafir_detail',
                'target_tabel' => 'musafir_kunjungans',
                'target_id' => null,
                'ip_address' => $request->ip(),
                'created_at' => now(),
            ]);
        }

        $kotaCounts = $kunjungans
            ->groupBy(fn ($k) => $k->profile?->kota_asal ?: 'Tidak Diketahui')
            ->map->count()
            ->sortDesc();

        return view('takmir.musafir-laporan', compact('masjid', 'kunjungans', 'mode', 'kotaCounts'));
    }

    private function storeEncryptedBase64Image(?string $dataUri, int $masjidId, string $prefix): ?string
    {
        if (! $dataUri || ! str_starts_with($dataUri, 'data:image/')) {
            return null;
        }

        $filename = sprintf('musafir/%d/%s_%s_%s.enc', $masjidId, $prefix, now()->format('Ymd_His'), Str::random(8));
        Storage::disk('local')->put($filename, Crypt::encryptString($dataUri));

        return $filename;
    }
}

