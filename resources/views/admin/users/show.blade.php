@extends('layouts.admin')
@section('title', 'Detail User')
@section('breadcrumb', 'Admin / Data User / Detail')
@section('page_title', 'Detail User')
@section('content')
<div class="panel">
    <div class="panel-header">
        <div><h2 class="panel-title">{{ $user->name }}</h2><p class="panel-sub">Detail akun pengguna.</p></div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn-ungu"><i class="bi bi-pencil-square"></i> Edit</a>
            <a href="{{ route('admin.users.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <div class="panel-body">
        <div class="row g-4">
            <div class="col-md-6"><div class="detail-label">Nama</div><div class="detail-value fw-bold">{{ $user->name }}</div></div>
            <div class="col-md-6"><div class="detail-label">Username</div><div class="detail-value">{{ $user->username }}</div></div>
            <div class="col-md-6"><div class="detail-label">Email</div><div class="detail-value">{{ $user->email ?? '-' }}</div></div>
            <div class="col-md-6"><div class="detail-label">Dibuat Pada</div><div class="detail-value">{{ $user->created_at?->format('d M Y, H:i') }}</div></div>
        </div>
        @if(auth()->id() !== $user->id)
        <div class="mt-4 pt-3" style="border-top:1px solid var(--abu-muda);">
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="form-delete" data-name="{{ $user->name }}" data-title="Hapus user?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-abu" style="color:#D95C6A;border-color:#F0D6D9;background:#FFF8F8;"><i class="bi bi-trash3"></i> Hapus User</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection