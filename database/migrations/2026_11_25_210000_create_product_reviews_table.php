<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedTinyInteger('rating');
            $table->boolean('recommended');
            $table->text('review');
            $table->timestamps();

            $table->foreign('produk_id')->references('id')->on('produk')->cascadeOnDelete();
            $table->foreign('customer_id')->references('id')->on('customer')->cascadeOnDelete();
            $table->unique(['produk_id', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reviews');
    }
};
