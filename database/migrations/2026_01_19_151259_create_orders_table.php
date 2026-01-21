<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('store_place_id')->nullable(); // Google Maps place_id
            $table->string('store_name')->nullable();
            $table->string('store_address')->nullable();
            $table->decimal('store_latitude', 10, 8)->nullable();
            $table->decimal('store_longitude', 11, 8)->nullable();
            $table->json('order_items'); // Array of cart items
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index(['store_place_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};