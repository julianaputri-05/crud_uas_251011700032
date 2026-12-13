@extends('layouts.public')
@section('title', 'Kontak - Saung Lembayung')

@section('content')
    <section class="page-hero">
        <div class="container">
            <div class="reveal">
                <span class="eyebrow"><i class="bi bi-chat-dots"></i> Kontak & Lokasi</span>
                <h1 class="page-hero-title">Mari <span class="text-ungu">Mampir</span> ke Saung</h1>
                <p class="page-hero-lead">Ada pertanyaan, ingin reservasi, atau pesan untuk acara? Kami senang mendengar dari kamu.</p>
            </div>
        </div>
    </section>

    <section class="section pt-4">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5 reveal">
                    <div class="contact-panel h-100">
                        <h3 class="contact-panel-title">Informasi Kontak</h3>
                        <p class="text-muted mb-4">Hubungi kami melalui kanal di bawah ini. Respon tercepat lewat WhatsApp.</p>

                        <div class="contact-list">
                            <div class="contact-item">
                                <div class="contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
                                <div>
                                    <div class="contact-label">Alamat</div>
                                    <div class="contact-value">{{ $contact->alamat ?? 'Alamat belum diatur' }}</div>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon"><i class="bi bi-whatsapp"></i></div>
                                <div>
                                    <div class="contact-label">WhatsApp</div>
                                    <div class="contact-value">
                                        <a href="{{ $contact->whatsapp_link ?? '#' }}" target="_blank" class="link-ungu">{{ $contact->whatsapp ?? '-' }}</a>
                                    </div>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon"><i class="bi bi-instagram"></i></div>
                                <div>
                                    <div class="contact-label">Instagram</div>
                                    <div class="contact-value">
                                        <a href="{{ $contact->instagram ?? '#' }}" target="_blank" class="link-ungu">Kunjungi Instagram kami</a>
                                    </div>
                                </div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-icon"><i class="bi bi-clock-fill"></i></div>
                                <div>
                                    <div class="contact-label">Jam Buka</div>
                                    <div class="contact-value">{{ $contact->jam_buka_weekday ?? '-' }}</div>
                                    <div class="contact-value">{{ $contact->jam_buka_weekend ?? '-' }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-2">
                            <a href="{{ $contact->whatsapp_link ?? '#' }}" target="_blank" class="btn-ungu w-100 justify-content-center"><i class="bi bi-whatsapp"></i> Chat via WhatsApp</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 reveal">
                    <div class="map-panel h-100">
                        @if($contact && $contact->google_maps && $contact->google_maps !== '[GANTI_DENGAN_LINK_GOOGLE_MAPS]')
                            <div class="map-embed-wrap">
                                <iframe src="{{ $contact->google_maps }}" class="map-embed" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi Saung Lembayung"></iframe>
                            </div>
                        @else
                            <div class="map-placeholder">
                                <div class="map-placeholder-inner">
                                    <div class="map-placeholder-icon"><i class="bi bi-map"></i></div>
                                    <h3>Lokasi Saung Lembayung</h3>
                                    <p class="text-muted mb-4">Tautan Google Maps belum diatur. Hubungi kami via WhatsApp untuk petunjuk lokasi.</p>
                                    <a href="{{ $contact->whatsapp_link ?? '#' }}" target="_blank" class="btn-ungu-outline"><i class="bi bi-whatsapp"></i> Minta lokasi</a>
                                </div>
                                <div class="map-placeholder-pattern" aria-hidden="true"></div>
                            </div>
                        @endif
                        <div class="map-panel-footer">
                            <div>
                                <div class="fw-bold" style="color:var(--ungu-tua);">Siap disambut hangat</div>
                                <div class="text-muted small">Datang langsung atau reservasi lebih dulu.</div>
                            </div>
                            @if($contact && $contact->google_maps && $contact->google_maps !== '[GANTI_DENGAN_LINK_GOOGLE_MAPS]')
                                <a href="{{ $contact->google_maps }}" target="_blank" class="btn-ungu-outline btn-sm"><i class="bi bi-arrow-up-right"></i> Buka Maps</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection