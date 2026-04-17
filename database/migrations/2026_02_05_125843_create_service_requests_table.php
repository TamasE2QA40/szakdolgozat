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
       Schema::create('service_requests', function (Blueprint $table) {
        $table->id();

        $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
        $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();

        $table->text('issue_description');

        $table->dateTime('preferred_from')->nullable();
        $table->dateTime('preferred_to')->nullable();

        $table->string('status')->default('open'); // open | converted | rejected

        //$table->foreignId('converted_job_id')->nullable()->constrained('jobs')->nullOnDelete();
        $table->unsignedBigInteger('converted_job_id')->nullable();
        $table->text('rejected_reason')->nullable();

        $table->timestamps();

        $table->index(['status', 'customer_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};
