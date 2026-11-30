<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\SubscriptionPackageBook;

#[Fillable([
    'cover',
    'title',
    'price',
    'description',
    'language',
    'publisher',
    'writer',
    'release_date',
    'page_of_book',
    'book_category_id'
])]

class Book extends Model
{
    public function bookCategory(): BelongsTo
    {
        return $this->belongsTo(BookCategory::class);
    }

    public function bookOrders(): HasMany
    {
        return $this->hasMany(CheckoutBook::class);
    }

    public function bookReviews(): HasMany
    {
        return $this->hasMany(SubscriptionPackageBook::class);
    }

    public function subscriptionPackageBooks()
    {
        return $this->hasMany(SubscriptionPackageBook::class, 'book_id');
    }
}