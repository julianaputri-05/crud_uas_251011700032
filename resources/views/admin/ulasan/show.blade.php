@extends('layouts.admin')

@section('title', 'Detail Ulasan')
@section('breadcrumb', 'Admin / Kelola Ulasan / Detail')
@section('page_title', 'Detail Ulasan')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Detail Ulasan</h2>
                <p class="panel-sub">Informasi lengkap ulasan pelanggan dan tanggapan admin.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.ulasan.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </div>
        <div class="panel-body">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="mb-3 d-flex gap-2 flex-wrap">
                        @if($ulasan->is_tampil)
                            <span class="badge-reco" style="background:#EAF6EF;color:#2E7D57;"><i class="bi bi-check-circle me-1"></i>Tampil di website</span>
                        @else
                            <span class="badge-reco" style="background:#F3F2F6;color:#777;"><i class="bi bi-eye-slash me-1"></i>Tersembunyi</span>
                        @endif
                        @if($ulasan->balasan_admin)
                            <span class="badge-reco" style="background:#F3EEFC;color:#6C3FC5;"><i class="bi bi-reply-fill me-1"></i>Sudah Dibalas</span>
                        @else
                            <span class="badge-reco" style="background:#FFF8E8;color:#9A7A2F;"><i class="bi bi-clock me-1"></i>Belum Dibalas</span>
                        @endif
                    </div>
                    <div class="mb-3">
                        <div class="detail-label">Nama Pelanggan</div>
                        <h3 style="font-family:'Fraunces',Georgia,serif;color:var(--ungu-tua);margin:0;font-size:1.9rem;">{{ $ulasan->nama_pelanggan }}</h3>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div class="detail-label">Rating</div>
                            <div class="detail-value" style="color:#D9A441;font-size:1.2rem;">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= $ulasan->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                                <span class="ms-2" style="color:var(--abu-gelap);font-size:.95rem;font-weight:700;">{{ $ulasan->rating }}/5</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Tanggal Kirim</div>
                            <div class="detail-value fw-semibold">{{ $ulasan->created_at->translatedFormat('d F Y, H:i') }} WIB</div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="detail-label">Komentar Pelanggan</div>
                        <div class="detail-value" style="white-space:pre-line;">{{ $ulasan->komentar }}</div>
                    </div>

                    <div class="p-4 mb-4" style="background:#F8F5FC;border:1px solid #E8DEEF;border-radius:20px;">
                        <div class="d-flex justify-content-between gap-2 flex-wrap align-items-start mb-2">
                            <div>
                                <div class="fw-bold" style="color:#5A3478;"><i class="bi bi-reply-fill me-1"></i> Balasan Saung Lembayung</div>
                                <div class="small text-muted">{{ $ulasan->dibalas_pada ? $ulasan->dibalas_pada->translatedFormat('d F Y, H:i') . ' WIB' : 'Belum ada balasan' }}</div>
                            </div>
                        </div>
                        @if($ulasan->balasan_admin)
                            <div style="color:#4A4352;line-height:1.85;white-space:pre-line;">{{ $ulasan->balasan_admin }}</div>
                        @else
                            <div class="text-muted">Belum ada tanggapan dari admin.</div>
                        @endif
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <form action="{{ route('admin.ulasan.toggleTampil', $ulasan) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-ungu-soft">
                                <i class="bi {{ $ulasan->is_tampil ? 'bi-eye-slash' : 'bi-eye' }} me-1"></i>
                                {{ $ulasan->is_tampil ? 'Sembunyikan Ulasan' : 'Tampilkan Ulasan' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.ulasan.destroy', $ulasan) }}" method="POST" class="form-delete d-inline" data-name="ulasan dari {{ $ulasan->nama_pelanggan }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger" style="border-radius:12px;font-weight:700;"><i class="bi bi-trash3 me-1"></i> Hapus Ulasan</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="p-4" style="background:#fff;border:1px solid #E8DEEF;border-radius:22px;box-shadow:0 6px 18px rgba(40,30,50,0.04);">
                        <h4 style="font-family:'Fraunces',Georgia,serif;color:#3B1D6E;font-size:1.25rem;margin-bottom:.35rem;">Tanggapi Ulasan</h4>
                        <p class="text-muted small mb-3">Balasan ini akan tampil di halaman ulasan publik.</p>
                        <form action="{{ route('admin.ulasan.reply', $ulasan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <label for="balasan_admin" class="form-label">Balasan Admin</label>
                            <textarea name="balasan_admin" id="balasan_admin" rows="6" class="form-control @error('balasan_admin') is-invalid @enderror" style="border-radius:14px;" placeholder="Tulis balasan hangat untuk pelanggan...">{{ old('balasan_admin', $ulasan->balasan_admin) }}</textarea>
                            @error('balasan_admin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-hint">Kosongkan lalu simpan untuk menghapus balasan.</div>
                            <button type="submit" class="btn-ungu w-100 justify-content-center mt-3"><i class="bi bi-send"></i> Simpan Balasan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
