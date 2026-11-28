<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Diproses = 'diproses';
    case Siap = 'siap';
    case Selesai = 'selesai';
    case Batal = 'batal';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Diproses => 'Diproses',
            self::Siap => 'Siap',
            self::Selesai => 'Selesai',
            self::Batal => 'Dibatalkan',
        };
    }
}