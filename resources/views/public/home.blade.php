@extends('layouts.public')
@section('title', 'Beranda - Saung Lembayung')

@section('content')
    {{-- HERO --}}
    <section class="hero-natural">
        <div class="container position-relative">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="hero-copy reveal">
                        <span class="eyebrow"><i class="bi bi-stars"></i> Rasa Autentik Parahyangan</span>
                        <h1 class="hero-title">Hangatnya Saung,<br><span class="text-ungu">Jujurnya Rasa Sunda.</span></h1>
                        <p class="hero-lead">Saung Lembayung menghadirkan masakan Sunda rumahan dari resep keluarga sambal dadak segar, lalapan renyah, dan hidangan hangat yang disajikan dengan hati.</p>
                        <div class="hero-actions">
                            <a href="{{ route('menu') }}" class="btn-ungu"><i class="bi bi-journal-richtext"></i> Lihat Menu Kami</a>
                            <a href="{{ $contact->whatsapp_link ?? 'https://wa.me/6283835743695' }}" class="btn-ungu-outline" target="_blank"><i class="bi bi-whatsapp"></i> Pesan / Reservasi</a>
                        </div>
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="hero-stat-num">{{ $totalMenu }}+</span>
                                <span class="hero-stat-label">Pilihan menu</span>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-stat-num">{{ $totalKategori }}</span>
                                <span class="hero-stat-label">Kategori rasa</span>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-stat-num">100%</span>
                                <span class="hero-stat-label">Cita rasa Sunda</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-visual reveal">
                        <div class="hero-photo-frame">
                            <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?q=80&w=1400&auto=format&fit=crop"
                                 alt="Hidangan khas Sunda yang disajikan hangat"
                                 class="hero-photo"
                                 data-fallback="{{ asset('images/saung.jpeg') }}"
                                 onerror="this.onerror=null; this.src=this.dataset.fallback;">
                            <div class="hero-photo-note">
                                <span class="note-icon"><i class="bi bi-heart-fill"></i></span>
                                <div>
                                    <div class="fw-bold">Dimasak hangat</div>
                                    <div class="small text-muted">dari bahan segar pilihan</div>
                                </div>
                            </div>
                        </div>
                        <div class="hero-batik" aria-hidden="true">
                            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M60 10 C70 30 90 40 110 60 C90 80 70 90 60 110 C50 90 30 80 10 60 C30 40 50 30 60 10Z" stroke="#7A4FA0" stroke-width="1.2"/>
                                <path d="M60 28 C66 40 80 48 92 60 C80 72 66 80 60 92 C54 80 40 72 28 60 C40 48 54 40 60 28Z" stroke="#7A4FA0" stroke-width="1.2"/>
                                <circle cx="60" cy="60" r="10" stroke="#7A4FA0" stroke-width="1.2"/>
                                <circle cx="60" cy="60" r="3" fill="#B497D6"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- NILAI / KEUNGGULAN --}}
    <section class="section section-soft">
        <div class="container">
            <div class="section-head text-center reveal">
                <span class="eyebrow eyebrow-center"><i class="bi bi-flower1"></i> Wilujeng Sumping</span>
                <h2 class="section-title">Rasa yang <span class="text-ungu">Akrap</span> di Hati</h2>
                <p class="section-sub">Bukan sekadar makan, tapi pengalaman rasa Sunda yang hangat seperti di saung keluarga.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 reveal">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-fire"></i></div>
                        <h3>Resep Turun-Temurun</h3>
                        <p>Racikan bumbu keluarga yang dijaga keasliannya, menghadirkan rasa Sunda yang jujur dan akrab.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-basket2"></i></div>
                        <h3>Bahan Segar Tiap Hari</h3>
                        <p>Lalapan renyah, sambal dadak, dan bahan pilihan yang diolah segar agar rasa tetap hidup.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-house-heart"></i></div>
                        <h3>Suasana Saung Hangat</h3>
                        <p>Tempat yang nyaman untuk makan bersama keluarga, teman, atau sekadar melepas rindu kampung.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MENU UNGGULAN --}}
    <section class="section">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4 reveal">
                <div>
                    <span class="eyebrow"><i class="bi bi-bookmark-star"></i> Menu Unggulan</span>
                    <h2 class="section-title mb-1">Pilihan Favorit <span class="text-ungu">Pelanggan</span></h2>
                    <p class="section-sub mb-0">Sekilas menu andalan kami. Lihat selengkapnya di halaman Menu Kami.</p>
                </div>
                <a href="{{ route('menu') }}" class="btn-ungu-outline align-self-start"><i class="bi bi-grid"></i> Lihat Semua Menu</a>
            </div>
            <div class="row g-4">
                @forelse($rekomendasi->isNotEmpty() ? $rekomendasi : $unggulan as $item)
                    <div class="col-6 col-lg-3 reveal">
                        <article class="menu-card h-100">
                            <div class="menu-card-img">
                                <div class="menu-plate">
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_menu }}" loading="lazy" data-fallback="{{ asset('images/suasana.jpeg') }}" onerror="this.onerror=null; this.src=this.dataset.fallback;">
                                </div>
                                <span class="menu-badge-cat">{{ $item->kategori }}</span>
                                @if($item->is_rekomendasi)
                                    <span class="menu-badge-rec"><i class="bi bi-star-fill"></i> Favorit</span>
                                @endif
                            </div>
                            <div class="menu-card-body">
                                <div class="menu-card-top">
                                    <h3 class="menu-card-title">{{ $item->nama_menu }}</h3>
                                    <div class="menu-card-price">{{ $item->harga_format }}</div>
                                </div>
                                <p class="menu-card-desc">{{ \Illuminate\Support\Str::limit($item->deskripsi, 70) }}</p>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="bi bi-egg-fried"></i>
                            <h5>Menu sedang disiapkan</h5>
                            <p>Menu lezat akan segera hadir di sini.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- CERITA SINGKAT --}}
    <section class="section section-soft">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-6 reveal">
                    <div class="story-photo-wrap">
                        <img src="https://images.unsplash.com/photo-1512058564366-18510be2db19?q=80&w=1400&auto=format&fit=crop"
                             alt="Suasana hidangan Nusantara yang hangat"
                             class="story-photo"
                             data-fallback="{{ asset('images/saung.jpeg') }}"
                             onerror="this.onerror=null; this.src=this.dataset.fallback;">
                    </div>
                </div>
                <div class="col-lg-6 reveal">
                    <span class="eyebrow"><i class="bi bi-chat-heart"></i> Cerita Kami</span>
                    <h2 class="section-title">Dari Dapur Keluarga,<br><span class="text-ungu">Untuk Meja Makanmu.</span></h2>
                    <p class="text-muted mb-3" style="line-height:1.85;">Saung Lembayung lahir dari kebiasaan sederhana: memasak dengan rasa, menyajikan dengan tulus. Kami percaya makanan Sunda terbaik adalah yang membuat orang merasa pulang hangat, akrab, dan penuh cerita.</p>
                    <p class="text-muted mb-4" style="line-height:1.85;">Setiap sambal diuleg seperlunya, lalapan dipilih yang segar, dan setiap piring disiapkan agar kamu bisa menikmati rasa Parahyangan dengan tenang.</p>
                    <a href="{{ route('tentang') }}" class="btn-ungu-outline"><i class="bi bi-arrow-right"></i> Kenali Saung Lembayung</a>
                </div>
            </div>
        </div>
    </section>

    {{-- AJAKAN / KONTAK SINGKAT --}}
    <section class="section">
        <div class="container">
            <div class="cta-banner reveal">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="eyebrow"><i class="bi bi-geo-alt"></i> Mampir ke Saung</span>
                        <h2 class="section-title mb-2">Siap Menikmati Hangatnya <span class="text-ungu">Masakan Sunda</span>?</h2>
                        <p class="text-muted mb-0">Pesan meja atau tanya menu favorit lewat WhatsApp. Kami siap menyambut dengan hangat.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ $contact->whatsapp_link ?? 'https://wa.me/6283835743695' }}" class="btn-ungu" target="_blank"><i class="bi bi-whatsapp"></i> Hubungi Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection