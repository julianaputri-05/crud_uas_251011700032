<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Saung Lembayung, restoran masakan Sunda tradisional dengan cita rasa autentik Parahyangan.">
    <title>@yield('title', 'Saung Lembayung - Rasa Autentik Parahyangan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/public.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @php $c = $contact ?? \App\Models\Contact::latest()->first(); @endphp
    <nav class="navbar navbar-expand-lg nav-saung sticky-top">
        <div class="container-fluid px-lg-2">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5C3 6.35786 6.35786 3 10.5 3H13.5C17.6421 3 21 6.35786 21 10.5V11C21 15.4183 17.4183 19 13 19H11C6.58172 19 3 15.4183 3 11V10.5Z"/><path d="M8 19V21M16 19V21M8 8H8.01M12 7V11M16 8H16.01"/></svg>
                </span>
                <span class="brand-name">Saung <span class="brand-accent">Lembayung</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMain">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 nav-pills-saung">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('menu') ? 'active' : '' }}" href="{{ route('menu') }}" @if(request()->routeIs('menu')) aria-current="page" @endif>Menu Kami</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('promo') ? 'active' : '' }}" href="{{ route('promo') }}" @if(request()->routeIs('promo')) aria-current="page" @endif>Promo</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('ulasan') ? 'active' : '' }}" href="{{ route('ulasan') }}" @if(request()->routeIs('ulasan')) aria-current="page" @endif>Ulasan</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}" @if(request()->routeIs('tentang')) aria-current="page" @endif>Tentang</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}" @if(request()->routeIs('kontak')) aria-current="page" @endif>Kontak</a></li>
                </ul>
                <div class="d-flex gap-2 align-items-center">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn-ungu"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn-ungu-outline"><i class="bi bi-person"></i> Login Admin</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="footer-saung">
        <div class="container position-relative">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <div class="footer-brand">Saung Lembayung</div>
                    <p class="mb-3" style="max-width:380px;">Menghadirkan kehangatan masakan Sunda tradisional dari resep keluarga, bahan segar pilihan, dan suasana saung yang menenangkan.</p>
                    <div class="d-flex gap-3 fs-5">
                        <a href="{{ $c->instagram ?? '#' }}" target="_blank" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="{{ ($c && $c->google_maps && $c->google_maps !== '[GANTI_DENGAN_LINK_GOOGLE_MAPS]') ? $c->google_maps : ($c->whatsapp_link ?? '#') }}" target="_blank" aria-label="Google Maps"><i class="bi bi-geo-alt-fill"></i></a>
                        <a href="{{ $c->whatsapp_link ?? '#' }}" target="_blank" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="footer-title">Navigasi</div>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a></li>
                        <li><a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'is-active' : '' }}">Menu Kami</a></li>
                        <li><a href="{{ route('promo') }}" class="{{ request()->routeIs('promo') ? 'is-active' : '' }}">Promo</a></li>
                        <li><a href="{{ route('ulasan') }}" class="{{ request()->routeIs('ulasan') ? 'is-active' : '' }}">Ulasan</a></li>
                        <li><a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'is-active' : '' }}">Tentang</a></li>
                        <li><a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'is-active' : '' }}">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="footer-title">Jam Buka</div>
                    <ul class="footer-links">
                        <li><span style="color:#CFC6DE;">Senin - Jumat</span><br><span class="text-white">{{ trim(\Illuminate\Support\Str::after($c->jam_buka_weekday ?? 'Senin - Jumat: 10.00 - 22.00 WIB', ':')) }}</span></li>
                        <li><span style="color:#CFC6DE;">Sabtu - Minggu</span><br><span class="text-white">{{ trim(\Illuminate\Support\Str::after($c->jam_buka_weekend ?? 'Sabtu - Minggu: 09.00 - 23.00 WIB', ':')) }}</span></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between gap-2">
                <span>&copy; 2026 Saung Lembayung. Cita rasa Parahyangan.</span>
                <span>Prodi Sistem Informasi, Universitas Pamulang</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/public.js') }}"></script>
    @stack('scripts')
</body>
</html>