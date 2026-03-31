<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('family_rations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('family_id')->constrained('families')->cascadeOnDelete();
            $table->foreignUuid('ration_id')->constrained('rations')->cascadeOnDelete();
            $table->timestamp('assigned_at')->nullable();
            $table->boolean('received')->default(false);
            $table->float('total_cost')->default(0);
            $table->float('amount_paid')->default(0);
            $table->float('due_amount')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_rations');
    }
};
