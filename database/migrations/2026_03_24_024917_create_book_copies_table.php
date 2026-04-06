<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_copies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('accession_number', 20)->unique();
            $table->unsignedSmallInteger('copy_number')->default(1);
            $table->string('barcode', 50)->nullable();

            // Condition & Status
            $table->enum('condition', ['new', 'good', 'fair', 'poor', 'damaged'])->default('good');
            $table->enum('status', ['available', 'borrowed', 'reserved', 'lost', 'damaged', 'withdrawn'])->default('available');

            // Location
            $table->string('shelf_location', 50)->nullable();

            // Acquisition
            $table->enum('acquisition_type', ['purchased', 'donated', 'deped_issued', 'transferred'])->default('purchased');
            $table->date('acquisition_date')->nullable();
            $table->decimal('acquisition_price', 10, 2)->nullable();
            $table->foreignId('donation_id')->nullable()->constrained('donations')->nullOnDelete();

            // Lost/Damaged tracking
            $table->dateTime('status_changed_at')->nullable();
            $table->foreignId('status_changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('status_notes')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('accession_number', 'idx_copies_accession');
            $table->index('barcode', 'idx_copies_barcode');
            $table->index('status', 'idx_copies_status');
            $table->index('book_id', 'idx_copies_book');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_copies');
    }
};
