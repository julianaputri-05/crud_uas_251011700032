@extends('layouts.admin')

@section('title', 'Detail Menu')
@section('breadcrumb', 'Admin / Data Menu / Detail')
@section('page_title', 'Detail Menu')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">{{ $menu->nama_menu }}</h2>
                <p class="panel-sub">Informasi lengkap data menu.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('admin.menu.edit', $menu) }}" class="btn-ungu"><i class="bi bi-pencil-square"></i> Edit</a>
                <a href="{{ route('admin.menu.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
            </div>
        </div>
        <div class="panel-body">
            <div class="row g-4">
                <div class="col-lg-5">
                    <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}" class="detail-img">
                </div>
                <div class="col-lg-7">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="detail-label">ID Menu</div>
                            <div class="detail-value fw-semibold">#{{ $menu->id_menu }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Kategori</div>
                            <div class="detail-value"><span class="badge-kat">{{ $menu->kategori }}</span></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Nama Menu</div>
                            <div class="detail-value fw-bold" style="font-family:'Fraunces',Georgia,serif;font-size:1.3rem;color:var(--ungu-tua);">{{ $menu->nama_menu }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Harga</div>
                            <div class="detail-value price-text" style="font-size:1.2rem;">{{ $menu->harga_format }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Level Pedas</div>
                            <div class="detail-value">
                                @php $labels = ['Tidak pedas','Pedas ringan','Pedas sedang','Pedas nampol']; @endphp
                                <span>{{ $labels[$menu->level_pedas] ?? 'Tidak pedas' }}</span>
                                <span class="ms-1">@for($i=1;$i<=3;$i++)<span style="{{ $i <= $menu->level_pedas ? 'color:var(--ungu);' : 'color:#D5D2DB;' }}">🌶</span>@endfor</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                @if($menu->is_rekomendasi)
                                    <span class="badge-reco"><i class="bi bi-star-fill me-1"></i>Rekomendasi Chef</span>
                                @else
                                    <span style="color:var(--abu);">Menu standar</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="detail-label">Deskripsi</div>
                            <div class="detail-value" style="background:#F8F6FC;border:1px solid #EFEAF8;border-radius:14px;padding:1rem 1.1rem;">{{ $menu->deskripsi }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Dibuat Pada</div>
                            <div class="detail-value" style="font-size:.86rem;color:var(--abu);">{{ $menu->created_at?->format('d M Y, H:i') }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="detail-label">Terakhir Diperbarui</div>
                            <div class="detail-value" style="font-size:.86rem;color:var(--abu);">{{ $menu->updated_at?->format('d M Y, H:i') }}</div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 d-flex gap-2 flex-wrap" style="border-top:1px solid var(--abu-muda);">
                        <a href="{{ route('admin.menu.edit', $menu) }}" class="btn-ungu"><i class="bi bi-pencil-square"></i> Edit Menu</a>
                        <form action="{{ route('admin.menu.destroy', $menu) }}" method="POST" class="d-inline form-delete" data-name="{{ $menu->nama_menu }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-abu" style="color:#D95C6A;border-color:#F0D6D9;background:#FFF8F8;"><i class="bi bi-trash3"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
