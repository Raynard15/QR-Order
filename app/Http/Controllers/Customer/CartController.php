<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cafe;
use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request, Cafe $cafe)
    {
        $data = $request->validate([
            'menu_id' => ['required', 'integer'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:50'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $menu = Menu::withoutGlobalScopes()
            ->where('cafe_id', $cafe->id)
            ->where('id', $data['menu_id'])
            ->where('tersedia', true)
            ->firstOrFail();

        $qty = $data['qty'] ?? 1;
        $catatan = trim((string) ($data['catatan'] ?? ''));
        $key = md5($menu->id.'|'.$catatan);

        $sessionKey = "qr_cart.{$cafe->id}";
        $cart = $request->session()->get($sessionKey, []);

        if (isset($cart[$key])) {
            $cart[$key]['qty'] += $qty;
        } else {
            $cart[$key] = [
                'key' => $key,
                'menu_id' => $menu->id,
                'nama' => $menu->nama,
                'harga' => (int) $menu->harga,
                'foto' => $menu->foto,
                'qty' => $qty,
                'catatan' => $catatan !== '' ? $catatan : null,
            ];
        }

        $request->session()->put($sessionKey, $cart);

        return back()->with('success', "{$menu->nama} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Cafe $cafe, string $key)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $sessionKey = "qr_cart.{$cafe->id}";
        $cart = $request->session()->get($sessionKey, []);

        if (isset($cart[$key])) {
            if ($data['qty'] <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['qty'] = $data['qty'];
            }
            $request->session()->put($sessionKey, $cart);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request, Cafe $cafe, string $key)
    {
        $sessionKey = "qr_cart.{$cafe->id}";
        $cart = $request->session()->get($sessionKey, []);

        if (isset($cart[$key])) {
            unset($cart[$key]);
            $request->session()->put($sessionKey, $cart);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}