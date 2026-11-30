<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['book_id', 'subscription_package_id', 'user_id'])]

class Cart extends Model
{
    public function book() {
        return $this->belongsTo(Book::class);
    }

    public function subscriptionPackage() {
        return $this->belongsTo(SubscriptionPackage::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
