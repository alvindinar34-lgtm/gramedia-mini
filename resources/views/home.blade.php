@extends('layouts.app')

@push('styles')
    <style>
        .slick-prev:before,
        .slick-next::before {
            color: #333;
        }
    </style>
@endpush

@section('content')
    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div id="carousel-sample" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carousel-sample" data-bs-slide-to="0"aria-label="Slide 1"
                    aria-current="true" class="active"></button>
                <button type="button"data-bs-target="#carousel-sample" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carousel-sample" data-bs-slide-to="2"aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="d-block w-100" alt="" src="{{ asset('images/1.jpg') }}" />
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" alt="" src="{{ asset('images/2.jpg') }}" />
                </div>
                <div class="carousel-item">
                    <img class="d-block w-100" alt="" src="{{ asset('images/3.jpg') }}" />
                </div>
            </div><button class="carousel-control-prev" type="button" data-bs-target="#carousel-sample"
                data-bs-slide="prev"><span class="carousel-control-prev-icon" aria-hidden="true">
                </span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carousel-sample" data-bs-slide="next">
                <span class="carousel-control-next-icon"aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <div class="mt-4">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-yellow text-yellow-fg p-2"><i class="fa-solid fa-crown fs-3"></i></span>
                <h2 class="mt-3 text-dark">Paket Langganan</h2>
            </div>

            @foreach ($subscriptionPackages as $package)
                <div class="col-md-4 mt-3">
                    <a href="{{ route('subscription-packages.detail', $package->id) }}" class="text-decoration-none text-dark">
                        <div class="card h-100 subscription-card">
                            <div class="card-body">
                                <h4>{{ $package->name }}</h4>
                                <h5 class="text-primary">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </h5>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
                {{-- card 2 --}}
            <div class="col-md-4">
            </div>
        </div>
        {{-- card 3 --}}
        <div class="col-md-4">
        </div>
        {{-- buku terbaru --}}
        <div class="mt-4">
            <div class="d-flex align-items-center mb-4">
                <h2 class="m-0 text-dark">Buku Baru Dirilis</h2>
            </div>
            <div id="wrapper-slider">
                @forelse ($latestBooks as $book)
                    <div class="card h-100 border rounded-4 shadow-sm overflow-hidden">

                        <div class="card-body p-3 d-flex flex-column">

                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex gap-2">
                                    <span class="badge bg-light text-secondary">
                                        <i class="fa-solid fa-mobile"></i> PDF
                                    </span>

                                    <span class="badge bg-light text-secondary">
                                        3+
                                    </span>
                                </div>
                            </div>

                            <br><a href="{{ route('books.show', $book->id) }}" style="font-size: 1.1rem">
                                <h6 class="fw-bold mb-2">
                                    {{ $book->title }}
                                </h6>
                            </a>

                            <div class="mt-auto">
                                <p class="text-secondary small mb-1">
                                    {{ $book->writer }}
                                </p>

                                <p class="text-secondary small mb-1">
                                    {{ $book->name }}
                                </p>

                                <h5 class="fw-bold text-dark mb-0">
                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                </h5>
                            </div>

                        </div>
                    </div>

                @empty
                    <div class="col-12 text-center">
                        <p class="text-secondary">Tidak ada buku terbaru</p>
                    </div>
                @endforelse
            </div>
        </div>
        {{-- buku gratis --}}
        <div class="mt-4">
            <div class="d-flex align-items-center mb-4">
                <h2 class="text-dark fw-bold">Buku Gratis</h2>
            </div>

            <div class="row g-3">
                @forelse ($freeBooks as $book)
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm border rounded-3 overflow-hidden">
                            <div class="row g-0 h-100">

                                {{-- Cover Buku --}}
                                <div class="col-4">
                                    <img src="{{ asset($book->cover) }}" alt="{{ $book->title }}"
                                        class="img-fluid w-100 h-100" style="object-fit: cover; min-height: 200px;">
                                </div>

                                {{-- Informasi Buku --}}
                                <div class="col-8">
                                    <div class="card-body h-100 d-flex flex-column">

                                        <div class="mb-3">
                                            <span class="badge bg-light text-secondary">
                                                <i class="fa-solid fa-mobile"></i>
                                                PDF
                                            </span>
                                        </div>

                                        <div>
                                            <p class="text-secondary small mb-1">
                                                {{ $book->writer }}
                                            </p>

                                            <h5 class="card-title fw-bold text-dark">
                                                {{ $book->title }}
                                            </h5>
                                        </div>

                                        <div class="mt-auto pt-3">
                                            <h5 class="fw-bold text-success mb-0">
                                                GRATIS
                                            </h5>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center p-4">
                            <i class="fa-solid fa-book-open fs-1 text-secondary"></i>
                            <p class="text-secondary mt-2 mb-0">
                                Belum ada buku gratis tersedia.
                            </p>
                        </div>
                    </div>
                @endforelse

            </div>
        </div>
    @endsection


    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#wrapper-slider').slick({
                    dots: true,
                    infinite: false,
                    speed: 300,
                    slidesToShow: 4,
                    slidesToScroll: 4,
                    responsive: [{
                            breakpoint: 1024,
                            settings: {
                                slidesToShow: 3,
                                slidesToScroll: 3,
                                infinite: true,
                                dots: true
                            }
                        },
                        {
                            breakpoint: 600,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 2
                            }
                        },
                        {
                            breakpoint: 480,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1
                            }
                        }
                    ]
                });
            });
        </script>
    @endpush
