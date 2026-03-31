<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_expenses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('ration_product_id')->constrained('ration_products')->cascadeOnDelete();
            $table->float('cost_per_unit');
            $table->float('total_cost');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_expenses');
    }
};
