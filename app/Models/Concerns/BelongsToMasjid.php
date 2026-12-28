<?php

namespace App\Models\Concerns;

use App\Models\Masjid;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToMasjid
{
    protected static function bootBelongsToMasjid(): void
    {
        static::addGlobalScope('masjid_tenant', function (Builder $builder) {
            if (auth()->check() && auth()->user()->masjid_id) {
                $builder->where($builder->getModel()->getTable() . '.masjid_id', auth()->user()->masjid_id);
            }
        });

        static::creating(function ($model) {
            if (empty($model->masjid_id) && auth()->check() && auth()->user()->masjid_id) {
                $model->masjid_id = auth()->user()->masjid_id;
            }
        });
    }

    public function masjid(): BelongsTo
    {
        return $this->belongsTo(Masjid::class);
    }
}

