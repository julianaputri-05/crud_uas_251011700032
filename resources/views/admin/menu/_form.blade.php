@php
    $isEdit = isset($menu);
@endphp

<div class="row g-4">
    <div class="col-lg-8">
        <div class="mb-3">
            <label for="nama_menu" class="form-label">Nama Menu <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('nama_menu') is-invalid @enderror" id="nama_menu" name="nama_menu"
                   value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" placeholder="Contoh: Nasi Liwet Sunda Komplit" required>
            @error('nama_menu') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $menu->kategori ?? '') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga"
                           value="{{ old('harga', $menu->harga ?? '') }}" placeholder="Contoh: 25000" min="1000" step="500" required>
                    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-hint">Masukkan nominal angka saja, minimal Rp 1.000.</div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4"
                      placeholder="Tuliskan deskripsi singkat menu..." required>{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="level_pedas" class="form-label">Level Pedas</label>
                    <select class="form-select @error('level_pedas') is-invalid @enderror" id="level_pedas" name="level_pedas">
                        @php $lp = (int) old('level_pedas', $menu->level_pedas ?? 0); @endphp
                        <option value="0" {{ $lp === 0 ? 'selected' : '' }}>0 - Tidak pedas</option>
                        <option value="1" {{ $lp === 1 ? 'selected' : '' }}>1 - Pedas ringan</option>
                        <option value="2" {{ $lp === 2 ? 'selected' : '' }}>2 - Pedas sedang</option>
                        <option value="3" {{ $lp === 3 ? 'selected' : '' }}>3 - Pedas nampol</option>
                    </select>
                    @error('level_pedas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label d-block">Status Menu</label>
                    <div class="form-check form-switch mt-2" style="padding-top:.45rem;">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_rekomendasi" name="is_rekomendasi" value="1"
                               {{ old('is_rekomendasi', $menu->is_rekomendasi ?? false) ? 'checked' : '' }} style="width:2.6em;height:1.35em;cursor:pointer;">
                        <label class="form-check-label ms-2" for="is_rekomendasi" style="cursor:pointer;">Jadikan menu rekomendasi chef</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Menu @if(!$isEdit)<span class="text-danger">*</span>@else<span class="text-muted fw-normal">(opsional, isi jika ingin ganti)</span>@endif</label>
            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" {{ $isEdit ? '' : 'required' }}>
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <div class="form-hint">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</div>
        </div>
    </div>

    <div class="col-lg-4">
        <label class="form-label">Preview Gambar</label>
        <div class="preview-wrap">
            <img id="gambarPreview" src="{{ $isEdit ? $menu->gambar_url : asset('images/suasana.jpeg') }}" alt="Preview gambar menu">
        </div>
        <div class="form-hint mt-2 text-center">Preview akan berubah saat kamu memilih gambar baru.</div>
    </div>
</div>

<div class="d-flex gap-2 flex-wrap mt-4 pt-3" style="border-top:1px solid var(--abu-muda);">
    <button type="submit" class="btn-ungu"><i class="bi bi-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Menu' }}</button>
    <a href="{{ route('admin.menu.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>
