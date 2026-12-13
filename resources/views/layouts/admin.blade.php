<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') â€” Admin Saung Lembayung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="mark"><i class="bi bi-flower2"></i></div>
                <div>
                    <div class="name">Saung Lembayung</div>
                    <div class="sub">Admin Panel</div>
                </div>
            </div>
            <nav class="sidebar-nav">
                <div class="nav-section">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('admin.menu.index') }}" class="side-link {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Data Menu
                </a>
                <a href="{{ route('admin.promo.index') }}" class="side-link {{ request()->routeIs('admin.promo.*') ? 'active' : '' }}">
                    <i class="bi bi-ticket-perforated"></i> Data Promo
                </a>
                <a href="{{ route('admin.ulasan.index') }}" class="side-link {{ request()->routeIs('admin.ulasan.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-heart"></i> Kelola Ulasan
                </a>
                <a href="{{ route('admin.users.index') }}" class="side-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data User
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="side-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                    <i class="bi bi-telephone"></i> Kontak
                </a>
                <div class="nav-section">Lainnya</div>
                <a href="{{ route('home') }}" class="side-link" target="_blank">
                    <i class="bi bi-globe2"></i> Lihat Website
                </a>
                <a href="{{ route('admin.menu.exportPdf') }}" class="side-link" target="_blank" rel="noopener">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </nav>
            <div class="sidebar-foot">
                <div class="user-mini">
                    <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    <div>
                        <div class="uname">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="urole">Administrator</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout-side"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </aside>

        <div class="main-wrap">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="btn-sidebar-toggle" id="sidebarToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button>
                    <div>
                        <p class="page-breadcrumb">@yield('breadcrumb', 'Admin / Dashboard')</p>
                        <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
                    </div>
                </div>
                <div class="topbar-right">
                    <span class="topbar-date"><i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}</span>
                    <div class="topbar-user">
                        <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                        <div class="meta">
                            <div class="n">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="r">{{ auth()->user()->username ?? 'admin' }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="content-area">
                @if(session('success'))
                    <div class="alert alert-success alert-app alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-app alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="admin-footer">
                <span>&copy; 2026 Saung Lembayung &middot; Panel Admin</span>
                <span>Prodi Sistem Informasi â€“ Universitas Pamulang</span>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        (function(){
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggle = document.getElementById('sidebarToggle');
            function closeSidebar(){ sidebar.classList.remove('show'); overlay.classList.remove('show'); }
            if(toggle){ toggle.addEventListener('click', function(){ sidebar.classList.toggle('show'); overlay.classList.toggle('show'); }); }
            if(overlay){ overlay.addEventListener('click', closeSidebar); }

            // Konfirmasi hapus dengan SweetAlert2
            document.addEventListener('submit', function(e){
                const form = e.target.closest('.form-delete');
                if(!form) return;
                e.preventDefault();
                const name = form.dataset.name || 'data ini';
                const title = form.dataset.title || 'Hapus data?';
                Swal.fire({
                    title: title,
                    html: 'Anda yakin ingin menghapus <strong>' + name + '</strong>? Tindakan ini tidak bisa dibatalkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#D95C6A',
                    cancelButtonColor: '#8A8A99',
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => { if(result.isConfirmed) form.submit(); });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
