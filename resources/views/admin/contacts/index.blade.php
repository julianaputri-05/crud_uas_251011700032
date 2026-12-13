@extends('layouts.admin')
@section('title', 'Data Kontak')
@section('breadcrumb', 'Admin / Kontak')
@section('page_title', 'Data Kontak')

@section('content')
<div class="panel">
    <div class="panel-header">
        <div>
            <h2 class="panel-title">Daftar Kontak</h2>
            <p class="panel-sub">Kelola informasi kontak yang tampil di halaman depan website.</p>
        </div>
        <a href="{{ route('admin.contacts.create') }}" class="btn-ungu"><i class="bi bi-plus-lg"></i> Tambah Kontak</a>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table id="contactsTable" class="table table-admin table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>WhatsApp</th>
                        <th>Instagram</th>
                        <th>Alamat</th>
                        <th>Jam Buka</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ $contact->whatsapp_link }}" target="_blank" style="color:var(--ungu);font-weight:700;">{{ $contact->whatsapp }}</a>
                            </td>
                            <td style="max-width:220px;"><a href="{{ $contact->instagram }}" target="_blank" style="color:var(--ungu);word-break:break-word;">{{ \Illuminate\Support\Str::limit($contact->instagram, 45) }}</a></td>
                            <td style="max-width:220px;">{{ \Illuminate\Support\Str::limit($contact->alamat, 55) }}</td>
                            <td style="font-size:.8rem;color:var(--abu);">
                                <div>{{ $contact->jam_buka_weekday ?? '-' }}</div>
                                <div>{{ $contact->jam_buka_weekend ?? '-' }}</div>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-nowrap">
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="btn-act btn-act-view" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.contacts.edit', $contact) }}" class="btn-act btn-act-edit" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="d-inline form-delete" data-name="kontak ini" data-title="Hapus kontak?">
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
        $('#contactsTable').DataTable({
            pageLength: 10,
            columnDefs: [{ orderable: false, targets: [5] }, { searchable: false, targets: [0,5] }],
            language: { search: "Cari:", lengthMenu: "Tampilkan _MENU_ data", info: "Menampilkan _START_ - _END_ dari _TOTAL_ data", infoEmpty: "Tidak ada data", zeroRecords: "Kontak tidak ditemukan.", paginate: { previous: "&lsaquo;", next: "&rsaquo;" } }
        });
    });
</script>
@endpush