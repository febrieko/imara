<?php

namespace App\Services;

use App\Models\Masjid;
use Carbon\Carbon;

class PrayerTimeService
{
    /**
     * Hitung jadwal sholat harian standar Kemenag RI (Subuh 20°, Isya 18°, Asar Syafi'i, +2 mnt ihtiyath)
     * berdasarkan koordinat masjid dalam zona waktu WIB (Asia/Jakarta, UTC+7).
     *
     * @return array{
     *   timezone: string,
     *   slots: array<int, array{key: string, name: string, time: string, is_next: bool}>,
     *   next_name: string,
     *   next_time: string
     * }
     */
    public function forMasjid(?Masjid $masjid, ?Carbon $now = null): array
    {
        $tz = 'Asia/Jakarta';
        $now = ($now ? $now->copy() : now($tz))->setTimezone($tz);

        $lat = $masjid?->latitude ?: -8.0112500;
        $lng = $masjid?->longitude ?: 112.6317200;
        $offsetHours = 7.0; // WIB (UTC+7)

        $jd = $this->julianDate($now->year, $now->month, $now->day) - ($lng / (15.0 * 24.0));
        [$decl, $eqt] = $this->sunPosition($jd);

        $dhuhrHour = 12.0 + $offsetHours - ($lng / 15.0) - $eqt;

        $fajr = $dhuhrHour - $this->hourAngle(20.0, $lat, $decl);
        $sunrise = $dhuhrHour - $this->hourAngle(0.833, $lat, $decl);
        $asrAlt = rad2deg(atan(1.0 / (1.0 + tan(deg2rad(abs($lat - $decl))))));
        $asr = $dhuhrHour + $this->hourAngle(-$asrAlt, $lat, $decl);
        $maghrib = $dhuhrHour + $this->hourAngle(0.833, $lat, $decl);
        $isha = $dhuhrHour + $this->hourAngle(18.0, $lat, $decl);

        // Ihtiyath Kemenag RI (+2 menit, Syuruq -2 menit)
        $raw = [
            ['key' => 'subuh', 'name' => 'Subuh', 'hours' => $fajr + (2 / 60)],
            ['key' => 'syuruq', 'name' => 'Syuruq', 'hours' => $sunrise - (2 / 60)],
            ['key' => 'dzuhur', 'name' => 'Dzuhur', 'hours' => $dhuhrHour + (2 / 60)],
            ['key' => 'ashar', 'name' => 'Ashar', 'hours' => $asr + (2 / 60)],
            ['key' => 'maghrib', 'name' => 'Maghrib', 'hours' => $maghrib + (2 / 60)],
            ['key' => 'isya', 'name' => 'Isya', 'hours' => $isha + (2 / 60)],
        ];

        $nowMinutes = ($now->hour * 60) + $now->minute;
        $nextKey = null;
        $slots = [];

        foreach ($raw as $item) {
            $timeStr = $this->formatHours($item['hours']);
            [$hh, $mm] = array_map('intval', explode(':', $timeStr));
            $slotMinutes = ($hh * 60) + $mm;

            if ($nextKey === null && $slotMinutes > $nowMinutes) {
                $nextKey = $item['key'];
            }

            $slots[] = [
                'key' => $item['key'],
                'name' => $item['name'],
                'time' => $timeStr,
                'is_next' => false,
            ];
        }

        if ($nextKey === null) {
            $nextKey = 'subuh';
        }

        $nextName = 'Subuh';
        $nextTime = $slots[0]['time'];

        foreach ($slots as &$slot) {
            if ($slot['key'] === $nextKey) {
                $slot['is_next'] = true;
                $nextName = $slot['name'];
                $nextTime = $slot['time'];
            }
        }
        unset($slot);

        return [
            'timezone' => 'WIB',
            'slots' => $slots,
            'next_name' => $nextName,
            'next_time' => $nextTime,
        ];
    }

    private function julianDate(int $y, int $m, int $d): float
    {
        if ($m <= 2) {
            $y -= 1;
            $m += 12;
        }
        $a = floor($y / 100);
        $b = 2 - $a + floor($a / 4);

        return floor(365.25 * ($y + 4716)) + floor(30.6001 * ($m + 1)) + $d + $b - 1524.5;
    }

    /**
     * @return array{0: float, 1: float}
     */
    private function sunPosition(float $jd): array
    {
        $d = $jd - 2451545.0;
        $g = $this->fixAngle(357.529 + 0.98560028 * $d);
        $q = $this->fixAngle(280.459 + 0.98564736 * $d);
        $l = $this->fixAngle($q + 1.915 * sin(deg2rad($g)) + 0.020 * sin(deg2rad(2 * $g)));

        $e = 23.439 - 0.00000036 * $d;
        $ra = rad2deg(atan2(cos(deg2rad($e)) * sin(deg2rad($l)), cos(deg2rad($l)))) / 15.0;
        $ra = $this->fixHour($ra);

        $decl = rad2deg(asin(sin(deg2rad($e)) * sin(deg2rad($l))));
        $eqt = ($q / 15.0) - $ra;

        return [$decl, $eqt];
    }

    private function hourAngle(float $angle, float $lat, float $decl): float
    {
        $cosHa = (-sin(deg2rad($angle)) - sin(deg2rad($lat)) * sin(deg2rad($decl)))
            / (cos(deg2rad($lat)) * cos(deg2rad($decl)));
        $cosHa = max(-1.0, min(1.0, $cosHa));

        return rad2deg(acos($cosHa)) / 15.0;
    }

    private function formatHours(float $hours): string
    {
        $hours = $this->fixHour($hours + (0.5 / 60));
        $h = (int) floor($hours);
        $m = (int) floor(($hours - $h) * 60);

        return sprintf('%02d:%02d', $h, $m);
    }

    private function fixAngle(float $a): float
    {
        $a = fmod($a, 360.0);

        return $a < 0 ? $a + 360.0 : $a;
    }

    private function fixHour(float $h): float
    {
        $h = fmod($h, 24.0);

        return $h < 0 ? $h + 24.0 : $h;
    }
}

