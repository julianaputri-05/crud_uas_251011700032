<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Menu;
use App\Models\Promo;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $rekomendasi = Menu::where('is_rekomendasi', true)->latest()->take(4)->get();
        $unggulan = Menu::latest()->take(4)->get();
        $totalMenu = Menu::count();
        $totalKategori = Menu::distinct('kategori')->count('kategori');
        $contact = $this->contact();

        return view('public.home', compact('rekomendasi', 'unggulan', 'totalMenu', 'totalKategori', 'contact'));
    }

    public function menu(Request $request)
    {
        $query = Menu::query()->orderBy('kategori')->orderBy('nama_menu');

        if ($request->filled('kategori') && in_array($request->kategori, Menu::KATEGORI, true)) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_menu', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        $menu = $query->paginate(10)->withQueryString();
        $kategoriList = Menu::KATEGORI;
        $totalMenu = Menu::count();
        $contact = $this->contact();

        return view('public.menu', compact('menu', 'kategoriList', 'totalMenu', 'contact'));
    }

    public function kontak()
    {
        $contact = $this->contact();
        return view('public.kontak', compact('contact'));
    }

    public function tentang()
    {
        $contact = $this->contact();
        $totalMenu = Menu::count();
        $totalKategori = Menu::distinct('kategori')->count('kategori');
        return view('public.tentang', compact('contact', 'totalMenu', 'totalKategori'));
    }

    public function promo()
    {
        $contact = $this->contact();
        $promo = Promo::where('is_aktif', true)->orderByDesc('created_at')->get();
        return view('public.promo', compact('promo', 'contact'));
    }

    public function ulasan()
    {
        $contact = $this->contact();
        $ulasan = Ulasan::where('is_tampil', true)->latest()->paginate(10);
        $rataRating = round((float) Ulasan::where('is_tampil', true)->avg('rating'), 1);
        $totalUlasan = Ulasan::where('is_tampil', true)->count();
        return view('public.ulasan', compact('ulasan', 'contact', 'rataRating', 'totalUlasan'));
    }

    public function storeUlasan(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'nama_pelanggan.required' => 'Nama wajib diisi.',
            'nama_pelanggan.max' => 'Nama maksimal 100 karakter.',
            'rating.required' => 'Rating wajib dipilih.',
            'rating.integer' => 'Rating tidak valid.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'komentar.required' => 'Komentar wajib diisi.',
            'komentar.min' => 'Komentar minimal 5 karakter.',
            'komentar.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        $validated['is_tampil'] = true;
        Ulasan::create($validated);

        return redirect()->route('ulasan')->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }

    private function contact(): ?Contact
    {
        return Contact::latest()->first();
    }
}
