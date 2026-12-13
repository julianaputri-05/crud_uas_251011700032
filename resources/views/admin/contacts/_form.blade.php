@php $isEdit = isset($contact); @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label for="whatsapp" class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp ?? '') }}" placeholder="Contoh: 083835743695" required>
        @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-hint">Nomor akan otomatis dibuat jadi link wa.me di halaman depan.</div>
    </div>
    <div class="col-md-6">
        <label for="telepon" class="form-label">Telepon <span class="text-muted fw-normal">(opsional)</span></label>
        <input type="text" class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon', $contact->telepon ?? '') }}" placeholder="Contoh: (022) 700-1234">
        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="instagram" class="form-label">Link Instagram <span class="text-danger">*</span></label>
        <input type="url" class="form-control @error('instagram') is-invalid @enderror" id="instagram" name="instagram" value="{{ old('instagram', $contact->instagram ?? '') }}" placeholder="https://www.instagram.com/..." required>
        @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email <span class="text-muted fw-normal">(opsional)</span></label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $contact->email ?? '') }}" placeholder="email@contoh.com">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label for="google_maps" class="form-label">Link Google Maps <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('google_maps') is-invalid @enderror" id="google_maps" name="google_maps" value="{{ old('google_maps', $contact->google_maps ?? '') }}" placeholder="https://maps.google.com/..." required>
        @error('google_maps') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-hint">Isi dengan link Google Maps lokasi restoran. Bisa diganti nanti dari halaman admin.</div>
    </div>
    <div class="col-12">
        <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" placeholder="Alamat lengkap restoran" required>{{ old('alamat', $contact->alamat ?? '') }}</textarea>
        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="jam_buka_weekday" class="form-label">Jam Buka (Senin - Jumat)</label>
        <input type="text" class="form-control @error('jam_buka_weekday') is-invalid @enderror" id="jam_buka_weekday" name="jam_buka_weekday" value="{{ old('jam_buka_weekday', $contact->jam_buka_weekday ?? '') }}" placeholder="Contoh: Senin - Jumat: 10.00 - 22.00 WIB">
        @error('jam_buka_weekday') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="jam_buka_weekend" class="form-label">Jam Buka (Sabtu - Minggu)</label>
        <input type="text" class="form-control @error('jam_buka_weekend') is-invalid @enderror" id="jam_buka_weekend" name="jam_buka_weekend" value="{{ old('jam_buka_weekend', $contact->jam_buka_weekend ?? '') }}" placeholder="Contoh: Sabtu - Minggu: 09.00 - 23.00 WIB">
        @error('jam_buka_weekend') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="d-flex gap-2 flex-wrap mt-4 pt-3" style="border-top:1px solid var(--abu-muda);">
    <button type="submit" class="btn-ungu"><i class="bi bi-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kontak' }}</button>
    <a href="{{ route('admin.contacts.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>