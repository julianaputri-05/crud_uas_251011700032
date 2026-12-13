<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromoController extends Controller
{
    public function index()
    {
        $promo = Promo::orderByDesc('created_at')->get();
        $totalPromo = Promo::count();
        $promoAktif = Promo::where('is_aktif', true)->count();
        return view('admin.promo.index', compact('promo', 'totalPromo', 'promoAktif'));
    }

    public function create()
    {
        return view('admin.promo.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(false), $this->messages());

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('promo', 'public');
        }

        $validated['is_aktif'] = $request->boolean('is_aktif');
        Promo::create($validated);

        return redirect()->route('admin.promo.index')->with('success', 'Promo baru berhasil ditambahkan.');
    }

    public function show(Promo $promo)
    {
        return view('admin.promo.show', compact('promo'));
    }

    public function edit(Promo $promo)
    {
        return view('admin.promo.edit', compact('promo'));
    }

    public function update(Request $request, Promo $promo)
    {
        $validated = $request->validate($this->rules(true), $this->messages());

        if ($request->hasFile('gambar')) {
            if ($promo->gambar && Storage::disk('public')->exists($promo->gambar)) {
                Storage::disk('public')->delete($promo->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('promo', 'public');
        } else {
            unset($validated['gambar']);
        }

        $validated['is_aktif'] = $request->boolean('is_aktif');
        $promo->update($validated);

        return redirect()->route('admin.promo.index')->with('success', 'Data promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo)
    {
        if ($promo->gambar && Storage::disk('public')->exists($promo->gambar)) {
            Storage::disk('public')->delete($promo->gambar);
        }
        $promo->delete();

        return redirect()->route('admin.promo.index')->with('success', 'Promo berhasil dihapus.');
    }

    private function rules(bool $isUpdate): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'min:10'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kode_promo' => ['nullable', 'string', 'max:50'],
            'diskon_label' => ['required', 'string', 'max:100'],
            'berlaku_sampai' => ['nullable', 'date'],
            'is_aktif' => ['nullable', 'boolean'],
        ];
    }

    private function messages(): array
    {
        return [
            'judul.required' => 'Judul promo wajib diisi.',
            'judul.max' => 'Judul promo maksimal 150 karakter.',
            'deskripsi.required' => 'Deskripsi promo wajib diisi.',
            'deskripsi.min' => 'Deskripsi promo minimal 10 karakter.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'kode_promo.max' => 'Kode promo maksimal 50 karakter.',
            'diskon_label.required' => 'Label diskon wajib diisi.',
            'diskon_label.max' => 'Label diskon maksimal 100 karakter.',
            'berlaku_sampai.date' => 'Tanggal berlaku sampai tidak valid.',
        ];
    }
}
