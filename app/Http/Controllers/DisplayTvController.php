<?php

namespace App\Http\Controllers;

use App\Models\DisplayConfig;
use App\Models\Masjid;
use App\Models\MusafirKunjungan;
use App\Models\PosDana;
use App\Services\PrayerTimeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DisplayTvController extends Controller
{
    public function show(string $slug): View
    {
        $masjid = Masjid::where('slug', $slug)->firstOrFail();
        $config = DisplayConfig::where('masjid_id', $masjid->id)->first();
        $posDanas = PosDana::where('masjid_id', $masjid->id)
            ->orderByRaw("CASE kategori_syariah WHEN 'operasional' THEN 1 WHEN 'zakat' THEN 2 WHEN 'wakaf' THEN 3 ELSE 4 END")
            ->get();

        $musafirBulanIni = MusafirKunjungan::where('masjid_id', $masjid->id)
            ->whereMonth('check_in_at', now()->month)
            ->count();

        $prayerSummary = app(PrayerTimeService::class)->forMasjid($masjid);
        $prayerScheduleJs = collect($prayerSummary['slots'])->map(fn ($s) => [
            'name' => $s['name'],
            'hh' => (int) substr($s['time'], 0, 2),
            'mm' => (int) substr($s['time'], 3, 2),
        ])->values()->all();

        return view('display.tv', compact('masjid', 'config', 'posDanas', 'musafirBulanIni', 'prayerSummary', 'prayerScheduleJs'));
    }

    public function state(Request $request, string $slug): JsonResponse
    {
        $masjid = Masjid::where('slug', $slug)->firstOrFail();
        $config = DisplayConfig::where('masjid_id', $masjid->id)->first();

        $version = $config?->version_hash ?? hash('sha256', (string) $masjid->updated_at);

        if ($request->query('v') === $version) {
            return response()->json(['unchanged' => true, 'version' => $version], 200);
        }

        $posDanas = PosDana::where('masjid_id', $masjid->id)
            ->orderByRaw("CASE kategori_syariah WHEN 'operasional' THEN 1 WHEN 'zakat' THEN 2 WHEN 'wakaf' THEN 3 ELSE 4 END")
            ->get(['kategori_syariah', 'nama_pos', 'saldo_saat_ini', 'deskripsi_aturan']);

        $musafirBulanIni = MusafirKunjungan::where('masjid_id', $masjid->id)
            ->whereMonth('check_in_at', now()->month)
            ->count();

        return response()->json([
            'unchanged' => false,
            'version' => $version,
            'live_mode_aktif' => (bool) ($config?->live_mode_aktif ?? false),
            'active_live_url' => $config?->active_live_url,
            'running_text' => $config?->running_text,
            'koreksi_hijriah' => (int) ($config?->koreksi_hijriah ?? 0),
            'musafir_bulan_ini' => $musafirBulanIni,
            'pos_danas' => $posDanas,
        ]);
    }
}

