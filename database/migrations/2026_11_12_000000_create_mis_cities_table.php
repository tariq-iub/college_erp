<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mis_cities', function (Blueprint $table) {
            $table->id(); // Excel IDs are preserved by the seeder.

            $table->char('country', 2);
            $table->unsignedSmallInteger('region')->nullable();
            $table->string('title', 100);

            $table->decimal('latitude', 10, 7)->default(0);
            $table->decimal('longitude', 10, 7)->default(0);

            $table->boolean('is_division')->default(false);
            $table->boolean('is_district')->default(false);
            $table->boolean('is_tehsil')->default(false);

            // Self-referencing hierarchy: a district belongs to a division,
            // and a tehsil/locality may belong to a district and division.
            $table->unsignedBigInteger('district_id')->nullable();
            $table->unsignedBigInteger('division_id')->nullable();

            $table->timestamps();

            $table->index(['country', 'region']);
            $table->index(['is_division', 'is_district', 'is_tehsil']);
            $table->index('title');

            $table->foreign('district_id')
                ->references('id')->on('mis_cities')
                ->nullOnDelete();

            $table->foreign('division_id')
                ->references('id')->on('mis_cities')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mis_cities');
    }
};
