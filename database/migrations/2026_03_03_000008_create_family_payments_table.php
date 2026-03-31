<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('family_id')->constrained('families')->cascadeOnDelete();
            $table->foreignUuid('family_ration_id')->constrained('family_rations')->cascadeOnDelete();
            $table->float('amount');
            $table->timestamp('paid_at')->nullable();
            $table->string('method'); // cash, card
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_payments');
    }
};
