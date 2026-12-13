@extends('layouts.admin')
@section('title', 'Tambah User')
@section('breadcrumb', 'Admin / Data User / Tambah')
@section('page_title', 'Tambah User')
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Form Tambah User</h2><p class="panel-sub">Buat akun admin baru untuk mengelola sistem.</p></div><a href="{{ route('admin.users.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a></div>
    <div class="panel-body">
        <form action="{{ route('admin.users.store') }}" method="POST" novalidate>
            @csrf
            @include('admin.users._form')
        </form>
    </div>
</div>
@endsection