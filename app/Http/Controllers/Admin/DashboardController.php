<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalKategori' => Category::count(),
            'totalMenu' => Menu::count(),
            'totalMeja' => Table::count(),
        ]);
    }
}