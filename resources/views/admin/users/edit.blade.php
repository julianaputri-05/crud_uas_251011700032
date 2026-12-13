@extends('layouts.admin')
@section('title', 'Edit User')
@section('breadcrumb', 'Admin / Data User / Edit')
@section('page_title', 'Edit User')
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Form Edit User</h2><p class="panel-sub">Perbarui data akun <strong>{{ $user->name }}</strong>.</p></div><a href="{{ route('admin.users.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a></div>
    <div class="panel-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('admin.users._form')
        </form>
    </div>
</div>
@endsection