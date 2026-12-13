@extends('layouts.public')
@section('title', 'Tentang Kami - Saung Lembayung')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="row align-items-end g-3">
                <div class="col-lg-7 reveal">
                    <span class="eyebrow"><i class="bi bi-heart"></i> Tentang Kami</span>
                    <h1 class="page-hero-title">Cerita di Balik <span class="text-ungu">Saung Lembayung</span></h1>
                    <p class="page-hero-lead">Masakan Sunda yang kami sajikan adalah rasa rumahan: sederhana, jujur, dan dibuat dengan sepenuh hati.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section pt-4">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-6 reveal">
                    <div class="story-photo-wrap">
                        <img src="{{ asset('images/suasana.jpeg') }}"
                             alt="Suasana hangat di Saung Lembayung"
                             class="story-photo"
                             loading="lazy">
                        <div class="story-badge">
                            <span class="story-badge-num">Sunda</span>
                            <span class="story-badge-text">rasa yang<br>merangkul</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 reveal">
                    <span class="eyebrow"><i class="bi bi-chat-heart"></i> Filosofi Kami</span>
                    <h2 class="section-title">Hangat Seperti <span class="text-ungu">Di Rumah</span></h2>
                    <p class="text-muted mb-3" style="line-height:1.9;">Saung Lembayung lahir dari keyakinan bahwa makanan enak tidak harus rumit. Cukup bahan yang segar, bumbu yang pas, dan niat untuk menyajikan yang terbaik. Dari sambal terasi yang diuleg dadakan sampai nasi liwet yang mengepul hangat, semuanya kami siapkan seperti memasak untuk keluarga sendiri.</p>
                    <p class="text-muted mb-0" style="line-height:1.9;">Nama "Lembayung" kami pilih karena ia menghadirkan rasa tenang, warna senja yang lembut, seperti suasana saung tempat orang berkumpul, makan bersama, dan pulang dengan hati yang lebih hangat.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-soft">
        <div class="container">
            <div class="section-head text-center reveal">
                <span class="eyebrow eyebrow-center"><i class="bi bi-stars"></i> Nilai Kami</span>
                <h2 class="section-title">Yang Kami <span class="text-ungu">Jaga</span></h2>
                <p class="section-sub">Hal-hal sederhana yang membuat setiap kunjungan terasa berarti.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 reveal">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-emoji-smile"></i></div>
                        <h3>Ramah & Tulus</h3>
                        <p>Kami menyambut setiap tamu seperti saudara. Datang lapar, pulang senang.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-flower1"></i></div>
                        <h3>Segar & Alami</h3>
                        <p>Bahan dipilih setiap hari agar rasa tetap segar, bersih, dan menggugah selera.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-music-note-beamed"></i></div>
                        <h3>Nuansa Sunda</h3>
                        <p>Dari rasa, cara saji, hingga suasana, kami merayakan kehangatan budaya Parahyangan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5 reveal">
                    <span class="eyebrow"><i class="bi bi-cup-hot"></i> Sekilas Saung</span>
                    <h2 class="section-title">Kecil, Hangat,<br><span class="text-ungu">Penuh Rasa.</span></h2>
                    <p class="text-muted" style="line-height:1.9;">Kami terus menambah dan merawat menu agar selalu ada alasan untuk kembali. Setiap hidangan adalah undangan untuk duduk sebentar, menikmati rasa, dan berbagi cerita.</p>
                </div>
                <div class="col-lg-7 reveal">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-tile">
                                <div class="stat-tile-num">{{ $totalMenu }}+</div>
                                <div class="stat-tile-label">Menu tersedia</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-tile">
                                <div class="stat-tile-num">{{ $totalKategori }}</div>
                                <div class="stat-tile-label">Kategori hidangan</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-tile">
                                <div class="stat-tile-num">100%</div>
                                <div class="stat-tile-label">Rasa rumahan</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-tile">
                                <div class="stat-tile-num"><i class="bi bi-heart-fill" style="font-size:1.8rem;"></i></div>
                                <div class="stat-tile-label">Dibuat dengan hati</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection