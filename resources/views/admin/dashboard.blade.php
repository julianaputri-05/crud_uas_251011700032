@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Admin / Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Menu</div>
                    <div class="stat-value">{{ $totalMenu }}</div>
                    <div class="stat-note">Item menu terdaftar</div>
                </div>
                <div class="stat-icon purple"><i class="bi bi-journal-text"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Kategori</div>
                    <div class="stat-value">{{ $totalKategori }}</div>
                    <div class="stat-note">Kategori aktif</div>
                </div>
                <div class="stat-icon lav"><i class="bi bi-tags"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Rekomendasi</div>
                    <div class="stat-value">{{ $menuRekomendasi }}</div>
                    <div class="stat-note">Menu pilihan chef</div>
                </div>
                <div class="stat-icon soft"><i class="bi bi-star"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Harga Tertinggi</div>
                    <div class="stat-value" style="font-size:1.45rem;">Rp {{ number_format($hargaTertinggi, 0, ',', '.') }}</div>
                    <div class="stat-note">Dari seluruh menu</div>
                </div>
                <div class="stat-icon gray"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel h-100">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Menu Terbaru</h2>
                        <p class="panel-sub">5 menu terakhir yang ditambahkan ke daftar.</p>
                    </div>
                    <a href="{{ route('admin.menu.index') }}" class="btn-ungu-soft"><i class="bi bi-arrow-right"></i> Lihat Semua</a>
                </div>
                <div class="panel-body p-0">
                    <div class="table-responsive">
                        <table class="table table-admin mb-0">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($latestMenu as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_menu }}" class="thumb-menu">
                                                <div>
                                                    <div class="fw-bold" style="color:var(--ungu-tua);">{{ $item->nama_menu }}</div>
                                                    <div style="font-size:.74rem;color:var(--abu);">ID #{{ $item->id_menu }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td><span class="badge-kat">{{ $item->kategori }}</span></td>
                                        <td class="price-text">{{ $item->harga_format }}</td>
                                        <td>
                                            @if($item->is_rekomendasi)
                                                <span class="badge-reco"><i class="bi bi-star-fill me-1"></i>Rekomendasi</span>
                                            @else
                                                <span style="font-size:.78rem;color:var(--abu);">Standar</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data menu.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel h-100">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Aksi Cepat</h2>
                        <p class="panel-sub">Pintasan pengelolaan data.</p>
                    </div>
                </div>
                <div class="panel-body d-grid gap-3">
                    <a href="{{ route('admin.menu.create') }}" class="btn-ungu justify-content-center"><i class="bi bi-plus-circle"></i> Tambah Menu Baru</a>
                    <a href="{{ route('admin.menu.index') }}" class="btn-ungu-soft justify-content-center"><i class="bi bi-table"></i> Kelola Data Menu</a>
                    <a href="{{ route('admin.menu.exportPdf') }}" class="btn-abu justify-content-center"><i class="bi bi-file-earmark-pdf"></i> Export Laporan PDF</a>
                    <a href="{{ route('home') }}" target="_blank" class="btn-abu justify-content-center"><i class="bi bi-globe2"></i> Buka Halaman Publik</a>

                    <div class="mt-2 p-3 rounded-4" style="background:var(--ungu-pucat);border:1px solid #E5DAF7;">
                        <div class="fw-bold mb-1" style="color:var(--ungu-tua);font-size:.86rem;"><i class="bi bi-info-circle me-1"></i> Info Login</div>
                        <div style="font-size:.78rem;color:var(--abu);line-height:1.7;">Anda masuk sebagai <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->username }}). Gunakan menu Data Menu untuk CRUD lengkap.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
