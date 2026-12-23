
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accommodations', function (Blueprint $table) {
            $table->id();

            // Owner Information
            $table->foreignId('owner_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Accommodation Information
            $table->string('title');
            $table->string('slug')->unique();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->text('description');

            // Pricing
            $table->decimal('price', 10, 2);
            $table->enum('price_period', [
                'daily',
                'weekly',
                'monthly',
                'yearly'
            ])->default('monthly');

            // Property Details
            $table->unsignedInteger('bedrooms')->default(0);
            $table->unsignedInteger('bathrooms')->default(0);
            $table->unsignedInteger('guest_capacity')->nullable();

            $table->boolean('is_furnished')->default(false);

            // Location Information
            $table->string('address');
            $table->unsignedBigInteger('district_id')->nullable();
            $table->string('city');

            // Additional Information
            $table->enum('gender_preference', [
                'any',
                'male',
                'female',
                'family'
            ])->default('any');

            // Listing Status
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'inactive'
            ])->default('pending');

            $table->boolean('is_featured')->default(false);

            $table->timestamps();

            // Indexes
            $table->index('category_id');
            $table->index('district_id');
            $table->index('status');
            $table->index('price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodations');
    }
};
