<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DisplayConfig;
use App\Models\Masjid;
use App\Services\PublicUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IdentitasMasjidController extends Controller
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
        $displayConfig = DisplayConfig::where('masjid_id', $masjid->id)->first();

        return view('takmir.identitas', compact('masjid', 'displayConfig'));
    }

    public function update(Request $request, PublicUploadService $uploader): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'kota' => ['required', 'string', 'max:100'],
            'no_telp' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:120'],
            'website' => ['nullable', 'string', 'max:150'],
            'nama_bank' => ['nullable', 'string', 'max:80'],
            'no_rekening' => ['nullable', 'string', 'max:60'],
            'atas_nama_rekening' => ['nullable', 'string', 'max:120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'fitur_musafir_24j' => ['nullable', 'boolean'],
            'koreksi_hijriah' => ['required', 'integer', 'in:-1,0,1'],
            'running_text' => ['nullable', 'string', 'max:500'],
            'logo_file' => ['nullable', 'image', 'max:2048'],
            'logo_data' => ['nullable', 'string'],
            'qris_file' => ['nullable', 'image', 'max:2048'],
            'qris_data' => ['nullable', 'string'],
        ]);

        $logoPath = $uploader->saveImage(
            $request->file('logo_file'),
            $validated['logo_data'] ?? null,
            $masjid->id,
            'masjid',
            $masjid->logo_path
        ) ?? $masjid->logo_path;

        $qrisPath = $uploader->saveImage(
            $request->file('qris_file'),
            $validated['qris_data'] ?? null,
            $masjid->id,
            'masjid',
            $masjid->qris_image_path
        ) ?? $masjid->qris_image_path;

        $masjid->update([
            'nama' => trim($validated['nama']),
            'alamat' => trim($validated['alamat']),
            'kota' => trim($validated['kota']),
            'no_telp' => $validated['no_telp'] ?? null,
            'email' => $validated['email'] ?? null,
            'website' => $validated['website'] ?? null,
            'nama_bank' => $validated['nama_bank'] ?? null,
            'no_rekening' => $validated['no_rekening'] ?? null,
            'atas_nama_rekening' => $validated['atas_nama_rekening'] ?? null,
            'latitude' => $validated['latitude'] ?? $masjid->latitude,
            'longitude' => $validated['longitude'] ?? $masjid->longitude,
            'fitur_musafir_24j' => $request->boolean('fitur_musafir_24j'),
            'logo_path' => $logoPath,
            'qris_image_path' => $qrisPath,
        ]);

        DisplayConfig::updateOrCreate(
            ['masjid_id' => $masjid->id],
            [
                'koreksi_hijriah' => (int) $validated['koreksi_hijriah'],
                'running_text' => trim((string) ($validated['running_text'] ?? '')) ?: null,
                'version_hash' => hash('sha256', 'identitas-' . $masjid->id . '-' . now()->timestamp),
            ]
        );

        AuditLog::create([
            'masjid_id' => $masjid->id,
            'user_id' => auth()->id(),
            'aksi' => 'update_identitas_masjid',
            'target_tabel' => 'masjids',
            'target_id' => $masjid->id,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Identitas Masjid berhasil diperbarui. Kop Laporan Jumat, Sidebar & Display TV otomatis tersinkronisasi.');
    }
}

