@extends('layouts.admin')
@section('title', 'Detail Kontak')
@section('breadcrumb', 'Admin / Kontak / Detail')
@section('page_title', 'Detail Kontak')
@section('content')
<div class="panel">
    <div class="panel-header">
        <div><h2 class="panel-title">Detail Kontak</h2><p class="panel-sub">Informasi kontak yang tampil di website.</p></div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn-ungu"><i class="bi bi-pencil-square"></i> Edit</a>
            <a href="{{ route('admin.contacts.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <div class="panel-body">
        <div class="row g-4">
            <div class="col-md-6"><div class="detail-label">WhatsApp</div><div class="detail-value"><a href="{{ $contact->whatsapp_link }}" target="_blank" style="color:var(--ungu);font-weight:700;">{{ $contact->whatsapp }}</a><div class="form-hint mt-1">Link: {{ $contact->whatsapp_link }}</div></div></div>
            <div class="col-md-6"><div class="detail-label">Telepon</div><div class="detail-value">{{ $contact->telepon ?? '-' }}</div></div>
            <div class="col-md-6"><div class="detail-label">Instagram</div><div class="detail-value"><a href="{{ $contact->instagram }}" target="_blank" style="color:var(--ungu);word-break:break-word;">{{ $contact->instagram }}</a></div></div>
            <div class="col-md-6"><div class="detail-label">Email</div><div class="detail-value">{{ $contact->email ?? '-' }}</div></div>
            <div class="col-12"><div class="detail-label">Google Maps</div><div class="detail-value"><a href="{{ $contact->google_maps }}" target="_blank" style="color:var(--ungu);word-break:break-word;">{{ $contact->google_maps }}</a></div></div>
            <div class="col-12"><div class="detail-label">Alamat</div><div class="detail-value">{{ $contact->alamat }}</div></div>
            <div class="col-md-6"><div class="detail-label">Jam Buka (Senin - Jumat)</div><div class="detail-value">{{ $contact->jam_buka_weekday ?? '-' }}</div></div>
            <div class="col-md-6"><div class="detail-label">Jam Buka (Sabtu - Minggu)</div><div class="detail-value">{{ $contact->jam_buka_weekend ?? '-' }}</div></div>
        </div>
        <div class="mt-4 pt-3" style="border-top:1px solid var(--abu-muda);">
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="form-delete" data-name="kontak ini" data-title="Hapus kontak?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-abu" style="color:#D95C6A;border-color:#F0D6D9;background:#FFF8F8;"><i class="bi bi-trash3"></i> Hapus Kontak</button>
            </form>
        </div>
    </div>
</div>
@endsection