<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('product_id')->nullable(); // From Open Food Facts
            $table->string('product_name');
            $table->json('product_info')->nullable(); // Product details from API
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2)->nullable(); // Optional: if you want pricing
            $table->timestamps();
            
            $table->unique(['user_id', 'product_id']); // Prevent duplicates
            $table->index(['user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};