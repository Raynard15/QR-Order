<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function index()
    {
        return view('kitchen.index');
    }
}