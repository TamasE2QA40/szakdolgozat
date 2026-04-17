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
       Schema::create('service_jobs', function (Blueprint $table) {
        $table->id();

        $table->foreignId('service_request_id')->constrained('service_requests')->cascadeOnDelete();

        $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
        $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('mechanic_id')->constrained('users')->cascadeOnDelete();

        $table->dateTime('scheduled_at');

        $table->string('status')->default('scheduled'); 
        // scheduled | in_diagnosis | in_progress | ready | closed

        $table->string('estimated_time_bucket')->nullable();
        // lt_1w | w1 | w2 | gt_2w

        $table->text('work_description')->nullable();
        $table->unsignedInteger('total_amount')->nullable();
        $table->dateTime('closed_at')->nullable();

        $table->timestamps();

        $table->index(['status', 'mechanic_id']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
