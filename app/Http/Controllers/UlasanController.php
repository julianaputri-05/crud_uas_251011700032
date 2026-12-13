<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = Ulasan::orderByDesc('created_at')->get();
        $totalUlasan = Ulasan::count();
        $ulasanTampil = Ulasan::where('is_tampil', true)->count();
        $rataRating = round((float) Ulasan::avg('rating'), 1);
        return view('admin.ulasan.index', compact('ulasan', 'totalUlasan', 'ulasanTampil', 'rataRating'));
    }

    public function show(Ulasan $ulasan)
    {
        return view('admin.ulasan.show', compact('ulasan'));
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();
        return redirect()->route('admin.ulasan.index')->with('success', 'Ulasan berhasil dihapus.');
    }

    public function toggleTampil(Ulasan $ulasan)
    {
        $ulasan->update(['is_tampil' => ! $ulasan->is_tampil]);
        $status = $ulasan->is_tampil ? 'ditampilkan' : 'disembunyikan';
        return redirect()->route('admin.ulasan.index')->with('success', "Ulasan berhasil {$status}.");
    }

    public function reply(Request $request, Ulasan $ulasan)
    {
        $validated = $request->validate([
            'balasan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'balasan_admin.max' => 'Balasan admin maksimal 1000 karakter.',
        ]);

        $balasan = trim((string) ($validated['balasan_admin'] ?? ''));
        $ulasan->update([
            'balasan_admin' => $balasan !== '' ? $balasan : null,
            'dibalas_pada' => $balasan !== '' ? now() : null,
        ]);

        $message = $balasan !== '' ? 'Balasan ulasan berhasil disimpan.' : 'Balasan ulasan berhasil dihapus.';
        return redirect()->route('admin.ulasan.index')->with('success', $message);
    }
}
