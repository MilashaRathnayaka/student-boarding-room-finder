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
        Schema::create('notifications', function (Blueprint $table) {

            $table->id();

            // Notification eka adala student
            $table->unsignedBigInteger('student_id');

            // Notification title
            $table->string('title');

            // Notification message
            $table->text('message');

            // Notification type: booking_sent / approved / rejected
            $table->string('type')->nullable();

            // Read status
            $table->boolean('is_read')->default(false);

            $table->timestamps();

            // Student foreign key
            $table->foreign('student_id')
                  ->references('id')
                  ->on('students')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};