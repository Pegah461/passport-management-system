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
        Schema::create('applicants', function (Blueprint $table) {
    $table->id();

    $table->foreignId('user_id')->constrained()->cascadeOnDelete();

    $table->string('national_id')->unique();

    $table->string('first_name');
    $table->string('last_name');

    $table->date('dob');

    $table->enum('gender', ['male','female']);

    $table->string('place_of_birth');
    $table->string('nationality');

    $table->string('phone');

    $table->string('email')->unique();

    $table->text('residential_address');
    $table->text('postal_address');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
