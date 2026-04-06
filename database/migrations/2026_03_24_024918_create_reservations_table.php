<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();

            // Polymorphic reserver
            $table->enum('borrower_type', ['student', 'teacher']);
            $table->unsignedBigInteger('borrower_id');

            // Reservation details
            $table->dateTime('reserved_at');
            $table->dateTime('expires_at')->nullable();
            $table->enum('status', ['pending', 'ready', 'fulfilled', 'cancelled', 'expired'])->default('pending');
            $table->dateTime('notified_at')->nullable();

            // Processing
            $table->foreignId('created_by')->constrained('users');
            $table->dateTime('fulfilled_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->string('cancel_reason', 255)->nullable();

            $table->timestamps();

            $table->index('book_id', 'idx_reservations_book');
            $table->index(['borrower_type', 'borrower_id'], 'idx_reservations_borrower');
            $table->index('status', 'idx_reservations_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
