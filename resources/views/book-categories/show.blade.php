@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <h2 class="mb-4">{{ $category->name }}</h2>

        <form action="{{ route('categories.show', $category) }}" method="GET" class="mb-4">
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="visually-hidden" for="category-search">Cari buku</label>
                    <input id="category-search" type="search" name="q" class="form-control"
                        placeholder="Cari judul atau penulis buku..." value="{{ request('q') }}">
                </div>
                <div class="col-md-3">
                    <label class="visually-hidden" for="category-sort">Urutkan buku</label>
                    <select id="category-sort" name="sort" class="form-select">
                        <option value="">Terbaru</option>
                        <option value="termurah" @selected(request('sort') === 'termurah')>Harga termurah</option>
                        <option value="termahal" @selected(request('sort') === 'termahal')>Harga termahal</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                </div>
            </div>
        </form>

        <div class="row g-3">
            @forelse ($books as $book)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <article class="card h-100">
                        <img src="{{ asset($book->cover) }}" alt="Sampul {{ $book->title }}"
                            class="card-img-top" style="height: 250px; object-fit: contain;">
                        <div class="card-body">
                            <h3 class="h5">{{ $book->title }}</h3>
                            <p class="text-secondary">{{ $book->writer }}</p>
                            <p class="fw-bold mb-0">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-secondary">Buku pada kategori ini belum tersedia.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $books->links() }}
        </div>
    </div>
@endsection
