<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function dashboard()
    {
        $menu = Menu::orderByDesc('created_at')->get();
        $totalMenu = Menu::count();
        $totalKategori = Menu::distinct('kategori')->count('kategori');
        $menuRekomendasi = Menu::where('is_rekomendasi', true)->count();
        $hargaTertinggi = Menu::max('harga') ?? 0;
        $latestMenu = Menu::latest()->take(5)->get();
        return view('admin.dashboard', compact('menu', 'totalMenu', 'totalKategori', 'menuRekomendasi', 'hargaTertinggi', 'latestMenu'));
    }

    public function index(Request $request)
    {
        $menu = Menu::orderByDesc('created_at')->get();
        $totalMenu = Menu::count();
        $totalKategori = Menu::distinct('kategori')->count('kategori');
        $menuRekomendasi = Menu::where('is_rekomendasi', true)->count();
        $hargaTertinggi = Menu::max('harga') ?? 0;

        return view('admin.menu.index', compact('menu', 'totalMenu', 'totalKategori', 'menuRekomendasi', 'hargaTertinggi'));
    }

    public function create()
    {
        $kategoriList = Menu::KATEGORI;
        return view('admin.menu.create', compact('kategoriList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        // Upload gambar wajib saat create
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        $validated['is_rekomendasi'] = $request->boolean('is_rekomendasi');
        $validated['level_pedas'] = (int) $request->input('level_pedas', 0);

        Menu::create($validated);

        return redirect()->route('admin.menu.index')->with('success', 'Menu baru berhasil ditambahkan.');
    }

    public function show(Menu $menu)
    {
        return view('admin.menu.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        $kategoriList = Menu::KATEGORI;
        return view('admin.menu.edit', compact('menu', 'kategoriList'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate($this->rules($menu->id_menu), $this->messages());

        // Jika ada gambar baru, hapus gambar lama lalu simpan yang baru
        if ($request->hasFile('gambar')) {
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('menu', 'public');
        } else {
            unset($validated['gambar']);
        }

        $validated['is_rekomendasi'] = $request->boolean('is_rekomendasi');
        $validated['level_pedas'] = (int) $request->input('level_pedas', 0);

        $menu->update($validated);

        return redirect()->route('admin.menu.index')->with('success', 'Data menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        // Hapus file gambar dari storage saat data dihapus
        if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
            Storage::disk('public')->delete($menu->gambar);
        }

        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    public function exportPdf()
    {
        $menu = Menu::orderBy('kategori')->orderBy('nama_menu')->get();
        $totalMenu = $menu->count();
        $tanggalCetak = now()->translatedFormat('d F Y, H:i') . ' WIB';

        $pdf = Pdf::loadView('admin.menu.pdf', compact('menu', 'totalMenu', 'tanggalCetak'))
            ->setPaper('a4', 'landscape');

        // Stream agar bisa preview di browser (bukan langsung download)
        return $pdf->stream('laporan-menu-' . now()->format('Ymd') . '.pdf');
    }

    // Aturan validasi (dipakai store & update)
    private function rules(?int $ignoreId = null): array
    {
        $gambarRule = $ignoreId ? ['nullable'] : ['required'];
        $gambarRule = array_merge($gambarRule, ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048']);

        return [
            'nama_menu' => [
                'required',
                'string',
                'max:100',
                Rule::unique('menu', 'nama_menu')->ignore($ignoreId, 'id_menu'),
            ],
            'kategori' => ['required', 'string', Rule::in(Menu::KATEGORI)],
            'harga' => ['required', 'integer', 'min:1000'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'gambar' => $gambarRule,
            'is_rekomendasi' => ['nullable', 'boolean'],
            'level_pedas' => ['nullable', 'integer', 'min:0', 'max:3'],
        ];
    }

    // Pesan error berbahasa Indonesia
    private function messages(): array
    {
        return [
            'nama_menu.required' => 'Nama menu wajib diisi.',
            'nama_menu.string' => 'Nama menu harus berupa teks.',
            'nama_menu.max' => 'Nama menu maksimal 100 karakter.',
            'nama_menu.unique' => 'Nama menu sudah terdaftar, gunakan nama lain.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'harga.required' => 'Harga wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga minimal Rp 1.000.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter.',
            'gambar.required' => 'Gambar menu wajib diunggah.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'level_pedas.integer' => 'Level pedas tidak valid.',
            'level_pedas.max' => 'Level pedas maksimal 3.',
        ];
    }
}