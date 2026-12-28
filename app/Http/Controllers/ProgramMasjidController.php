<?php

namespace App\Http\Controllers;

use App\Models\Masjid;
use App\Models\ProgramMasjid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProgramMasjidController extends Controller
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

        $programs = ProgramMasjid::where('masjid_id', $masjid->id)
            ->withCount(['donasiNaturas', 'transaksis'])
            ->orderByDesc('is_active')
            ->orderBy('nama_program')
            ->get();

        return view('takmir.program', compact('masjid', 'programs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'nama_program' => ['required', 'string', 'min:3', 'max:120'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ]);

        $baseKode = Str::slug($validated['nama_program'], '_');
        $kode = $baseKode;
        $counter = 2;
        while (ProgramMasjid::where('masjid_id', $masjid->id)->where('kode_program', $kode)->exists()) {
            $kode = $baseKode . '_' . $counter++;
        }

        ProgramMasjid::create([
            'masjid_id' => $masjid->id,
            'kode_program' => $kode,
            'nama_program' => trim($validated['nama_program']),
            'deskripsi' => trim((string) ($validated['deskripsi'] ?? '')) ?: null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Program masjid "' . $validated['nama_program'] . '" berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $program = ProgramMasjid::where('masjid_id', $masjid->id)->findOrFail($id);

        $validated = $request->validate([
            'nama_program' => ['required', 'string', 'min:3', 'max:120'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
        ]);

        $program->update([
            'nama_program' => trim($validated['nama_program']),
            'deskripsi' => trim((string) ($validated['deskripsi'] ?? '')) ?: null,
        ]);

        return back()->with('success', 'Nama/detail program berhasil diperbarui menjadi "' . $program->nama_program . '".');
    }

    public function toggleActive(int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $program = ProgramMasjid::where('masjid_id', $masjid->id)->findOrFail($id);

        $program->update(['is_active' => ! $program->is_active]);

        return back()->with(
            'success',
            'Program "' . $program->nama_program . '" berhasil ' . ($program->is_active ? 'diaktifkan.' : 'dinonaktifkan (riwayat transaksi tetap terjaga).')
        );
    }

    public function destroy(int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $program = ProgramMasjid::where('masjid_id', $masjid->id)->findOrFail($id);

        if ($program->hasTransactions()) {
            return back()->with(
                'error',
                'Program "' . $program->nama_program . '" sudah memiliki transaksi sehingga tidak dapat dihapus. Anda hanya dapat mengganti namanya atau menonaktifkannya.'
            );
        }

        $nama = $program->nama_program;
        $program->delete();

        return back()->with('success', 'Program "' . $nama . '" (belum memiliki transaksi) berhasil dihapus.');
    }
}

