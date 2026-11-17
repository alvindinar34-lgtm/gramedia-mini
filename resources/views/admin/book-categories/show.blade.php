```blade
@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">{{ $category->name }}</h2>

        <form action="{{ route('categories.show', $category->id) }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control" placeholder="Cari judul atau penulis buku..."
                        value="{{ request('q') }}">
                </div>

                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        <option value="">Terbaru</option>
                        <option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Termurah
                        </option>
                        <option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Termahal
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>

        <div class="row">
            @forelse ($books as $book)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="{{ asset($book->cover) }}" class="card-img-top" style="height: 250px; object-fit: cover;">

                        <div class="card-body">
                            <h5>{{ $book->title }}</h5>
                            <p>{{ $book->writer }}</p>
                            <p>Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p>Buku pada kategori ini belum tersedia.</p>
            @endforelse
        </div>

        {{ $books->links() }}
    </div>
@endsection
