<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('owners', function (Blueprint $table) {

            $table->id();

            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('nic')->unique();

            $table->text('address');

            $table->string('username')->unique();
            $table->string('password');

            // Verification Documents

            $table->string('gn_certificate')->nullable();

            $table->string('residence_certificate')->nullable();

            $table->string('police_report')->nullable();

            // Account Status

            $table->enum('status',
            [
                'pending',
                'approved',
                'rejected'
            ])->default('pending');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owners');
    }
};
