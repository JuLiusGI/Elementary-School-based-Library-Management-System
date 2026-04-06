<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_copy_id')->constrained('book_copies');

            // Polymorphic borrower (student or user/teacher)
            $table->enum('borrower_type', ['student', 'teacher']);
            $table->unsignedBigInteger('borrower_id');

            // Loan details
            $table->enum('loan_type', ['personal', 'classroom'])->default('personal');
            $table->dateTime('borrowed_at');
            $table->date('due_date');
            $table->dateTime('returned_at')->nullable();

            // Renewal tracking
            $table->unsignedTinyInteger('renewal_count')->default(0);
            $table->dateTime('last_renewed_at')->nullable();

            // Overdue & Fines
            $table->boolean('is_overdue')->default(false);
            $table->integer('overdue_days')->default(0);
            $table->decimal('fine_amount', 10, 2)->default(0);
            $table->boolean('fine_paid')->default(false);
            $table->dateTime('fine_paid_at')->nullable();

            // Processing
            $table->foreignId('borrowed_by')->constrained('users');
            $table->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();

            $table->text('notes')->nullable();
            $table->foreignId('school_year_id')->nullable()->constrained('school_years')->nullOnDelete();
            $table->timestamps();

            $table->index(['borrower_type', 'borrower_id'], 'idx_borrowings_borrower');
            $table->index('returned_at', 'idx_borrowings_active');
            $table->index('due_date', 'idx_borrowings_due');
            $table->index('is_overdue', 'idx_borrowings_overdue');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
