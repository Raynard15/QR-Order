<?php

namespace App\Models;

use App\Traits\BelongsToCafe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use BelongsToCafe;

    protected $fillable = ['cafe_id', 'nama', 'urutan'];

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
}