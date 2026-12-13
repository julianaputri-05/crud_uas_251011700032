@extends('layouts.admin')

@section('title', 'Edit Promo')
@section('breadcrumb', 'Admin / Data Promo / Edit')
@section('page_title', 'Edit Promo')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Form Edit Promo</h2>
                <p class="panel-sub">Perbarui informasi promo <strong>{{ $promo->judul }}</strong>.</p>
            </div>
            <a href="{{ route('admin.promo.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="panel-body">
            <form action="{{ route('admin.promo.update', $promo) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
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
