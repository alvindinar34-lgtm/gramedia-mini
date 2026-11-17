@extends('layouts.app')

@section('content')

<div class="container py-5">

    <h2 class="fw-bold mb-4">
        Edit Paket Langganan
    </h2>

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>
                        {{ $error }}
                    </li>

                @endforeach

            </ul>

        </div>

    @endif


    <div class="card shadow-sm">

        <div class="card-body">

            <form
                action="{{ route('admin.subscription-packages.update', $subscriptionPackage->id) }}"
                method="POST">

                @csrf
                @method('PUT')


                {{-- Nama Paket --}}
                <div class="mb-3">

                    <label class="form-label">
                        Nama Paket Langganan
                    </label>

                    <input
                        type="text"
                        name="name_package"
                        class="form-control @error('name_package') is-invalid @enderror"
                        value="{{ old('name_package', $subscriptionPackage->name_package) }}"
                        required>

                    @error('name_package')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                {{-- Harga --}}
                <div class="mb-3">

                    <label class="form-label">
                        Harga
                    </label>

                    <input
                        type="number"
                        name="price"
                        class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price', $subscriptionPackage->price) }}"
                        min="0"
                        required>
                    @error('price')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>


                {{-- Warna --}}
                <div class="mb-3">

                    <label class="form-label">
                        Warna
                    </label>

                    <input
                        type="color"
                        name="color"
                        class="form-control form-control-color @error('color') is-invalid @enderror"
                        value="{{ old('color', $subscriptionPackage->color) }}"
                        required>

                    <small class="text-muted">
                        Klik kotak warna untuk mengganti warna.
                    </small>

                    @error('color')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- Deskripsi --}}
                <div class="mb-3">

                    <label class="form-label">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        class="form-control @error('description') is-invalid @enderror"
                        rows="4">{{ old('description', $subscriptionPackage->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <button
                    href="{{ route('admin.subscription-packages.index', $subscriptionPackage->id) }}"
                    type="submit"
                    class="btn btn-primary">
                
                    Simpan Perubahan

                </button>


                <a
                    href="{{ route('admin.subscription-packages.index') }}"
                    class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection