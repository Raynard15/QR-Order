<?php

namespace App\Traits;

use App\Models\Cafe;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToCafe
{
    protected static function bootBelongsToCafe(): void
    {
        static::addGlobalScope('cafe', function (Builder $builder) {
            if (Auth::check() && Auth::user()->cafe_id) {
                $builder->where(
                    $builder->getModel()->getTable() . '.cafe_id',
                    Auth::user()->cafe_id
                );
            }
        });

        static::creating(function ($model) {
            if (empty($model->cafe_id) && Auth::check() && Auth::user()->cafe_id) {
                $model->cafe_id = Auth::user()->cafe_id;
            }
        });
    }

    public function cafe(): BelongsTo
    {
        return $this->belongsTo(Cafe::class);
    }
}