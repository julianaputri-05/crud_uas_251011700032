@extends('layouts.public')
@section('title', 'Promo - Saung Lembayung')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="reveal">
                <span class="eyebrow"><i class="bi bi-ticket-perforated"></i> Promo Saung</span>
                <h1 class="page-hero-title">Promo Hangat <span class="text-ungu">Untukmu</span></h1>
                <p class="page-hero-lead">Penawaran spesial dari dapur Saung Lembayung. Nikmati rasa Sunda favorit dengan harga yang lebih bersahabat.</p>
            </div>
        </div>
    </section>

    <section class="section pt-4">
        <div class="container">
            <div class="row g-4">
                @forelse($promo as $item)
                    <div class="col-md-6 col-xl-4 reveal">
                        <article class="promo-card h-100">
                            <div class="promo-card-media">
                                <div class="promo-plate">
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy" data-fallback="{{ asset('images/suasana.jpeg') }}" onerror="this.onerror=null; this.src=this.dataset.fallback;">
                                </div>
                                <span class="promo-badge">{{ $item->diskon_label }}</span>
                            </div>
                            <div class="promo-card-body">
                                <div class="promo-meta">
                                    <span class="promo-date"><i class="bi bi-calendar-event"></i> Berlaku sampai {{ $item->berlaku_sampai_format }}</span>
                                </div>
                                <h3 class="promo-title">{{ $item->judul }}</h3>
                                <p class="promo-desc">{{ $item->deskripsi }}</p>
                                <div class="promo-footer">
                                    @if($item->kode_promo)
                                        <div class="promo-code-wrap">
                                            <span class="promo-code-label">Kode</span>
                                            <span class="promo-code">{{ $item->kode_promo }}</span>
                                        </div>
                                    @else
                                        <span class="promo-code-note"><i class="bi bi-check2-circle"></i> Tanpa kode promo</span>
                                    @endif
                                    <a href="{{ $contact->whatsapp_link ?? 'https://wa.me/6283835743695' }}" target="_blank" class="btn-ungu-outline btn-sm"><i class="bi bi-whatsapp"></i> Tanya Promo</a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-ticket-perforated"></i>
                            <h5>Belum ada promo aktif</h5>
                            <p>Promo menarik akan segera hadir. Pantau terus halaman ini ya.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section section-soft pt-0">
        <div class="container">
            <div class="cta-banner reveal">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="section-title mb-2" style="font-size:clamp(1.5rem,3vw,2.1rem);">Ingin pesan dengan promo ini?</h2>
                        <p class="text-muted mb-0">Hubungi kami lewat WhatsApp untuk konfirmasi promo dan reservasi meja.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ $contact->whatsapp_link ?? 'https://wa.me/6283835743695' }}" class="btn-ungu" target="_blank"><i class="bi bi-whatsapp"></i> Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
