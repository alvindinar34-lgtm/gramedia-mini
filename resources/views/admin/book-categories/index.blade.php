@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <<div class="d-flex justify-content-between">
            <h1 class="mb-4">Daftar Kategori Buku</h1>
            <div>
                <a href="{{ route('admin.book-categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
                <a href="{{ route('admin.book-categories.export') }}" class="btn btn-success">Export Excel</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <table id="book-categories-table" class="table table-bordered">
                    <thead> 
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')

<script>
    $(document).ready(function () {
        $('#book-categories-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.book-categories.index') }}",
            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });
</script>

@endpush