@extends('layouts.app')

@section('content')
    <div class="card">
        <div class="card-body w-50 mx-auto d-block mt-5">
            <div class="d-flex justify-content-between">
            <p class="text-secondary">{{ Auth::user()->name }}</p>
            <p class="text-secondary">{{ $checkout->order_code }}</p>
            </div>
            <hr>
            @foreach ($checkout->checkoutBooks as $checkoutBook)
                <div class="d-flex justify-content-between">
                    <p>{{ $checkoutBook->book->title }}</p>
                    <p>Rp {{ number_format($checkoutBook->price, 0, ',', '.') }}</p>
                </div>
            @endforeach
            <hr>
            <h3>Total harga : Rp {{ number_format($checkout->total_price, 0, ',', ' .') }}</h3>

            @if ($checkout->status == 'pending')
                <button class="btn btn-primary" id="pay-button">Pay Now</button>
            @else
                Payment successful
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
    </script>
    <script>
        const payButton = document.querySelector('#pay-button');
        payButton.addEventListener('click', function(e) {
            e.preventDefault();

            snap.pay('{{ $snapToken }}', {
                // Optional
                onSuccess: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    console.log(result)
                },
                // Optional
                onPending: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    console.log(result)
                },
                // Optional
                onError: function(result) {
                    /* You may add your own js here, this is just example */
                    // document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
                    console.log(result)
                }
            });
        });
    </script>
@endpush
