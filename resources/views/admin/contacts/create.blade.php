@extends('layouts.admin')
@section('title', 'Tambah Kontak')
@section('breadcrumb', 'Admin / Kontak / Tambah')
@section('page_title', 'Tambah Kontak')
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Form Tambah Kontak</h2><p class="panel-sub">Tambahkan informasi kontak restoran.</p></div><a href="{{ route('admin.contacts.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a></div>
    <div class="panel-body">
        <form action="{{ route('admin.contacts.store') }}" method="POST" novalidate>
            @csrf
            @include('admin.contacts._form')
        </form>
    </div>
</div>
@endsection