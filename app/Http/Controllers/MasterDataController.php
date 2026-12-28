<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Masjid;
use App\Models\MasterUtilitas;
use App\Models\PengurusMasjid;
use App\Services\PublicUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterDataController extends Controller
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
        $tab = $request->query('tab', 'utilitas'); // utilitas | pengurus | aset

        $utilitas = MasterUtilitas::where('masjid_id', $masjid->id)
            ->orderBy('jenis')
            ->orderBy('nama_label')
            ->get();

        $pengurus = PengurusMasjid::where('masjid_id', $masjid->id)
            ->orderByRaw("CASE peran WHEN 'takmir' THEN 1 WHEN 'marbot' THEN 2 WHEN 'imam' THEN 3 ELSE 4 END")
            ->orderBy('nama')
            ->get();

        $asets = Aset::where('masjid_id', $masjid->id)
            ->orderBy('kode_aset')
            ->get();

        return view('takmir.master', compact('masjid', 'tab', 'utilitas', 'pengurus', 'asets'));
    }

    public function storeUtilitas(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $validated = $request->validate([
            'jenis' => ['required', 'in:listrik,pdam,internet,lainnya'],
            'nama_label' => ['required', 'string', 'max:120'],
            'nomor_pelanggan' => ['required', 'string', 'max:80'],
            'provider_info' => ['nullable', 'string', 'max:120'],
        ]);

        MasterUtilitas::create([
            'masjid_id' => $masjid->id,
            ...$validated,
            'is_active' => true,
        ]);

        return redirect()->route('takmir.master.index', ['tab' => 'utilitas'])
            ->with('success', 'ID Pelanggan Utilitas berhasil disimpan dan siap otomatis muncul saat catat pengeluaran.');
    }

    public function storePengurus(Request $request, PublicUploadService $uploader): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'peran' => ['required', 'in:takmir,marbot,imam,khatib'],
            'jabatan' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'honor_standar' => ['nullable', 'numeric', 'min:0'],
            'foto_file' => ['nullable', 'image', 'max:2048'],
            'foto_data' => ['nullable', 'string'],
        ]);

        $fotoPath = $uploader->saveImage(
            $request->file('foto_file'),
            $validated['foto_data'] ?? null,
            $masjid->id,
            'pengurus'
        );

        PengurusMasjid::create([
            'masjid_id' => $masjid->id,
            'nama' => $validated['nama'],
            'peran' => $validated['peran'],
            'jabatan' => $validated['jabatan'],
            'no_hp' => $validated['no_hp'] ?? null,
            'honor_standar' => $validated['honor_standar'] ?? 0,
            'foto_path' => $fotoPath,
            'is_active' => true,
        ]);

        return redirect()->route('takmir.master.index', ['tab' => 'pengurus'])
            ->with('success', 'Data Master Pengurus / Marbot / Khatib berhasil ditambahkan.');
    }

    public function updateFotoPengurus(Request $request, int $id, PublicUploadService $uploader): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $pengurus = PengurusMasjid::where('masjid_id', $masjid->id)->findOrFail($id);

        $request->validate([
            'foto_file' => ['nullable', 'image', 'max:2048'],
            'foto_data' => ['nullable', 'string'],
        ]);

        $fotoPath = $uploader->saveImage(
            $request->file('foto_file'),
            $request->input('foto_data'),
            $masjid->id,
            'pengurus',
            $pengurus->foto_path
        );

        if ($fotoPath) {
            $pengurus->update(['foto_path' => $fotoPath]);
        }

        return redirect()->route('takmir.master.index', ['tab' => 'pengurus'])
            ->with('success', 'Foto pengurus "' . $pengurus->nama . '" berhasil diperbarui.');
    }

    public function storeAset(Request $request, PublicUploadService $uploader): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $validated = $request->validate([
            'kode_aset' => ['required', 'string', 'max:40'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:60'],
            'lokasi' => ['required', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'kondisi' => ['required', 'in:baik,perlu_perbaikan,rusak'],
            'nilai_perolehan' => ['nullable', 'numeric', 'min:0'],
            'catatan' => ['nullable', 'string', 'max:400'],
            'foto_file' => ['nullable', 'image', 'max:2048'],
            'foto_data' => ['nullable', 'string'],
        ]);

        $existing = Aset::where('masjid_id', $masjid->id)
            ->where('kode_aset', strtoupper(trim($validated['kode_aset'])))
            ->first();

        $fotoPath = $uploader->saveImage(
            $request->file('foto_file'),
            $validated['foto_data'] ?? null,
            $masjid->id,
            'aset',
            $existing?->foto_path
        ) ?? $existing?->foto_path;

        Aset::updateOrCreate(
            ['masjid_id' => $masjid->id, 'kode_aset' => strtoupper(trim($validated['kode_aset']))],
            [
                'nama_barang' => $validated['nama_barang'],
                'kategori' => $validated['kategori'],
                'lokasi' => $validated['lokasi'],
                'jumlah' => $validated['jumlah'],
                'kondisi' => $validated['kondisi'],
                'foto_path' => $fotoPath,
                'nilai_perolehan' => $validated['nilai_perolehan'] ?? 0,
                'catatan' => $validated['catatan'] ?? null,
            ]
        );

        return redirect()->route('takmir.master.index', ['tab' => 'aset'])
            ->with('success', 'Data Master Aset Barang Masjid berhasil disimpan.');
    }

    public function updateFotoAset(Request $request, int $id, PublicUploadService $uploader): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $aset = Aset::where('masjid_id', $masjid->id)->findOrFail($id);

        $request->validate([
            'foto_file' => ['nullable', 'image', 'max:2048'],
            'foto_data' => ['nullable', 'string'],
        ]);

        $fotoPath = $uploader->saveImage(
            $request->file('foto_file'),
            $request->input('foto_data'),
            $masjid->id,
            'aset',
            $aset->foto_path
        );

        if ($fotoPath) {
            $aset->update(['foto_path' => $fotoPath]);
        }

        return redirect()->route('takmir.master.index', ['tab' => 'aset'])
            ->with('success', 'Foto inventaris "' . $aset->nama_barang . '" berhasil diperbarui.');
    }

    public function updateKondisiAset(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $validated = $request->validate([
            'kondisi' => ['required', 'in:baik,perlu_perbaikan,rusak'],
        ]);

        $aset = Aset::where('masjid_id', $masjid->id)->findOrFail($id);
        $aset->update(['kondisi' => $validated['kondisi']]);

        return redirect()->route('takmir.master.index', ['tab' => 'aset'])
            ->with('success', 'Kondisi aset "' . $aset->nama_barang . '" diperbarui.');
    }
}
