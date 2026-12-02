<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request, Cafe $cafe)
    {
        if (! $cafe->aktif) {
            abort(403, 'Kafe sedang tidak aktif menerima pesanan.');
        }

        $table = $this->resolveTable($request, $cafe);
        $cart = $request->session()->get("qr_cart.{$cafe->id}", []);
        $cartCount = collect($cart)->sum('qty');

        $categories = Category::withoutGlobalScopes()
            ->where('cafe_id', $cafe->id)
            ->orderBy('urutan')
            ->orderBy('nama')
            ->with(['menus' => function ($query) use ($cafe) {
                $query->withoutGlobalScopes()
                    ->where('cafe_id', $cafe->id)
                    ->where('tersedia', true)
                    ->orderBy('nama');
            }])
            ->get();

        $activeCategoryId = $request->query('category');

        return view('customer.menu', compact(
            'cafe',
            'table',
            'categories',
            'activeCategoryId',
            'cart',
            'cartCount'
        ));
    }

    private function resolveTable(Request $request, Cafe $cafe): ?Table
    {
        $token = $request->query('t');

        if ($token) {
            $table = Table::withoutGlobalScopes()
                ->where('cafe_id', $cafe->id)
                ->where('qr_token', $token)
                ->where('aktif', true)
                ->first();

            if ($table) {
                $request->session()->put("qr_table.{$cafe->id}", $table->id);
                return $table;
            }
        }

        $sessionTableId = $request->session()->get("qr_table.{$cafe->id}");
        if ($sessionTableId) {
            return Table::withoutGlobalScopes()
                ->where('cafe_id', $cafe->id)
                ->where('id', $sessionTableId)
                ->where('aktif', true)
                ->first();
        }

        return null;
    }
}