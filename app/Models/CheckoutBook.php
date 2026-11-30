<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['checkout_id', 'book_id', 'subscription_package_id', 'price'])]
class CheckoutBook extends Model
{
    public function subscriptionPackage()
    {
        return $this->belongsTo(SubscriptionPackage::class);
    }
    public function checkout(): HasMany
    {
        return $this->hasMany(Checkout::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
