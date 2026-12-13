@php $isEdit = isset($promo); @endphp
<div class="row g-4">
    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Judul Promo <span class="text-danger">*</span></label>
                <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $promo->judul ?? '') }}" placeholder="Contoh: Paket Nasi Liwet Saung" required>
                @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Label Diskon <span class="text-danger">*</span></label>
                <input type="text" name="diskon_label" class="form-control @error('diskon_label') is-invalid @enderror" value="{{ old('diskon_label', $promo->diskon_label ?? '') }}" placeholder="Contoh: Diskon 20%" required>
                @error('diskon_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Kode Promo</label>
                <input type="text" name="kode_promo" class="form-control @error('kode_promo') is-invalid @enderror" value="{{ old('kode_promo', $promo->kode_promo ?? '') }}" placeholder="Contoh: LIWETHEMAT">
                @error('kode_promo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-hint">Opsional. Kosongkan jika promo tanpa kode.</div>
            </div>
            <div class="col-md-6">
                <label class="form-label">Berlaku Sampai</label>
                <input type="date" name="berlaku_sampai" class="form-control @error('berlaku_sampai') is-invalid @enderror" value="{{ old('berlaku_sampai', isset($promo) && $promo->berlaku_sampai ? $promo->berlaku_sampai->format('Y-m-d') : '') }}">
                @error('berlaku_sampai') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi Promo <span class="text-danger">*</span></label>
                <textarea name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Jelaskan detail promo..." required>{{ old('deskripsi', $promo->deskripsi ?? '') }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-12">
                <label class="form-label">Gambar Promo</label>
                <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-hint">{{ $isEdit ? 'Kosongkan jika tidak ingin mengganti gambar. ' : '' }}Format: JPG, JPEG, PNG, WEBP. Maks 2 MB.</div>
            </div>
            <div class="col-12">
                <div class="form-check form-switch" style="padding-left:2.5rem;">
                    <input class="form-check-input" type="checkbox" role="switch" id="is_aktif" name="is_aktif" value="1" {{ old('is_aktif', $promo->is_aktif ?? true) ? 'checked' : '' }} style="width:2.6em;height:1.35em;cursor:pointer;">
                    <label class="form-check-label fw-semibold" for="is_aktif" style="padding-top:.2rem;">Tampilkan promo di website (aktif)</label>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <label class="form-label">Preview Gambar</label>
        <div class="preview-wrap">
            <img id="gambarPreview" src="{{ $isEdit ? $promo->gambar_url : asset('images/suasana.jpeg') }}" alt="Preview gambar promo">
        </div>
        <p class="form-hint mt-2 mb-0">Preview akan berubah saat gambar baru dipilih.</p>
    </div>
</div>
<div class="d-flex gap-2 mt-4 pt-3" style="border-top:1px solid #ECE8F2;">
    <button type="submit" class="btn-ungu"><i class="bi bi-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Promo' }}</button>
    <a href="{{ route('admin.promo.index') }}" class="btn-abu">Batal</a>
</div>
