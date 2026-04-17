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
        Schema::create('vehicles', function (Blueprint $table) {
        $table->id();

        $table->foreignId('owner_id')
            ->constrained('users')
            ->cascadeOnDelete();

        $table->string('number_plate')->index();
        $table->string('vin')->nullable()->index();

        $table->string('make');
        $table->string('model');

        $table->unsignedSmallInteger('year')->nullable();

        $table->string('engine')->nullable();
        $table->string('engine_code')->nullable();

        $table->timestamps();

        $table->unique(['owner_id', 'number_plate']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
