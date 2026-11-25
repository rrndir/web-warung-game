<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductReview;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class ZeldaReviewSeeder extends Seeder
{
    public function run(): void
    {
        $product = Produk::where('nama_produk', 'Nintendo The Legend of Zelda: Ocarina of Time Nintendo Switch 2')->first();
        if (!$product) {
            throw new RuntimeException('Zelda product must be seeded before Zelda reviews.');
        }

        $reviews = [
            [
                'name' => 'Randi Rahmawan',
                'email' => 'zelda.reviewer.rizky@example.test',
                'rating' => 5,
                'review' => 'Petualangannya terasa seru dan dunia Hyrule dibuat sangat menarik. Saya menikmati eksplorasi dan pertarungannya.',
            ],
            [
                'name' => 'Ari Raihan',
                'email' => 'zelda.reviewer.nadia@example.test',
                'rating' => 5,
                'review' => 'Visualnya indah dan musiknya membuat suasana permainan makin hidup. Cocok untuk penggemar game petualangan.',
            ],
            [
                'name' => 'Rangga Pratama',
                'email' => 'zelda.reviewer.aditya@example.test',
                'rating' => 4,
                'review' => 'Gameplay menyenangkan, banyak hal menarik untuk ditemukan, dan ceritanya membuat saya ingin terus bermain.',
            ],
        ];

        $this->removeObsoleteSeedAccount($product);

        foreach ($reviews as $reviewData) {
            $user = User::firstOrCreate(
                ['email' => $reviewData['email']],
                [
                    'nama' => $reviewData['name'],
                    'role' => '2',
                    'status' => 1,
                    'password' => Hash::make(Str::random(48)),
                ]
            );
            if ($user->nama !== $reviewData['name']) {
                $user->update(['nama' => $reviewData['name']]);
            }
            $customer = Customer::firstOrCreate(['user_id' => $user->id]);

            $order = Order::where('customer_id', $customer->id)
                ->where('status', 'completed')
                ->whereHas('orderItems', fn ($query) => $query->where('produk_id', $product->id))
                ->first();

            if (!$order) {
                $order = Order::create([
                    'customer_id' => $customer->id,
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'fulfillment_type' => 'digital',
                    'total_harga' => $product->harga,
                    'paid_at' => now(),
                    'completed_at' => now(),
                ]);
            }

            OrderItem::updateOrCreate(
                [
                    'order_id' => $order->id,
                    'produk_id' => $product->id,
                ],
                [
                    'quantity' => 1,
                    'harga' => $product->harga,
                ]
            );

            ProductReview::updateOrCreate(
                [
                    'produk_id' => $product->id,
                    'customer_id' => $customer->id,
                ],
                [
                    'rating' => $reviewData['rating'],
                    'recommended' => true,
                    'review' => $reviewData['review'],
                ]
            );
        }
    }

    private function removeObsoleteSeedAccount(Produk $product): void
    {
        $user = User::where('email', 'zelda.reviewer.dinda@example.test')->first();
        if (!$user) {
            return;
        }

        $customer = Customer::where('user_id', $user->id)->first();
        if (!$customer) {
            $user->delete();
            return;
        }

        ProductReview::where('produk_id', $product->id)
            ->where('customer_id', $customer->id)
            ->delete();

        $orders = Order::where('customer_id', $customer->id)
            ->whereHas('orderItems', fn ($query) => $query->where('produk_id', $product->id))
            ->with('orderItems')
            ->get();

        foreach ($orders as $order) {
            $order->orderItems()->where('produk_id', $product->id)->delete();
            if ($order->orderItems()->count() === 0) {
                $order->delete();
            }
        }

        $customer->delete();
    }
}
