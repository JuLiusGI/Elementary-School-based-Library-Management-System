<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained('borrowings')->cascadeOnDelete();

            $table->decimal('amount', 10, 2);
            $table->enum('reason', ['overdue', 'lost', 'damaged']);
            $table->text('description')->nullable();

            $table->enum('status', ['pending', 'paid', 'waived', 'partial'])->default('pending');
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->dateTime('paid_at')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();

            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('status', 'idx_fines_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
