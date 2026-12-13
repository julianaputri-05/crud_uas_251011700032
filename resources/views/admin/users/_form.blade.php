@php $isEdit = isset($user); @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="Nama lengkap" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $user->username ?? '') }}" placeholder="Username unik" required>
        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-hint">Gunakan huruf, angka, strip, atau garis bawah.</div>
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email <span class="text-muted fw-normal">(opsional)</span></label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="email@contoh.com">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6"></div>
    <div class="col-md-6">
        <label for="password" class="form-label">Password @if(!$isEdit)<span class="text-danger">*</span>@else<span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span>@endif</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 6 karakter" {{ $isEdit ? '' : 'required' }}>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Konfirmasi Password @if(!$isEdit)<span class="text-danger">*</span>@endif</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" {{ $isEdit ? '' : 'required' }}>
    </div>
</div>
<div class="d-flex gap-2 flex-wrap mt-4 pt-3" style="border-top:1px solid var(--abu-muda);">
    <button type="submit" class="btn-ungu"><i class="bi bi-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan User' }}</button>
    <a href="{{ route('admin.users.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
</div>