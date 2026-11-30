<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CheckoutBook;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Services\Midtrans\CreateSnapTokenService;

class CheckoutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'selected_carts' => ['required', 'array', 'min:1'],
            'selected_carts.*' => ['exists:carts,id'],
        ]);

        $cartItems = Cart::whereIn('id', $request->selected_carts)
            ->where('user_id', Auth::user()->id)
            ->with(['book', 'subscriptionPackage'])
            ->get();

        $prices = $cartItems->mapWithKeys(fn($row) => [
            $row->id => $row->subscription_package_id == null
                ? $row->book->price
                : $row->subscriptionPackage->price,
        ]);

        $totalPrice = $prices->sum();

        //dd($totalPrice);
        DB::beginTransaction();
        try {
            $checkout = Checkout::create([
                'order_code' => 'ORD-' . time(),
                'user_id' => Auth::user()->id,
                'total_book' => $cartItems->count(),
                'total_book_price' => $totalPrice,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                CheckoutBook::create([
                    'checkout_id' => $checkout->id,
                    'book_id' => $item->book_id,
                    'subscription_package_id' => $item->subscription_package_id,
                    'price' => $prices[$item->id],
                ]);
            }

            Cart::whereIn('id', $request->selected_carts)->delete();
            DB::commit();
            return redirect()->route('checkouts.show', $checkout->id);
        } catch (\Throwable $th) {
            DB::rollback();
            dd($th);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $checkout = Checkout::findOrFail($id);
        $snapToken = $checkout->snap_token;
        if (is_null($snapToken)) {
            // If snap token is still NULL, generate snap token and save it to database

            $midtrans = new CreateSnapTokenService($checkout);
            $snapToken = $midtrans->getSnapToken();

            $checkout->snap_token = $snapToken;
            $checkout->save();
        }

        return view('users.checkouts.show', compact('checkout', 'snapToken'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Checkout $checkout)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Checkout $checkout)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Checkout $checkout)
    {
        //
    }
}
