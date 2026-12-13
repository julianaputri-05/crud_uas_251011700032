@extends('layouts.admin')

@section('title', 'Kelola Ulasan')
@section('breadcrumb', 'Admin / Kelola Ulasan')
@section('page_title', 'Kelola Ulasan')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Ulasan</div>
                    <div class="stat-value">{{ $totalUlasan }}</div>
                    <div class="stat-note">Semua ulasan masuk</div>
                </div>
                <div class="stat-icon purple"><i class="bi bi-chat-heart"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Ditampilkan</div>
                    <div class="stat-value">{{ $ulasanTampil }}</div>
                    <div class="stat-note">Tampil di website</div>
                </div>
                <div class="stat-icon soft"><i class="bi bi-eye"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Rata-rata Rating</div>
                    <div class="stat-value">{{ number_format($rataRating, 1) }}</div>
                    <div class="stat-note">Dari 5 bintang</div>
                </div>
                <div class="stat-icon lav"><i class="bi bi-star"></i></div>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Daftar Ulasan Pelanggan</h2>
                <p class="panel-sub">Lihat, tanggapi, tampilkan/sembunyikan, atau hapus ulasan pelanggan.</p>
            </div>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table id="ulasanTable" class="table table-admin table-hover align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Balasan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ulasan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold" style="color:var(--ungu-tua);">{{ $item->nama_pelanggan }}</td>
                                <td style="white-space:nowrap;color:#D9A441;font-size:.9rem;">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                    @endfor
                                </td>
                                <td style="max-width:300px;">
                                    <div style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;color:var(--abu);font-size:.82rem;line-height:1.7;">{{ $item->komentar }}</div>
                                </td>
                                <td>
                                    @if($item->balasan_admin)
                                        <span class="badge-reco" style="background:#F3EEFC;color:#6C3FC5;"><i class="bi bi-reply-fill me-1"></i>Sudah Dibalas</span>
                                    @else
                                        <span class="badge-reco" style="background:#FFF8E8;color:#9A7A2F;"><i class="bi bi-clock me-1"></i>Belum Dibalas</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->is_tampil)
                                        <span class="badge-reco" style="background:#EAF6EF;color:#2E7D57;"><i class="bi bi-check-circle me-1"></i>Tampil</span>
                                    @else
                                        <span class="badge-reco" style="background:#F3F2F6;color:#777;"><i class="bi bi-eye-slash me-1"></i>Tersembunyi</span>
                                    @endif
                                </td>
                                <td style="white-space:nowrap;font-size:.8rem;color:var(--abu);">{{ $item->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-nowrap">
                                        <form action="{{ route('admin.ulasan.toggleTampil', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-act {{ $item->is_tampil ? 'btn-act-del' : 'btn-act-edit' }}" title="{{ $item->is_tampil ? 'Sembunyikan' : 'Tampilkan' }}">
                                                <i class="bi {{ $item->is_tampil ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                            </button>
                                        </form>
                                        <button type="button" class="btn-act btn-act-view btn-reply-ulasan" title="Balas / Tanggapi"
                                            data-id="{{ $item->id }}"
                                            data-nama="{{ e($item->nama_pelanggan) }}"
                                            data-komentar="{{ e($item->komentar) }}"
                                            data-rating="{{ $item->rating }}"
                                            data-balasan="{{ e($item->balasan_admin ?? '') }}"
                                            data-action="{{ route('admin.ulasan.reply', $item) }}">
                                            <i class="bi bi-reply"></i>
                                        </button>
                                        <a href="{{ route('admin.ulasan.show', $item) }}" class="btn-act btn-act-edit" title="Detail"><i class="bi bi-card-text"></i></a>
                                        <form action="{{ route('admin.ulasan.destroy', $item) }}" method="POST" class="d-inline form-delete" data-name="ulasan dari {{ $item->nama_pelanggan }}">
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

    <div class="modal fade" id="replyUlasanModal" tabindex="-1" aria-labelledby="replyUlasanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:22px;border:1px solid #E8DEEF;overflow:hidden;">
                <div class="modal-header" style="background:#FAF8FC;border-bottom:1px solid #ECE6F2;">
                    <div>
                        <h5 class="modal-title" id="replyUlasanModalLabel" style="font-family:'Fraunces',Georgia,serif;color:#3B1D6E;">Balas Ulasan</h5>
                        <div class="small text-muted">Tanggapan resmi dari Saung Lembayung.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="replyUlasanForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="mb-3 p-3" style="background:#F8F6FA;border:1px solid #ECE6F2;border-radius:16px;">
                            <div class="d-flex justify-content-between gap-2 align-items-start mb-1">
                                <div class="fw-bold" id="replyNama" style="color:#3B1D6E;"></div>
                                <div id="replyRating" style="color:#D9A441;white-space:nowrap;"></div>
                            </div>
                            <div class="small" id="replyKomentar" style="color:#5E5666;line-height:1.75;white-space:pre-line;"></div>
                        </div>
                        <label for="balasan_admin" class="form-label">Balasan Admin</label>
                        <textarea name="balasan_admin" id="balasan_admin" rows="5" class="form-control" style="border-radius:14px;" placeholder="Tulis balasan hangat untuk pelanggan..."></textarea>
                        <div class="form-hint">Kosongkan balasan lalu simpan jika ingin menghapus balasan.</div>
                    </div>
                    <div class="modal-footer" style="border-top:1px solid #ECE6F2;">
                        <button type="button" class="btn-abu" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-ungu"><i class="bi bi-send me-1"></i> Simpan Balasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#ulasanTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "Semua"]],
            order: [[6, 'desc']],
            columnDefs: [
                { orderable: false, targets: [7] },
                { searchable: false, targets: [0, 7] }
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(difilter dari _MAX_ total data)",
                zeroRecords: "Data ulasan tidak ditemukan.",
                paginate: { first: "Awal", last: "Akhir", next: "&rsaquo;", previous: "&lsaquo;" }
            },
            dom: "<'row g-2 align-items-center mb-3'<'col-md-6'l><'col-md-6'f>>" +
                 "<'row'<'col-12'tr>>" +
                 "<'row g-2 align-items-center mt-2'<'col-md-5'i><'col-md-7'p>>"
        });

        const modalEl = document.getElementById('replyUlasanModal');
        const form = document.getElementById('replyUlasanForm');
        const nama = document.getElementById('replyNama');
        const komentar = document.getElementById('replyKomentar');
        const rating = document.getElementById('replyRating');
        const balasan = document.getElementById('balasan_admin');

        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.btn-reply-ulasan');
            if (!btn) return;
            form.action = btn.dataset.action;
            nama.textContent = btn.dataset.nama || '';
            komentar.textContent = btn.dataset.komentar || '';
            balasan.value = btn.dataset.balasan || '';
            const r = parseInt(btn.dataset.rating || '0', 10);
            let stars = '';
            for (let i = 1; i <= 5; i++) stars += '<i class="bi ' + (i <= r ? 'bi-star-fill' : 'bi-star') + '"></i>';
            rating.innerHTML = stars;
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });
</script>
@endpush
