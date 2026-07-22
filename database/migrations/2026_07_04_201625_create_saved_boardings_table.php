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
        Schema::create('saved_boardings', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('boarding_id');

            $table->timestamps();

            // Student Foreign Key
            $table->foreign('student_id')
                  ->references('id')
                  ->on('students')
                  ->onDelete('cascade');

            // Boarding Foreign Key
            $table->foreign('boarding_id')
                  ->references('id')
                  ->on('boardings')
                  ->onDelete('cascade');

            // Prevent duplicate saves
            $table->unique([
                'student_id',
                'boarding_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_boardings');
    }
};