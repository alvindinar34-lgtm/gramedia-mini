@extends('layouts.app')

@push('styles')
    <style>
        /* Batasi teks menjadi maksimal 3 baris dan beri efek '...' */
        .description-clamped {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            /* Ubah angka ini untuk mengatur jumlah baris */
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .style-width-label {
            min-width: 110px;
            display: inline-block;
        }
    </style>
@endpush

@section('content')
    <form action="{{ route('carts.store') }}" method="post">
        @csrf
        <div class="page-body">
            <div class="container-xl pb-5 bg-white p-3">
                <div class="row g-4">

                    <!-- Kolom Gambar Produk (Kiri) -->
                    <div class="col-lg-5 col-md-6">
                        <div class="card border-0 shadow-sm">
                            <!-- Preview Gambar Utama -->
                            <div class="text-center rounded bg-light p-4 mb-3"
                                style="min-height: 380px; display: flex; align-items: center; justify-content: center;">
                                <img src="{{ asset($book->cover) }}" alt="Cover Buku {{ $book->title }}"
                                    class="img-fluid rounded shadow-sm" style="max-height: 350px; object-fit: contain;">
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Informasi Produk (Kanan) -->

                    <div class="col-lg-7 col-md-6">
                        <h1 class="h2 font-weight-bold text-dark mb-3">
                            {{ $book->title }}
                        </h1>

                        <!-- Opsi Pembelian -->
                        <div class="mb-4">
                            <label class="form-label font-weight-bold text-muted small uppercase mb-2">Opsi
                                Pembelian</label>
                            <div class="row g-2">
                                @foreach ($book->subscriptionPackageBooks as $subscriptionPackageBook)
                                    <div class="col-auto">
                                        <label class="form-selectgroup-item">

                                            {{-- input radio = data yang diisi oleh user  --}}
                                            <input type="radio" name="purchase_option"
                                                value="{{ $subscriptionPackageBook->subscription_package_id }}"
                                                class="form-selectgroup-input" {{ $loop->first ? 'checked' : '' }}>
                                            <div class="form-selectgroup-label d-flex flex-column align-items-start p-3 border rounded-3 bg-light text-start"
                                                style="min-width: 188px;">
                                                <span
                                                    class="text-muted small">{{ $subscriptionPackageBook->subscriptionPackage->name_package }}</span>
                                                <span class="h3 fw-bold text-dark mb-0 mt-2">Rp
                                                    {{ number_format($subscriptionPackageBook->subscriptionPackage->price, 0, ',', '.') }}</span>
                                            </div>
                                        </label>
                                    </div>
                                @endforeach

                                <div class="col-auto">
                                    <label class="form-selectgroup-item">
                                        <input type="radio" name="purchase_option" value="none"
                                            class="form-selectgroup-input">
                                        <div class="form-selectgroup-label d-flex flex-column align-items-start p-3 border rounded-3 bg-light text-start"
                                            style="min-width: 188px;">
                                            <span class="text-muted small">Satuan</span>
                                            <span class="h3 fw-bold text-dark mb-0 mt-2">Rp
                                                {{ number_format($book->price, 0, ',', '.') }}</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Info Box: Akses Aplikasi -->
                        <div class="card bg-light border-0 rounded-3 mb-4 p-3">
                            <div class="card-body p-0">
                                <p class="text-muted small mb-2">
                                    Konten ini dapat dibaca melalui aplikasi Gramedia Digital<br>
                                    <span style="font-size: 0.8rem;">Download aplikasi Gramedia Digital yang tersedia di
                                        seluruh perangkat iOS dan Android</span>
                                </p>
                                <div class="d-flex gap-2 mt-2">
                                    <!-- Tombol Google Play -->
                                    <a href="#" class="d-inline-block">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg"
                                            alt="Google Play" style="height: 35px;">
                                    </a>
                                    <!-- Tombol App Store -->
                                    <a href="#" class="d-inline-block">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3c/Download_on_the_App_Store_Badge.svg"
                                            alt="App Store" style="height: 35px;">
                                    </a>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Deskripsi Buku -->
                        <div class="mb-4">
                            <h3 class="h4 font-weight-bold mb-2">Deskripsi</h3>
                            <!-- Container deskripsi dengan batas baris -->
                            <div class="text-muted leading-relaxed mb-1 description-clamped" id="bookDescription">
                                {!! $book->description !!}
                            </div>

                            <!-- Tombol Toggle Baca Selengkapnya -->
                            <a href="javascript:void(0)"
                                class="text-primary small font-weight-bold d-inline-flex align-items-center gap-1 mt-2"
                                id="btnReadMore" onclick="toggleDescription()">
                                <span id="readMoreText">Baca Selengkapnya</span>
                                <i class="ti ti-chevron-down" id="readMoreIcon"></i>
                            </a>
                        </div>

                        <!-- Informasi Detail Buku -->
                        <div class="mb-4">
                            <h3 class="h4 font-weight-bold mb-3">Informasi Buku</h3>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="d-flex mb-2">
                                        <span class="text-muted style-width-label">Bahasa</span>
                                        <span class="fw-semibold">: {{ $book->language }}</span>
                                    </div>
                                    <div class="d-flex mb-2">
                                        <span class="text-muted style-width-label">Penerbit</span>
                                        <span class="fw-semibold">: {{ $book->publisher }}</span>
                                    </div>
                                    <div class="d-flex mb-2">
                                        <span class="text-muted style-width-label">Penulis</span>
                                        <span class="fw-semibold">: {{ $book->writer }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex mb-2">
                                        <span class="text-muted style-width-label">Tanggal Rilis</span>
                                        <span class="fw-semibold">:
                                            {{ \Carbon\Carbon::parse($book->release_date)->format('d F Y') }}</span>
                                    </div>
                                    <div class="d-flex mb-2">
                                        <span class="text-muted style-width-label">Halaman</span>
                                        <span class="fw-semibold">: {{ $book->page_of_book }} Halaman</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>

        <!-- Sticky Bottom Action Bar (Fixed melayang di bagian bawah) -->
        <div class="fixed-bottom bg-white border-top shadow-lg py-2" style="z-index: 1020;">
            <div class="container-xl">
                <div class="d-flex align-items-center justify-content-between">
                    <!-- Informasi Singkat Produk -->
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ asset($book->cover) }}" alt="Thumbnail" class="rounded border"
                            style="width: 48px; height: 58px; object-fit: cover;">
                        <div>
                            <h4 class="mb-0 text-truncate font-weight-bold" style="max-width: 400px;">
                                {{ $book->title }}
                            </h4>
                            <span class="fw-bold text-dark h4 mb-0">Rp35.000</span>
                        </div>
                    </div>

                    <!-- Tombol Transaksi -->
                    <div class="d-flex gap-2">
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button type="submit" name="action" value="add_to_cart"
                                class="btn btn-outline-primary px-4 py-2 font-weight-medium">
                                Tambah ke keranjang
                            </button>
                            <button type="submit" name="action" value="buy_now"
                                class="btn btn-primary px-4 py-2 font-weight-medium">
                                Beli sekarang
                            </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
        @endsection

        @push('scripts')
            <script>
                function toggleDescription() {
                    const desc = document.getElementById('bookDescription');
                    const text = document.getElementById('readMoreText');
                    const icon = document.getElementById('readMoreIcon');

                    if (desc.classList.contains('description-clamped')) {
                        desc.classList.remove('description-clamped');
                        text.innerText = 'Tutup';
                        icon.classList.replace('ti-chevron-down', 'ti-chevron-up');
                    } else {
                        desc.classList.add('description-clamped');
                        text.innerText = 'Baca Selengkapnya';
                        icon.classList.replace('ti-chevron-up', 'ti-chevron-down');
                    }
                }
            </script>
        @endpush
