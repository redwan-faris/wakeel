<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->string('name')->after('family_id');
            $table->string('national_id')->nullable()->after('name');
            $table->string('phone')->nullable()->after('national_id');
        });
    }

    public function down(): void
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropColumn(['name', 'national_id', 'phone']);
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
        });
    }
};
