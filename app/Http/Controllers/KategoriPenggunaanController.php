<?php

namespace App\Http\Controllers;

use App\Models\KategoriPenggunaan;
use App\Models\Masjid;
use App\Models\PosDana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KategoriPenggunaanController extends Controller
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
        $selectedPos = $request->query('pos', 'all');

        $posDanas = PosDana::where('masjid_id', $masjid->id)
            ->where('pokok_abadi', false)
            ->orderByRaw("CASE kategori_syariah WHEN 'operasional' THEN 1 WHEN 'zakat' THEN 2 ELSE 3 END")
            ->get();

        $query = KategoriPenggunaan::with('posDana')
            ->where('masjid_id', $masjid->id)
            ->orderBy('pos_dana_id')
            ->orderBy('jenis_pengeluaran')
            ->orderBy('nama_kategori');

        if ($selectedPos !== 'all' && is_numeric($selectedPos)) {
            $query->where('pos_dana_id', (int) $selectedPos);
        }

        $kategoris = $query->get();

        return view('takmir.kategori', compact('masjid', 'posDanas', 'kategoris', 'selectedPos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $masjid = $this->currentMasjid();

        $validated = $request->validate([
            'pos_dana_id' => ['required', 'integer', 'exists:pos_danas,id'],
            'jenis_pengeluaran' => ['required', 'string', 'max:80'],
            'nama_kategori' => ['required', 'string', 'min:3', 'max:120'],
            'field_labels' => ['nullable', 'array'],
            'field_labels.*' => ['nullable', 'string', 'max:80'],
            'field_types' => ['nullable', 'array'],
            'field_types.*' => ['nullable', 'in:text,month,date,number'],
            'field_required' => ['nullable', 'array'],
        ]);

        PosDana::where('masjid_id', $masjid->id)
            ->where('pokok_abadi', false)
            ->findOrFail($validated['pos_dana_id']);

        $schema = [];
        $labels = $validated['field_labels'] ?? [];
        $types = $validated['field_types'] ?? [];
        $reqs = $validated['field_required'] ?? [];

        foreach ($labels as $idx => $label) {
            $cleanLabel = trim((string) $label);
            if ($cleanLabel === '') {
                continue;
            }
            $schema[] = [
                'key' => Str::slug($cleanLabel, '_'),
                'label' => $cleanLabel,
                'type' => $types[$idx] ?? 'text',
                'required' => isset($reqs[$idx]) && $reqs[$idx] === '1',
            ];
        }

        KategoriPenggunaan::updateOrCreate(
            [
                'masjid_id' => $masjid->id,
                'pos_dana_id' => $validated['pos_dana_id'],
                'nama_kategori' => trim($validated['nama_kategori']),
            ],
            [
                'jenis_pengeluaran' => trim($validated['jenis_pengeluaran']),
                'field_schema_json' => $schema,
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Kategori & skema detail pengeluaran berhasil disimpan. Sekarang sudah bisa dipilih di form Catat Transaksi.');
    }

    public function toggleActive(int $id): RedirectResponse
    {
        $masjid = $this->currentMasjid();
        $kat = KategoriPenggunaan::where('masjid_id', $masjid->id)->findOrFail($id);
        $kat->update(['is_active' => ! $kat->is_active]);

        return back()->with('success', 'Status kategori "' . $kat->nama_kategori . '" berhasil diperbarui.');
    }
}

