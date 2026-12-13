@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('breadcrumb', 'Admin / Data Menu / Tambah')
@section('page_title', 'Tambah Menu Baru')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Form Tambah Menu</h2>
                <p class="panel-sub">Lengkapi data menu baru dengan benar sebelum disimpan.</p>
            </div>
            <a href="{{ route('admin.menu.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="panel-body">
            <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @include('admin.menu._form')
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
