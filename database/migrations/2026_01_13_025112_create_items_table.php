<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('list_id')->constrained('shopping_lists')->onDelete('cascade');
            $table->string('item_name');
            $table->string('product_code')->nullable(); // For barcode
            $table->json('product_info')->nullable(); // Open Food Facts data
            $table->integer('quantity')->default(1);
            $table->boolean('purchased')->default(false);
            $table->timestamps();
            
            // Add indexes for performance
            $table->index(['product_code']);
            $table->index(['purchased']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};