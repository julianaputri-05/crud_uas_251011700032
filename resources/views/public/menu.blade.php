@extends('layouts.public')
@section('title', 'Menu Kami - Saung Lembayung')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="row align-items-end g-3">
                <div class="col-lg-7 reveal">
                    <span class="eyebrow"><i class="bi bi-journal-richtext"></i> Menu Kami</span>
                    <h1 class="page-hero-title">Pilihan Rasa <span class="text-ungu">Sunda</span></h1>
                    <p class="page-hero-lead">Dari nasi hangat, lauk rumahan, sambal dadak, sampai minuman segar. Pilih menu favoritmu.</p>
                </div>
                <div class="col-lg-5 reveal">
                    <div class="page-hero-aside">
                        <div class="aside-num">{{ $totalMenu }}+</div>
                        <div class="aside-text">menu siap dipesan<br><span class="text-muted">dengan cita rasa Parahyangan</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section pt-4">
        <div class="container">
            <div class="filter-panel reveal">
                <form method="GET" action="{{ route('menu') }}" class="row g-3 align-items-end">
                    <div class="col-lg-5">
                        <label class="form-label fw-semibold small text-muted mb-1">Cari menu</label>
                        <div class="search-wrap">
                            <i class="bi bi-search"></i>
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control search-input" placeholder="Cari nasi liwet, sambal, es...">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label fw-semibold small text-muted mb-1">Kategori</label>
                        <select name="kategori" class="form-select filter-select">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn-ungu w-100 justify-content-center"><i class="bi bi-funnel"></i> Tampilkan</button>
                        @if(request('q') || request('kategori'))
                            <a href="{{ route('menu') }}" class="btn-ungu-outline justify-content-center" title="Reset"><i class="bi bi-x-lg"></i></a>
                        @endif
                    </div>
                </form>
            </div>

            @if(request('q') || request('kategori'))
                <div class="d-flex align-items-center justify-content-between gap-2 mb-3 reveal">
                    <p class="text-muted mb-0 small">
                        Menampilkan <strong class="text-ungu">{{ $menu->total() }}</strong> menu
                        @if(request('q')) untuk "<strong>{{ request('q') }}</strong>" @endif
                        @if(request('kategori')) di kategori <strong>{{ request('kategori') }}</strong> @endif
                    </p>
                </div>
            @endif

            <div class="row g-4">
                @forelse($menu as $item)
                    <div class="col-6 col-lg-3 reveal">
                        <article class="menu-card h-100 menu-item" role="button" tabindex="0"
                            data-name="{{ $item->nama_menu }}"
                            data-kategori="{{ $item->kategori }}"
                            data-harga="{{ $item->harga_format }}"
                            data-desc="{{ e($item->deskripsi) }}"
                            data-img="{{ $item->gambar_url }}"
                            data-rekomendasi="{{ $item->is_rekomendasi ? '1' : '0' }}">
                            <div class="menu-card-img">
                                <div class="menu-plate">
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_menu }}" loading="lazy" data-fallback="{{ asset('images/suasana.jpeg') }}" onerror="this.onerror=null; this.src=this.dataset.fallback;">
                                </div>
                                <span class="menu-badge-cat">{{ $item->kategori }}</span>
                                @if($item->is_rekomendasi)
                                    <span class="menu-badge-rec"><i class="bi bi-star-fill"></i> Favorit</span>
                                @endif
                                <div class="menu-card-hover"><span><i class="bi bi-eye"></i> Lihat detail</span></div>
                            </div>
                            <div class="menu-card-body">
                                <div class="menu-card-top">
                                    <h3 class="menu-card-title">{{ $item->nama_menu }}</h3>
                                    <div class="menu-card-price">{{ $item->harga_format }}</div>
                                </div>
                                <p class="menu-card-desc">{{ \Illuminate\Support\Str::limit($item->deskripsi, 72) }}</p>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-search-heart"></i>
                            <h5>Menu tidak ditemukan</h5>
                            <p>Coba kata kunci lain atau pilih kategori berbeda.</p>
                            <a href="{{ route('menu') }}" class="btn-ungu-outline mt-2">Lihat semua menu</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($menu->hasPages())
                <div class="menu-pagination-wrap reveal">
                    <div class="menu-pagination-info text-muted small">
                        Menampilkan {{ $menu->firstItem() }}-{{ $menu->lastItem() }} dari {{ $menu->total() }} menu
                    </div>
                    <div class="menu-pagination">
                        {{ $menu->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="section section-soft pt-0">
        <div class="container">
            <div class="cta-banner reveal">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="section-title mb-2" style="font-size:clamp(1.5rem,3vw,2.1rem);">Sudah menemukan yang kamu suka?</h2>
                        <p class="text-muted mb-0">Hubungi kami untuk pesan atau reservasi. Menu bisa ditanyakan langsung lewat WhatsApp.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ $contact->whatsapp_link ?? 'https://wa.me/6283835743695' }}" class="btn-ungu" target="_blank"><i class="bi bi-whatsapp"></i> Pesan Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Modal Detail Menu --}}
    <div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content modal-menu">
                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <img id="modalImg" src="" alt="" class="modal-menu-img">
                        </div>
                        <div class="col-md-6 p-4 p-lg-5 d-flex flex-column justify-content-center">
                            <span class="menu-badge-cat align-self-start mb-3" id="modalKat"></span>
                            <p class="modal-rekom mb-2" id="modalRekom"><i class="bi bi-star-fill"></i> Rekomendasi Saung</p>
                            <h3 class="modal-menu-title" id="menuModalLabel"></h3>
                            <p class="modal-menu-price" id="modalHarga"></p>
                            <p class="text-muted mb-4" id="modalDesc" style="line-height:1.8;"></p>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ $contact->whatsapp_link ?? 'https://wa.me/6283835743695' }}" target="_blank" class="btn-ungu"><i class="bi bi-whatsapp"></i> Pesan menu ini</a>
                                <button type="button" class="btn-ungu-outline" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="modal-close-btn" data-bs-dismiss="modal" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
            </div>
        </div>
    </div>
@endsection