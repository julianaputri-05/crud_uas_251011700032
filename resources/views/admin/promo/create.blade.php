@extends('layouts.admin')

@section('title', 'Tambah Promo')
@section('breadcrumb', 'Admin / Data Promo / Tambah')
@section('page_title', 'Tambah Promo')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Form Tambah Promo</h2>
                <p class="panel-sub">Lengkapi data promo baru sebelum disimpan.</p>
            </div>
            <a href="{{ route('admin.promo.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="panel-body">
            <form action="{{ route('admin.promo.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @include('admin.promo._form')
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function(){
        const input = document.getElementById('gambar');
        const preview = document.getElementById('gambarPreview');
        if(input && preview){
            input.addEventListener('change', function(e){
                const file = e.target.files && e.target.files[0];
                if(!file) return;
                const reader = new FileReader();
                reader.onload = function(ev){ preview.src = ev.target.result; };
                reader.readAsDataURL(file);
            });
        }
    })();
</script>
@endpush
