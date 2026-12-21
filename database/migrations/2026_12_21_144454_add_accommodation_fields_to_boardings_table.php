
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('boardings', function (Blueprint $table) {

            $table->string('category')
                  ->default('Boarding');

            $table->string('district')
                  ->nullable();

            $table->string('city')
                  ->nullable();

            $table->string('target_audience')
                  ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('boardings', function (Blueprint $table) {

            $table->dropColumn([
                'category',
                'district',
                'city',
                'target_audience'
            ]);

        });
    }
};
