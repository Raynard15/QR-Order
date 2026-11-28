<?php

namespace App\Models;

use App\Traits\BelongsToCafe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use BelongsToCafe;

    protected $fillable = [
        'cafe_id', 'category_id', 'nama', 'deskripsi',
        'harga', 'foto', 'tersedia',
    ];

    protected function casts(): array
    {
        return ['tersedia' => 'boolean', 'harga' => 'integer'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(MenuOption::class);
    }
}