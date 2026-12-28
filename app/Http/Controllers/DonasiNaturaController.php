<?php

namespace App\Http\Controllers;

use App\Models\DonasiNatura;
use App\Models\Masjid;
use App\Models\ProgramMasjid;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonasiNaturaController extends Controller
{
    public const KATEGORIS = [
        'makanan_jadi' => '🍱 Makanan Jadi (Nasi/Takjil)',
        'minuman' => '🥤 Minuman (Air/Teh/Kopi)',
        'bahan_masakan' => '🥬 Bahan Masakan (Sayur/Beras/Lauk)',
        'lainnya' => '📦 Barang / Lainnya',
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
        $programId = (string) $request->query('program_id', 'semua');
        $status = (string) $request->query('status', 'semua');

        $activePrograms = ProgramMasjid::where('masjid_id', $masjid->id)
            ->where('is_active', true)
            ->orderBy('nama_program')
            ->get();

        $allPrograms = ProgramMasjid::where('masjid_id', $masjid->id)
            ->orderBy('nama_program')
            ->get();

        $query = DonasiNatura::with('programMasjid')
            ->where('masjid_id', $masjid->id)
            ->latest('diterima_pada');

        if ($programId !== 'semua' && is_numeric($programId)) {
            $query->where('program_masjid_id', (int) $programId);
        }

        if ($status !== 'semua' && in_array($status, ['diterima', 'diolah', 'disalurkan'], true)) {
            $query->where('status', $status);
        }

        $items = $query->limit(60)->get();

        $bulanIni = DonasiNatura::where('masjid_id', $masjid->id)
            ->whereMonth('diterima_pada', now()->month)
            ->whereYear('diterima_pada', now()->year)
            ->get();

        $stats = [
            'total_donasi' => $bulanIni->count(),
            'makanan_porsi' => $bulanIni->where('kategori_barang', 'makanan_jadi')->sum('jumlah'),
            'bahan_kg' => $bulanIni->where('kategori_barang', 'bahan_masakan')->where('satuan', 'Kg')->sum('jumlah'),
            'minuman_dus' => $bulanIni->where('kategori_barang', 'minuman')->sum('jumlah'),
            'estimasi_total' => $bulanIni->sum('estimasi_nilai'),
        ];

        $kategoris = self::KATEGORIS;

        return view('takmir.natura', compact(
            'masjid',
            'items',
            'stats',
            'activePrograms',
            'allPrograms',
            'kategoris',
            'programId',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'program_masjid_id' => ['required', 'integer', 'exists:program_masjids,id'],
            'kategori_barang' => ['required', 'in:' . implode(',', array_keys(self::KATEGORIS))],
            'nama_item' => ['required', 'string', 'max:150'],
            'jumlah' => ['required', 'numeric', 'min:0.1'],
            'satuan' => ['required', 'string', 'max:30'],
            'nama_donatur' => ['nullable', 'string', 'max:120'],
            'no_hp_donatur' => ['nullable', 'string', 'max:30'],
            'estimasi_nilai' => ['nullable', 'numeric', 'min:0'],
            'catatan_penyaluran' => ['nullable', 'string', 'max:250'],
        ]);

        $program = ProgramMasjid::where('masjid_id', $masjid->id)
            ->where('is_active', true)
            ->findOrFail($validated['program_masjid_id']);

        DonasiNatura::create([
            'masjid_id' => $masjid->id,
            'petugas_id' => auth()->id(),
            'program_masjid_id' => $program->id,
            'program' => $program->kode_program,
            'kategori_barang' => $validated['kategori_barang'],
            'nama_item' => $validated['nama_item'],
            'jumlah' => $validated['jumlah'],
            'satuan' => $validated['satuan'],
            'nama_donatur' => trim((string) ($validated['nama_donatur'] ?? '')) ?: 'Hamba Allah',
            'no_hp_donatur' => $validated['no_hp_donatur'] ?? null,
            'estimasi_nilai' => $validated['estimasi_nilai'] ?? 0,
            'status' => 'diterima',
            'catatan_penyaluran' => $validated['catatan_penyaluran'] ?? null,
            'diterima_pada' => now(),
        ]);

        return back()->with('success', 'Donasi natura (' . $validated['nama_item'] . ' — ' . $validated['jumlah'] . ' ' . $validated['satuan'] . ') untuk program "' . $program->nama_program . '" berhasil dicatat.');
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $validated = $request->validate([
            'status' => ['required', 'in:diterima,diolah,disalurkan'],
            'catatan_penyaluran' => ['nullable', 'string', 'max:250'],
        ]);

        $item = DonasiNatura::where('masjid_id', $masjid->id)->findOrFail($id);
        $item->update([
            'status' => $validated['status'],
            'catatan_penyaluran' => $validated['catatan_penyaluran'] ?: $item->catatan_penyaluran,
            'disalurkan_pada' => $validated['status'] === 'disalurkan' ? now() : $item->disalurkan_pada,
        ]);

        return back()->with('success', 'Status donasi "' . $item->nama_item . '" diperbarui menjadi ' . strtoupper($validated['status']) . '.');
    }
}
