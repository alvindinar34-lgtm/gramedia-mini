<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubscriptionPackageUser;
use Illuminate\Support\Facades\Auth;
use App\Models\Checkout;
use Illuminate\Support\Facades\Schema;

class HistoryController extends Controller
{
     public function index(Request $request)
    {
        $user = Auth::user();

        $checkouts = Checkout::query(); //query untuk mengambil data checkout

        if (Schema::hasColumn('checkouts', 'user_id')) {
            $checkouts->where('user_id', $user->id);
        } else {
            $checkouts->whereIn(
                'subscription_package_id',
                SubscriptionPackageUser::where('user_id', $user->id)->select('subscription_package_id')
            );  
        }

        $totalCheckout = $checkouts->count();

        $totalSubscription = SubscriptionPackageUser::where('user_id', $user->id)->count();

        $transactions = SubscriptionPackageUser::with('subscriptionPackage')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('users.history', compact(
            'user',
            'totalCheckout',
            'totalSubscription',
            'transactions'
        ));
    }
}