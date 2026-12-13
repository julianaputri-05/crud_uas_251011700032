<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar kontak berhasil diambil.',
            'data' => Contact::orderByDesc('created_at')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $contact = Contact::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kontak berhasil ditambahkan.',
            'data' => $contact,
        ], 201);
    }

    public function show(Contact $contact)
    {
        return response()->json([
            'success' => true,
            'message' => 'Detail kontak berhasil diambil.',
            'data' => $contact,
        ]);
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $contact->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kontak berhasil diperbarui.',
            'data' => $contact->fresh(),
        ]);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return response()->json([
            'success' => true,
            'message' => 'Kontak berhasil dihapus.',
        ]);
    }

    private function rules(): array
    {
        return [
            'whatsapp' => ['required', 'string', 'max:30'],
            'instagram' => ['required', 'string', 'max:255', 'url'],
            'google_maps' => ['required', 'string', 'max:500'],
            'alamat' => ['required', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'jam_buka_weekday' => ['nullable', 'string', 'max:100'],
            'jam_buka_weekend' => ['nullable', 'string', 'max:100'],
        ];
    }

    private function messages(): array
    {
        return [
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'instagram.required' => 'Link Instagram wajib diisi.',
            'instagram.url' => 'Link Instagram harus berupa URL valid.',
            'google_maps.required' => 'Link Google Maps wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ];
    }
}