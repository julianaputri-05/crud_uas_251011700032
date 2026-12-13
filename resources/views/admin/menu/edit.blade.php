@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('breadcrumb', 'Admin / Data Menu / Edit')
@section('page_title', 'Edit Menu')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Form Edit Menu</h2>
                <p class="panel-sub">Perbarui informasi menu <strong>{{ $menu->nama_menu }}</strong>.</p>
            </div>
            <a href="{{ route('admin.menu.index') }}" class="btn-abu"><i class="bi bi-arrow-left"></i> Kembali</a>
        </div>
        <div class="panel-body">
            <form action="{{ route('admin.menu.update', $menu) }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PUT')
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
