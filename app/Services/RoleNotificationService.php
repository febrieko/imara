<?php

namespace App\Services;

use App\Models\Aset;
use App\Models\DisplayConfig;
use App\Models\DonasiNatura;
use App\Models\MusafirKunjungan;
use App\Models\Mustahik;
use App\Models\User;
use App\Support\CurrentMasjid;
use Illuminate\Support\Facades\Cache;

class RoleNotificationService
{
    /**
     * Hasilkan daftar notifikasi dinamis sesuai peran (role) user yang sedang login.
     *
     * @return array{items: array<int, array<string, mixed>>, unread_count: int, signature: string}
     */
    public function forUser(?User $user): array
    {
        if (! $user || ! $user->masjid_id) {
            return ['items' => [], 'unread_count' => 0, 'signature' => 'empty'];
        }

        $masjidId = CurrentMasjid::id() ?? $user->masjid_id;
        $role = $user->role;
        $items = [];

        $musafirAktif = MusafirKunjungan::where('masjid_id', $masjidId)->where('status', 'aktif')->count();
        $naturaPending = DonasiNatura::where('masjid_id', $masjidId)->whereIn('status', ['diterima', 'diolah'])->count();

        if (in_array($role, ['superadmin', 'takmir'], true)) {
            $mustahikMenunggu = Mustahik::where('masjid_id', $masjidId)
                ->where('status_verifikasi', 'menunggu')
                ->count();

            if ($mustahikMenunggu > 0) {
                $items[] = [
                    'id' => 'mustahik_wait_' . $mustahikMenunggu,
                    'ico' => '🛡️',
                    'tone' => 'b-gold',
                    'title' => "{$mustahikMenunggu} Mustahik Menunggu Verifikasi",
                    'desc' => 'Perlu persetujuan takmir sebelum penyaluran zakat.',
                    'url' => route('takmir.mustahik.index', ['status' => 'menunggu']),
                    'tag' => 'Verifikasi',
                ];
            }

            $asetRusak = Aset::where('masjid_id', $masjidId)
                ->whereIn('kondisi', ['perlu_perbaikan', 'rusak'])
                ->count();

            if ($asetRusak > 0) {
                $items[] = [
                    'id' => 'aset_rusak_' . $asetRusak,
                    'ico' => '🔧',
                    'tone' => 'b-terra',
                    'title' => "{$asetRusak} Aset Perlu Perbaikan",
                    'desc' => 'Cek inventaris barang yang membutuhkan pemeliharaan.',
                    'url' => route('takmir.master.index', ['tab' => 'aset']),
                    'tag' => 'Aset',
                ];
            }

            if ($musafirAktif > 0) {
                $items[] = [
                    'id' => 'musafir_aktif_' . $musafirAktif,
                    'ico' => '🧳',
                    'tone' => 'b-green',
                    'title' => "{$musafirAktif} Musafir Sedang Singgah",
                    'desc' => 'Layanan Masjid Ramah Musafir 24 Jam sedang berjalan.',
                    'url' => route('takmir.musafir.index'),
                    'tag' => '24 Jam',
                ];
            }

            if ($naturaPending > 0) {
                $items[] = [
                    'id' => 'natura_pending_' . $naturaPending,
                    'ico' => '🍱',
                    'tone' => 'b-sky',
                    'title' => "{$naturaPending} Donasi Natura Belum Disalurkan",
                    'desc' => 'Kiriman makanan/sayur menunggu pengolahan atau penyaluran.',
                    'url' => route('takmir.natura.index'),
                    'tag' => 'Natura',
                ];
            }

            $isLive = DisplayConfig::where('masjid_id', $masjidId)->value('live_mode_aktif');
            if ($isLive) {
                $items[] = [
                    'id' => 'live_aktif',
                    'ico' => '🔴',
                    'tone' => 'b-terra',
                    'title' => 'Mode Live Kajian Sedang Aktif',
                    'desc' => 'Layar Display TV masjid sedang menayangkan siaran langsung.',
                    'url' => route('takmir.dashboard'),
                    'tag' => 'Live TV',
                ];
            }
        } elseif ($role === 'marbot') {
            if ($musafirAktif > 0) {
                $items[] = [
                    'id' => 'marbot_musafir_' . $musafirAktif,
                    'ico' => '🧳',
                    'tone' => 'b-gold',
                    'title' => "{$musafirAktif} Musafir Aktif di Masjid",
                    'desc' => 'Pastikan fasilitas istirahat siap & catat check-out saat berangkat.',
                    'url' => route('takmir.musafir.index'),
                    'tag' => 'Tugas 24J',
                ];
            }

            if ($naturaPending > 0) {
                $items[] = [
                    'id' => 'marbot_natura_' . $naturaPending,
                    'ico' => '🍱',
                    'tone' => 'b-green',
                    'title' => "{$naturaPending} Kiriman Makanan/Sayur Aktif",
                    'desc' => 'Perbarui status di papan Kanban (Diolah / Disalurkan).',
                    'url' => route('takmir.natura.index'),
                    'tag' => 'Konsumsi',
                ];
            }
        } elseif ($role === 'khatib') {
            $items[] = [
                'id' => 'khatib_info',
                'ico' => '📅',
                'tone' => 'b-sky',
                'title' => 'Jadwal Khutbah & Kajian',
                'desc' => 'Pastikan konfirmasi kehadiran H-1 kepada takmir masjid.',
                'url' => route('display.tv', ['slug' => $user->masjid?->slug ?? 'al-falah-gadang']),
                'tag' => 'Jadwal',
            ];
        }

        $signature = hash('sha256', json_encode(array_column($items, 'id')));
        $ackSignature = Cache::get("notif_ack_{$user->id}");
        $unreadCount = ($ackSignature === $signature) ? 0 : count($items);

        return [
            'items' => $items,
            'unread_count' => $unreadCount,
            'signature' => $signature,
        ];
    }

    public function markAllRead(User $user): void
    {
        $data = $this->forUser($user);
        Cache::put("notif_ack_{$user->id}", $data['signature'], now()->addHours(12));
    }
}

