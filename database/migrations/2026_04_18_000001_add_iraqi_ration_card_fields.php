<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('families', function (Blueprint $table) {
            $table->string('ration_card_number')->nullable()->unique()->after('id');
            $table->string('head_profession')->nullable()->after('name');
            $table->string('neighborhood')->nullable()->after('district');
            $table->string('alley')->nullable()->after('neighborhood');
            $table->string('house_number')->nullable()->after('alley');
            $table->string('agent_name')->nullable()->after('house_number');
        });

        Schema::table('family_members', function (Blueprint $table) {
            $table->string('gender', 10)->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('families', function (Blueprint $table) {
            $table->dropUnique(['ration_card_number']);
            $table->dropColumn([
                'ration_card_number',
                'head_profession',
                'neighborhood',
                'alley',
                'house_number',
                'agent_name',
            ]);
        });

        Schema::table('family_members', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};
