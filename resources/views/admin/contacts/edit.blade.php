@extends('layouts.admin')
@section('title', 'Edit Kontak')
@section('breadcrumb', 'Admin / Kontak / Edit')
@section('page_title', 'Edit Kontak')
@section('content')
<div class="panel">
    <div class="panel-header"><div><h2 class="panel-title">Form Edit Kontak</h2><p class="panel-sub">Perbarui informasi kontak restoran.</p></div><a href="{{ route('admin.contacts.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a></div>
    <div class="panel-body">
        <form action="{{ route('admin.contacts.update', $contact) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('admin.contacts._form')
        </form>
    </div>
</div>
@endsection