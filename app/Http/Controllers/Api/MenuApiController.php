<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar menu berhasil diambil.',
            'data' => Menu::orderByDesc('created_at')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('menu', 'public');
        } else {
            // API bisa menerima path string (opsional) untuk kemudahan testing
            $validated['gambar'] = $request->input('gambar');
        }

        $validated['is_rekomendasi'] = $request->boolean('is_rekomendasi');
        $validated['level_pedas'] = (int) $request->input('level_pedas', 0);

        $menu = Menu::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan.',
            'data' => $menu,
        ], 201);
    }

    public function show(Menu $menu)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail menu berhasil diambil.',
            'data' => $menu,
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate($this->rules($menu->id_menu, false), $this->messages(false));

        if ($request->hasFile('gambar')) {
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('menu', 'public');
        } elseif ($request->filled('gambar')) {
            $validated['gambar'] = $request->input('gambar');
        } else {
            unset($validated['gambar']);
        }

        $validated['is_rekomendasi'] = $request->boolean('is_rekomendasi', $menu->is_rekomendasi);
        $validated['level_pedas'] = (int) $request->input('level_pedas', $menu->level_pedas);

        $menu->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil diperbarui.',
            'data' => $menu->fresh(),
        ]);
    }

    public function destroy(Menu $menu)
    {
        if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
            Storage::disk('public')->delete($menu->gambar);
        }
        $menu->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus.',
        ]);
    }

    private function rules(?int $ignoreId = null, bool $isCreate = true): array
    {
        $gambarRule = $isCreate ? ['nullable'] : ['nullable'];
        $gambarRule = array_merge($gambarRule, ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048']);

        $rules = [
            'nama_menu' => ['required', 'string', 'max:100', Rule::unique('menu', 'nama_menu')->ignore($ignoreId, 'id_menu')],
            'kategori' => ['required', 'string', Rule::in(Menu::KATEGORI)],
            'harga' => ['required', 'integer', 'min:1000'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'gambar' => $gambarRule,
            'is_rekomendasi' => ['nullable', 'boolean'],
            'level_pedas' => ['nullable', 'integer', 'min:0', 'max:3'],
        ];

        // Pada API create, izinkan gambar sebagai string path juga (untuk kemudahan); file tetap opsional
        if ($isCreate) {
            $rules['gambar'] = ['nullable'];
        } else {
            $rules['gambar'] = ['nullable'];
        }

        return $rules;
    }

    private function messages(bool $isCreate = true): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.unique' => 'Nama menu sudah terdaftar.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori tidak valid.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga minimal Rp 1.000.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter.',
        ];
    }
}