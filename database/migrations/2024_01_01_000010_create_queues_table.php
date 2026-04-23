<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedInteger('queue_number');
            $table->foreignUuid('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignUuid('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignUuid('branch_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['waiting', 'serving', 'completed', 'skipped', 'cancelled'])->default('waiting');
            $table->unsignedTinyInteger('priority')->default(0);
            $table->dateTime('check_in_time');
            $table->dateTime('start_service_time')->nullable();
            $table->dateTime('end_service_time')->nullable();
            $table->unsignedSmallInteger('estimated_wait_minutes')->nullable();
            $table->text('notes')->nullable();
            $table->date('queue_date');
            $table->timestamps();

            $table->index(['branch_id', 'queue_date', 'status']);
            $table->index(['staff_id', 'queue_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};