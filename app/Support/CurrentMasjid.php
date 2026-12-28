<?php

namespace App\Support;

use App\Models\Masjid;

class CurrentMasjid
{
    public static function id(): ?int
    {
        $user = auth()->user();

        if ($user && $user->role === 'superadmin' && session()->has('active_masjid_id')) {
            return (int) session('active_masjid_id');
        }

        if ($user && $user->masjid_id) {
            return (int) $user->masjid_id;
        }

        return Masjid::where('slug', 'al-falah-gadang')->value('id');
    }

    public static function get(): Masjid
    {
        $id = self::id();

        if ($id) {
            $found = Masjid::find($id);
            if ($found) {
                return $found;
            }
        }

        return Masjid::firstOrFail();
    }
}
