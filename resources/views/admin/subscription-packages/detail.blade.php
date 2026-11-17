@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <a href="{{ route('home') }}" class="text-decoration-none mb-4 d-inline-block">
            Kembali
        </a>

        <div class="card shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h5>Paket Langganan : {{ $subscriptionPackage->name }}</h5>
                    <p class="mb-0">
                        Rp {{ number_format($subscriptionPackage->price, 0, ',', '.') }}
                    </p>
                </div>

                <a href="{{ route('subscription-package.checkout.page', $subscriptionPackage->id) }}" class="btn btn-primary
                    btn-subscribe text-white ms-md-2">
                    Langganan Sekarang
                </a>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Daftar Buku</h3>

            <form action="" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Cari judul buku..."
                    value="{{ request('search') }}">

                <button class="btn btn-primary">Cari</button>
            </form>
        </div>

        <div class="row">
            @forelse ($subscriptionPackage->books as $book)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex gap-3">
                            <img src="{{ asset($book->cover) }}" style="width: 125px; height: 175px; object-fit: contain;">

                            <div>
                                <h6>{{ $book->title }}</h6>
                                <p class="text-secondary">{{ $book->writer }}</p>
                                <p>{{ $book->publisher }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p>Belum ada buku dalam paket ini.</p>
            @endforelse
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        $('#searchBook').on('keyup', function() {
            let keyword = $(this).val().toLowerCase();

            $('.book-item').each(function() {
                let title = $(this).find('.book-title').text().toLowerCase();

                $(this).toggle(title.includes(keyword));
            });
        });
    </script>
@endpush
