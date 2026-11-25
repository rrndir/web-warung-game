<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ProductReview;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function store(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'recommended' => ['required', 'boolean'],
            'review' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $product = Produk::findOrFail($id);
        $customer = Customer::where('user_id', $request->user()->id)->firstOrFail();

        ProductReview::updateOrCreate(
            [
                'produk_id' => $product->id,
                'customer_id' => $customer->id,
            ],
            [
                'rating' => $validated['rating'],
                'recommended' => $validated['recommended'],
                'review' => $validated['review'],
            ]
        );

        return redirect()->route('produk.detail', $product->id)
            ->with('success', 'Ulasan Anda berhasil disimpan.');
    }
}
