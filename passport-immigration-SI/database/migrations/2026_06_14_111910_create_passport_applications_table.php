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
        Schema::create('passport_applications', function (Blueprint $table) {

    $table->id();

    $table->foreignId('applicant_id')
          ->constrained()
          ->cascadeOnDelete();

    $table->string('application_number')->unique();

    $table->enum('type', [
        'new',
        'renewal',
        'replacement'
    ]);

    $table->enum('status', [
        'draft',
        'submitted',
        'under_review',
        'approved',
        'rejected',
        'ready_for_collection'
    ]);

    $table->string('purpose');

    $table->enum('urgency', [
        'standard',
        'express'
    ]);

    $table->decimal('fee_amount',10,2);

    $table->enum('fee_status', [
        'pending',
        'paid'
    ]);

    $table->string('payment_reference')->nullable();

    $table->text('notes')->nullable();

    $table->timestamp('submitted_at')->nullable();

    $table->timestamp('reviewed_at')->nullable();

    $table->foreignId('reviewed_by')
          ->nullable()
          ->constrained('users');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passport_applications');
    }
};
