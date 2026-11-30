<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['subscription_package_id', 'book_id'])]

class SubscriptionPackageBook extends Model {

protected $table = 'subscription_package_books';

    public function subscriptionPackage() {
        return $this->belongsTo(SubscriptionPackage::class, 'subscription_package_id');
    }

    public function book() {
        return $this->belongsTo(Book::class, 'book_id');
    }

}
