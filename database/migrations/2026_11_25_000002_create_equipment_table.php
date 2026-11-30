<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * One row = one pickleball equipment item owned by an authenticated user.
     */
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('equipment_name');
            $table->string('category', 32);
            $table->decimal('unit_price', 10, 2);
            $table->text('description');
            $table->string('availability_status', 16);
            $table->timestamps();

            // Filters by category and availability are used on every report.
            $table->index(['category', 'availability_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
