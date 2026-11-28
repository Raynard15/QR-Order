<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function index()
    {
        return view('cashier.index');
    }
}