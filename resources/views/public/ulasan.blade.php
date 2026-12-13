@extends('layouts.public')
@section('title', 'Ulasan - Saung Lembayung')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="row align-items-end g-3">
                <div class="col-lg-7 reveal">
                    <span class="eyebrow"><i class="bi bi-chat-heart"></i> Ulasan Pelanggan</span>
                    <h1 class="page-hero-title">Cerita Rasa dari <span class="text-ungu">Pengunjung</span></h1>
                    <p class="page-hero-lead">Terima kasih sudah mampir ke Saung Lembayung. Baca pengalaman mereka, lalu bagikan ceritamu juga.</p>
                </div>
                <div class="col-lg-5 reveal">
                    <div class="page-hero-aside">
                        <div class="aside-num">{{ number_format($rataRating, 1) }}</div>
                        <div class="aside-text">
                            <span class="rating-stars" aria-label="Rating {{ $rataRating }} dari 5">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi {{ $i <= round($rataRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </span>
                            <br><span class="text-muted">dari {{ $totalUlasan }} ulasan</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section pt-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success-custom reveal mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="row g-4 g-lg-5">
                <div class="col-lg-5 reveal">
                    <div class="review-form-panel">
                        <span class="eyebrow"><i class="bi bi-pencil-square"></i> Tulis Ulasan</span>
                        <h2 class="contact-panel-title" style="font-size:1.7rem;">Bagikan Pengalamanmu</h2>
                        <p class="text-muted mb-4">Ceritakan menu favorit atau suasana yang kamu rasakan di Saung Lembayung.</p>

                        <form action="{{ route('ulasan.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="nama_pelanggan" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                                <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="form-control form-control-soft @error('nama_pelanggan') is-invalid @enderror" placeholder="Nama kamu" required>
                                @error('nama_pelanggan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label for="rating" class="form-label fw-semibold">Rating <span class="text-danger">*</span></label>
                                <select id="rating" name="rating" class="form-select form-control-soft @error('rating') is-invalid @enderror" required>
                                    <option value="">Pilih rating</option>
                                    @for($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                                    @endfor
                                </select>
                                @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-4">
                                <label for="komentar" class="form-label fw-semibold">Komentar <span class="text-danger">*</span></label>
                                <textarea id="komentar" name="komentar" rows="5" class="form-control form-control-soft @error('komentar') is-invalid @enderror" placeholder="Tulis pengalamanmu di sini..." required>{{ old('komentar') }}</textarea>
                                @error('komentar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Minimal 5 karakter, maksimal 1000 karakter.</div>
                            </div>
                            <button type="submit" class="btn-ungu w-100 justify-content-center"><i class="bi bi-send"></i> Kirim Ulasan</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3 reveal">
                        <div>
                            <h2 class="section-title mb-0" style="font-size:1.7rem;">Ulasan Terbaru</h2>
                            <p class="text-muted mb-0 small">Apa kata mereka tentang Saung Lembayung.</p>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        @forelse($ulasan as $item)
                            <article class="review-card reveal">
                                <div class="review-card-head">
                                    <div class="review-avatar">{{ strtoupper(substr($item->nama_pelanggan, 0, 1)) }}</div>
                                    <div class="review-meta">
                                        <div class="review-name">{{ $item->nama_pelanggan }}</div>
                                        <div class="review-date">{{ $item->created_at->translatedFormat('d F Y') }}</div>
                                    </div>
                                    <div class="review-stars" aria-label="Rating {{ $item->rating }} dari 5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="review-text">{{ $item->komentar }}</p>
                                @if($item->balasan_admin)
                                    <div class="review-reply">
                                        <div class="review-reply-head">
                                            <span class="review-reply-badge"><i class="bi bi-reply-fill"></i> Balasan Saung Lembayung</span>
                                            @if($item->dibalas_pada)
                                                <span class="review-reply-date">{{ $item->dibalas_pada->translatedFormat('d F Y') }}</span>
                                            @endif
                                        </div>
                                        <p class="review-reply-text">{{ $item->balasan_admin }}</p>
                                    </div>
                                @endif
                            </article>
                        @empty
                            <div class="empty-state reveal">
                                <i class="bi bi-chat-square-heart"></i>
                                <h5>Belum ada ulasan</h5>
                                <p>Jadilah yang pertama berbagi pengalaman di Saung Lembayung.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($ulasan->hasPages())
                        <div class="menu-pagination-wrap reveal">
                            <div class="menu-pagination-info text-muted small">
                                Menampilkan {{ $ulasan->firstItem() }}-{{ $ulasan->lastItem() }} dari {{ $ulasan->total() }} ulasan
                            </div>
                            <div class="menu-pagination">
                                {{ $ulasan->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
