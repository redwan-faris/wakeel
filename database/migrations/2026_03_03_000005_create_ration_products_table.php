<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ration_products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ration_id')->constrained('rations')->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
            $table->float('default_quantity');
            $table->float('price_per_unit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ration_products');
    }
};
