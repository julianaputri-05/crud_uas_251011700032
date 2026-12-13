@extends('layouts.admin')

@section('title', 'Data User')
@section('breadcrumb', 'Admin / Data User')
@section('page_title', 'Data User')

@section('content')
    <div class="panel">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Daftar User</h2>
                <p class="panel-sub">Kelola akun admin yang dapat masuk ke sistem.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn-ungu"><i class="bi bi-plus-lg"></i> Tambah User</a>
        </div>
        <div class="panel-body">
            <div class="table-responsive">
                <table id="usersTable" class="table table-admin table-hover align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold" style="color:var(--ungu-tua);">{{ $user->name }}</div>
                                    @if(auth()->id() === $user->id)
                                        <span class="badge-reco" style="font-size:.62rem;">Akun Anda</span>
                                    @endif
                                </td>
                                <td>{{ $user->username }}</td>
                                <td>{{ $user->email ?? '-' }}</td>
                                <td style="font-size:.8rem;color:var(--abu);">{{ $user->created_at?->format('d M Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1 flex-nowrap">
                                        <a href="{{ route('admin.users.show', $user) }}" class="btn-act btn-act-view" title="Detail"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-act btn-act-edit" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                        @if(auth()->id() !== $user->id)
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline form-delete" data-name="{{ $user->name }}" data-title="Hapus user?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-act btn-act-del" title="Hapus"><i class="bi bi-trash3"></i></button>
                                            </form>
                                        @endif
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
        $('#usersTable').DataTable({
            pageLength: 10,
            columnDefs: [{ orderable: false, targets: [5] }, { searchable: false, targets: [0,5] }],
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", infoEmpty: "Tidak ada data", zeroRecords: "User tidak ditemukan.", paginate: { previous: "&lsaquo;", next: "&rsaquo;" } }
        });
    });
</script>
@endpush