@extends('layouts.admin')

@section('title', 'Data Menu Restoran')
@section('breadcrumb', 'Admin / Data Menu')
@section('page_title', 'Data Menu Restoran')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Menu</div>
                    <div class="stat-value">{{ $totalMenu }}</div>
                    <div class="stat-note">Semua data menu</div>
                </div>
                <div class="stat-icon purple"><i class="bi bi-journal-text"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Kategori</div>
                    <div class="stat-value">{{ $totalKategori }}</div>
                    <div class="stat-note">Kategori tersedia</div>
                </div>
                <div class="stat-icon lav"><i class="bi bi-tags"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Rekomendasi</div>
                    <div class="stat-value">{{ $menuRekomendasi }}</div>
                    <div class="stat-note">Menu andalan</div>
                </div>
                <div class="stat-icon soft"><i class="bi bi-star"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Harga Tertinggi</div>
                    <div class="stat-value" style="font-size:1.45rem;">Rp {{ number_format($hargaTertinggi, 0, ',', '.') }}</div>
                    <div class="stat-note">Harga maksimal</div>
                </div>
                <div class="stat-icon gray"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Daftar Menu</h2>
                <p class="panel-sub">Kelola seluruh data menu Saung Lembayung. Gunakan tombol aksi untuk melihat, mengubah, atau menghapus data.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.menu.exportPdf') }}" class="btn-abu" target="_blank" rel="noopener"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
                <a href="{{ route('admin.menu.create') }}" class="btn-ungu"><i class="bi bi-plus-lg"></i> Add Data</a>
            </div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table id="menuTable" class="table table-admin table-hover align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menu as $menu)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><span style="color:var(--abu);font-weight:600;">#{{ $menu->id_menu }}</span></td>
                                <td>
                                    <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="thumb-menu" loading="lazy">
                                </td>
                                <td>
                                    <div class="fw-bold" style="color:var(--ungu-tua);">{{ $menu->nama_menu }}</div>
                                </td>
                                <td><span class="badge-kat">{{ $menu->kategori }}</span></td>
                                <td class="price-text">{{ $menu->harga_format }}</td>
                                <td style="max-width:260px;">
                                    <div style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;color:var(--abu);font-size:.8rem;line-height:1.7;">
                                        {{ $menu->deskripsi }}
                                    </div>
                                </td>
                                <td>
                                    @if($menu->is_rekomendasi)
                                        <span class="badge-reco"><i class="bi bi-star-fill me-1"></i>Rekomendasi</span>
                                    @else
                                        <span style="font-size:.76rem;color:#999;">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1 flex-nowrap">
                                        <a href="{{ route('admin.menu.show', $menu) }}" class="btn-act btn-act-view" title="Detail"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.menu.edit', $menu) }}" class="btn-act btn-act-edit" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                        <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="d-inline form-delete" data-name="{{ $menu->nama_menu }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-act btn-act-del" title="Hapus"><i class="bi bi-trash3"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#menuTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            columnDefs: [
                { orderable: false, targets: [2, 8] },
                { searchable: false, targets: [0, 2, 8] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(difilter dari _MAX_ total data)",
                zeroRecords: "Data menu tidak ditemukan.",
                paginate: { first: "Awal", last: "Akhir", next: "&rsaquo;", previous: "&lsaquo;" }
            },
            dom: "<'row g-2 align-items-center mb-3'<'col-md-6'l><'col-md-6'f>>" +
                 "<'row'<'col-12'tr>>" +
                 "<'row g-2 align-items-center mt-2'<'col-md-5'i><'col-md-7'p>>",
        });
    });
</script>
@endpush
