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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->onDelete('cascade');
            $table->foreignId('camp_id')->constrained('camps')->onDelete('cascade');
            $table->dateTime('donation_date');
            $table->string('blood_group');
            $table->integer('units_donated'); // in ml (typically 450ml)
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'rejected'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->string('collection_staff')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
