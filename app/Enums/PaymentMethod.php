<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Qris = 'qris';
    case Va = 'va';
    case Ewallet = 'ewallet';
    case Tunai = 'tunai';
}