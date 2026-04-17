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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('job_id')->constrained('service_jobs')->cascadeOnDelete();

            $table->string('invoice_number')->unique();

            $table->timestamp('issued_at');

            $table->decimal('total_amount', 10, 2);

            $table->string('currency', 3)->default('HUF');

            $table->string('customer_name');

            $table->string('customer_email');

            $table->string('customer_phone')->nullable();

            $table->string('vehicle_number_plate')->nullable();

            $table->text('work_description_snapshot');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::dropIfExists('invoices');
    }
};
