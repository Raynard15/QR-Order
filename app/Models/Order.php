<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Traits\BelongsToCafe;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use BelongsToCafe;

    protected $fillable = [
        'cafe_id', 'table_id', 'kode_order', 'nama_customer', 'status',
        'subtotal', 'pajak', 'service', 'total', 'catatan',
    ];

    protected function casts(): array
    {
        return ['status' => OrderStatus::class];
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }
}