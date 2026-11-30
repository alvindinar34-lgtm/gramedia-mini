@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <h2 class="fw-semibold fs-3 mb-4">Keranjang Belanja</h2>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-4">

            <!-- ============ BAGIAN KIRI ============ -->
            <div class="col-lg-8">

                <!-- Header jumlah buku terpilih -->
                <div class="card border rounded-3 p-4 mb-3 shadow-sm">
                    <div class="form-check d-flex align-items-center">
                        <label class="form-check-label fw-medium">
                            {{ $carts->count() }} Buku Terpilih
                        </label>
                    </div>
                </div>

                <!-- Item Keranjang -->
                @foreach ($carts as $cart)
                    <div class="card border rounded-3 p-3 mb-3 shadow-sm position-relative">
                        <div class="d-flex align-items-center">
                            <div class="form-check me-3">
                                <input class="form-check-input item-checkbox" type="checkbox" name="selected_carts[]"
                                    value="{{ $cart->id }}" data-price="{{ $cart->display_price }}" checked>
                            </div>

                            <div class="flex-shrink-0 me-3">
                                <img src="{{ $cart->book->cover ?? '' }}" alt="{{ $cart->book->title ?? '' }}"
                                    class="rounded" style="width: 95px; height: 135px; object-fit: cover;">
                            </div>

                            <div class="flex-grow-1">
                                <div class="text-muted small">{{ $cart->book->writer ?? '' }}</div>
                                <h5 class="fw-semibold mb-0 text-dark">{{ $cart->book->title ?? '' }}</h5>
                            </div>

                            <div class="text-end align-self-start">
                                <h5 class="fw-semibold mb-1">Rp {{ number_format($cart->display_price, 0, ',', '.') }}</h5>
                                @if ($cart->subscription_package_id == null)
                                    <span class="badge bg-secondary">Satuan</span>
                                @else
                                    <span class="badge bg-success">{{ $cart->subscriptionPackage->name_package }}</span>
                                @endif

                                <form action="{{ route('carts.destroy', $cart->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link p-0"
                                        style="position: absolute; bottom: 15px; right: 15px;">
                                        <i class="fa-solid fa-trash text-danger fs-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <!-- ============ BAGIAN KANAN ============ -->
            <div class="col-lg-4">
                <div class="card border rounded-4 p-4 shadow-sm position-sticky" style="top: 20px">
                    <h6 class="fw-semibold mb-4">Ringkasan Keranjang</h6>

                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Total Belanja (<span id="total-selected-count">{{ $carts->count() }}</span> Buku)</span>
                    </div>

                    <div class="mb-2">
                        @foreach ($carts as $cart)
                            <div class="summary-row d-flex justify-content-between small mb-1 {{ $cart->needs_package ? 'text-danger' : 'text-muted' }}"
                                data-cart-id="{{ $cart->id }}">
                                <span class="text-truncate pe-3">{{ $cart->book->title }}</span>
                                <span class="fw-medium text-nowrap text-end">
                                    Rp{{ number_format($cart->display_price, 0, ',', '.') }}
                                    @if ($cart->needs_package)
                                        ({{ $cart->subscriptionPackage->name_package }})
                                    @endif
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-3">

                    <div class="d-flex justify-content-between align-items-center mb-3 text-muted">
                        <span>Total Belanja</span>
                        <h4 class="text-dark mb-0" id="total-price-text">Rp {{ number_format($totalPrice, 0, ',', '.') }}
                        </h4>
                    </div>zh

                    <form method="POST" action="{{ route('checkouts.store') }}">
                        @csrf

                        <div id="checkout-inputs"></div>
                        <button type="submit" id="btn-checkout"
                            class="btn btn-primary w-100 py-3 rounded-pill fw-semibold">
                            Checkout
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            const totalPriceText = document.getElementById('total-price-text');
            const totalCountText = document.getElementById('total-selected-count');
            const cartCount = document.getElementById('cart-count');
            const btnCheckout = document.getElementById('btn-checkout');
            const checkoutInputs = document.getElementById('checkout-inputs');

            const rupiah = n => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

            function updateSummary() {
                const checked = [...checkboxes].filter(cb => cb.checked);
                const total = checked.reduce((sum, cb) => sum + Number(cb.dataset.price), 0);

                if (totalPriceText) totalPriceText.textContent = rupiah(total);
                if (totalCountText) totalCountText.textContent = checked.length;
                if (cartCount) cartCount.textContent = `(${checked.length})`;

                checkboxes.forEach(cb => {
                    const row = document.querySelector(`.summary-row[data-cart-id="${cb.value}"]`);
                    if (row) {
                        row.classList.toggle('d-none', !cb.checked);
                    }
                });

                if (btnCheckout) {
                    btnCheckout.disabled = (checked.length === 0);
                }

                if (checkoutInputs) {
                    checkoutInputs.innerHTML = '';
                    checked.forEach(cb => {
                        checkoutInputs.innerHTML +=
                            `<input type="hidden" name="selected_carts[]" value="${cb.value}">`;
                    });
                }
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateSummary);
            });

            updateSummary();
        });
    </script>
@endpush