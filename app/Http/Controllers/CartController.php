<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\SubscriptionPackageUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();

        $carts = Cart::with(['book', 'subscriptionPackage'])
            ->where('user_id', $userId)
            ->get();

        // Paket langganan aktif milik pengguna
        $activePackageId = SubscriptionPackageUser::where('user_id', $userId)
            ->whereDate('expired_date', '>', today())
            ->pluck('subscription_package_id');

        $packageUserNotBought = $carts
            ->whereNotNull('subscription_package_id')
            ->pluck('subscription_package_id')
            ->unique()
            ->diff($activePackageId)
            ->values();

        $carts->each(function ($cart) use ($packageUserNotBought) {

            $cart->display_price = $cart->subscriptionPackage ? $cart->subscriptionPackage->price
                : $cart->book->price;

            $cart->needs_package = $packageUserNotBought
                ->contains($cart->subscription_package_id);
        });

        $totalPrice = $carts->sum('display_price');

        return view('book.carts.index', compact('carts', 'totalPrice'));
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
            'purchase_option' => 'required',
            'book_id' => 'required',
        ]);

        if ($request->action == 'add_to_cart') {
            Cart::create([
                'user_id' => Auth::user()->id,
                'book_id' => $request->book_id,
                'subscription_package_id' => $request->purchase_option == 'none' ? null :
                $request->purchase_option,
            ]);

            return redirect()->route('carts')->with('success', 'Berhasil menambahkan ke keranjang');
        } else {
            // untuk proses checkout
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Cart::where('id', $id)->delete();

        return redirect()->route('carts')->with('Success', 'Berhasil menghapus data!');
    }
}
