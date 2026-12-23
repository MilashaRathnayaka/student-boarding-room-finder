<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('districts', function (Blueprint $table) {
            $table->foreignId('province_id')
                  ->constrained('provinces')
                  ->cascadeOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);

            $table->unique(['province_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::table('districts', function (Blueprint $table) {
            $table->dropUnique(['province_id', 'name']);
            $table->dropForeign(['province_id']);
            $table->dropColumn([
                'province_id',
                'name',
                'slug',
                'is_active',
            ]);
        });
    }
};