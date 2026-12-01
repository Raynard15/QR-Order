<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    public function edit(Request $request)
    {
        $cafe = $request->user()->cafe;

        if (! $cafe) {
            abort(404, 'Data kafe tidak ditemukan.');
        }

        return view('admin.settings.edit', compact('cafe'));
    }

    public function update(Request $request)
    {
        $cafe = $request->user()->cafe;

        if (! $cafe) {
            abort(404, 'Data kafe tidak ditemukan.');
        }

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'slug' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('cafes', 'slug')->ignore($cafe->id),
            ],
            'alamat' => ['nullable', 'string', 'max:255'],
            'pajak_persen' => ['required', 'integer', 'min:0', 'max:100'],
            'service_persen' => ['required', 'integer', 'min:0', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $payload = [
            'nama' => $data['nama'],
            'slug' => $data['slug'],
            'alamat' => $data['alamat'] ?? null,
            'pajak_persen' => $data['pajak_persen'],
            'service_persen' => $data['service_persen'],
            'aktif' => $request->boolean('aktif'),
        ];

        if ($request->hasFile('logo')) {
            if ($cafe->logo) {
                Storage::disk('public')->delete($cafe->logo);
            }

            $payload['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $cafe->update($payload);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Pengaturan kafe berhasil diperbarui.');
    }
}