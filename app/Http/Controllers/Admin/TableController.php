<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::withCount('orders')->orderBy('id')->get();

        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['qr_token'] = Str::random(32);

        Table::create($data);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $table->update($this->validated($request, $table));

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Table $table)
    {
        if ($table->orders()->exists()) {
            return back()->with('error', 'Meja sudah punya riwayat pesanan. Nonaktifkan saja, jangan dihapus.');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Meja berhasil dihapus.');
    }

    public function regenerate(Table $table)
    {
        $table->update(['qr_token' => Str::random(32)]);

        return back()->with('success', "QR meja {$table->nomor_meja} dibuat ulang. QR lama yang sudah tercetak tidak berlaku lagi.");
    }

    public function qr(Table $table)
    {
        return view('admin.tables.qr', ['items' => $this->buildQr(collect([$table]))]);
    }

    public function printAll()
    {
        $tables = Table::where('aktif', true)->orderBy('id')->get();

        return view('admin.tables.qr', ['items' => $this->buildQr($tables)]);
    }

    private function buildQr($tables)
    {
        $cafe = auth()->user()->cafe;

        return $tables->map(function (Table $table) use ($cafe) {
            $url = url('/m/'.$cafe->slug).'?t='.$table->qr_token;

            return [
                'cafe' => $cafe->nama,
                'meja' => $table->nomor_meja,
                'url' => $url,
                'svg' => QrCode::format('svg')->size(220)->margin(1)->generate($url),
            ];
        });
    }

    private function validated(Request $request, ?Table $table = null): array
    {
        $data = $request->validate([
            'nomor_meja' => [
                'required', 'string', 'max:20',
                Rule::unique('tables', 'nomor_meja')
                    ->where('cafe_id', $request->user()->cafe_id)
                    ->ignore($table?->id),
            ],
        ]);

        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}