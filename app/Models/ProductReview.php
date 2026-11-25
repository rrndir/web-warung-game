<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    protected $fillable = [
        'produk_id',
        'customer_id',
        'rating',
        'recommended',
        'review',
    ];

    protected $casts = [
        'recommended' => 'boolean',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
