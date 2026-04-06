<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->date('donation_date');
            $table->integer('total_books')->default(0);
            $table->text('description')->nullable();
            $table->boolean('acknowledgment_sent')->default(false);
            $table->date('acknowledgment_date')->nullable();
            $table->foreignId('received_by')->constrained('users');
            $table->timestamps();

            $table->index('donation_date', 'idx_donations_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
