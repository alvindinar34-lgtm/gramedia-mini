@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="d-flex justify-content-between">
            <h1 class="mb-4">Daftar Paket Berlangganan</h1>
            <div>
                <a href="{{ route('admin.subscription-packages.create') }}" class="btn btn-primary">Tambah Paket</a>
                <a href="{{ route('admin.subscription-packages.export') }}" class="btn btn-success">Export Excel</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <table id="subscription-packages-table" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Paket</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Warna</th>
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
        $('#subscription-packages-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('admin.subscription-packages.index') }}",
            columns: [
                { 
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false 
                },
                { 
                    data: 'name_package',
                    name: 'name_package'
                },
                { data: 'description',
                  name: 'description' 
                },
                { data: 'price',
                  name: 'price' 
                },
                {
                    data: 'color',
                    name: 'color',
                    render: function (data, type) {
                        if (type !== 'display') {
                            return data;
                        }

                        const colorSwatch = document.createElement('div');
                        colorSwatch.style.backgroundColor = data;
                        colorSwatch.style.width = '40px';
                        colorSwatch.style.height = '25px';
                        colorSwatch.style.border = '1px solid #ccc';
                        colorSwatch.style.borderRadius = '4px';

                        return colorSwatch.outerHTML;
                    }
                },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });
    });
</script>
@endpush