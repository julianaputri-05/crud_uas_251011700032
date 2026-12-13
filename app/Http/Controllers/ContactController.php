<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::orderByDesc('created_at')->get();
        return view('admin.contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('admin.contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        Contact::create($validated);

        return redirect()->route('admin.contacts.index')->with('success', 'Data kontak berhasil ditambahkan.');
    }

    public function show(Contact $contact)
    {
        return view('admin.contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('admin.contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate($this->rules(), $this->messages());
        $contact->update($validated);

        return redirect()->route('admin.contacts.index')->with('success', 'Data kontak berhasil diperbarui.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Data kontak berhasil dihapus.');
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
            'whatsapp.max' => 'Nomor WhatsApp maksimal 30 karakter.',
            'instagram.required' => 'Link Instagram wajib diisi.',
            'instagram.url' => 'Link Instagram harus berupa URL yang valid.',
            'instagram.max' => 'Link Instagram maksimal 255 karakter.',
            'google_maps.required' => 'Link Google Maps wajib diisi.',
            'google_maps.max' => 'Link Google Maps maksimal 500 karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.max' => 'Alamat maksimal 500 karakter.',
            'email.email' => 'Format email tidak valid.',
            'telepon.max' => 'Nomor telepon maksimal 30 karakter.',
            'jam_buka_weekday.max' => 'Jam buka weekday maksimal 100 karakter.',
            'jam_buka_weekend.max' => 'Jam buka weekend maksimal 100 karakter.',
        ];
    }
}