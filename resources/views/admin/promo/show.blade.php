@extends('layouts.admin')

@section('title', 'Detail Promo')
@section('breadcrumb', 'Admin / Data Promo / Detail')
@section('page_title', 'Detail Promo')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Detail Promo</h2>
                <p class="panel-sub">Informasi lengkap promo yang dipilih.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.promo.edit', $promo) }}" class="btn-ungu-soft"><i class="bi bi-pencil-square"></i> Edit</a>
                <a href="{{ route('admin.promo.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </div>
        <div class="panel-body">
            <div class="row g-4">
                <div class="col-lg-5">
                    <img src="{{ $promo->gambar_url }}" alt="{{ $promo->judul }}" class="detail-img">
                </div>
                <div class="col-lg-7">
                    <div class="mb-3">
                        @if($promo->is_aktif)
                            <span class="badge-reco" style="background:#EAF6EF;color:#2E7D57;"><i class="bi bi-check-circle me-1"></i>Aktif</span>
                        @else
                            <span class="badge-reco" style="background:#F3F2F6;color:#777;">Nonaktif</span>
                        @endif
                        <span class="badge-kat ms-1">{{ $promo->diskon_label }}</span>
                    </div>
                    <div class="mb-3">
                        <div class="detail-label">Judul Promo</div>
                        <h3 style="font-family:'Fraunces',Georgia,serif;color:var(--ungu-tua);margin:0;font-size:1.9rem;">{{ $promo->judul }}</h3>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div class="detail-label">Kode Promo</div>
                            <div class="detail-value fw-semibold">{{ $promo->kode_promo ?: '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Berlaku Sampai</div>
                            <div class="detail-value fw-semibold">{{ $promo->berlaku_sampai_format }}</div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="detail-label">Deskripsi</div>
                        <div class="detail-value">{{ $promo->deskripsi }}</div>
                    </div>
                    <form action="{{ route('admin.promo.destroy', $promo) }}" method="POST" class="form-delete" data-name="{{ $promo->judul }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger" style="border-radius:12px;font-weight:700;"><i class="bi bi-trash3 me-1"></i> Hapus Promo</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
