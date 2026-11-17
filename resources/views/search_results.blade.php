@extends('layouts.app')

@section('content')
    <div class="container mt-5">

        <h2>Hasil Pencarian: "{{ $query }}"</h2>

        @if ($books->isEmpty())
            <div class="alert alert-info mt-3">
                Tidak ada buku yang ditemukan untuk kata kunci
                <b>{{ $query }}</b>.
            </div>
        @else
            <div class="row mt-3">

                @foreach ($books as $book)
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm border-0 rounded-3">

                            <div class="card-body d-flex flex-column">

                                <img
                                    src="{{ asset($book->cover) }}"
                                    alt="{{ $book->title }}"
                                    class="img-fluid rounded-3"
                                    style="height: 220px; width: 100%; object-fit: contain;"
                                >

                                <div class="d-flex gap-2 mt-3">
                                    <span class="badge bg-light text-secondary">
                                        <i class="fa-solid fa-mobile"></i> PDF
                                    </span>

                                    <span class="badge bg-light text-secondary">
                                        3+
                                    </span>
                                </div>

                                <div class="mt-auto pt-3">
                                    <h6 class="mb-2">
                                        <span class="text-secondary">
                                            {{ $book->writer }}
                                        </span>
                                        <br>
                                        <span class="fw-bold text-dark">
                                            {{ $book->title }}
                                        </span>
                                    </h6>

                                    <h5 class="fw-bold text-dark mb-0">
                                        Rp {{ number_format($book->price, 0, ',', '.') }}
                                    </h5>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        @endif

    </div>
@endsection