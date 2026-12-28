<?php

namespace App\Models\Concerns;

use App\Models\Masjid;
use App\Support\CurrentMasjid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToMasjid
{
    protected static function bootBelongsToMasjid(): void
    {
        static::addGlobalScope('masjid_tenant', function (Builder $builder) {
            $masjidId = CurrentMasjid::id();
            if ($masjidId) {
                $builder->where($builder->getModel()->getTable() . '.masjid_id', $masjidId);
            }
        });

        static::creating(function ($model) {
            if (empty($model->masjid_id)) {
                $masjidId = CurrentMasjid::id();
                if ($masjidId) {
                    $model->masjid_id = $masjidId;
                }
            }
        });
    }

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class);
    }
}

