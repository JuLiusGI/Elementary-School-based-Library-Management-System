<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('lrn', 12)->unique();
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100);
            $table->string('suffix', 20)->nullable();
            $table->enum('grade_level', ['kinder', 'grade_1', 'grade_2', 'grade_3', 'grade_4', 'grade_5', 'grade_6']);
            $table->string('section', 50)->nullable();
            $table->string('guardian_name', 255)->nullable();
            $table->string('guardian_contact', 20)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('school_year_id')->nullable()->constrained('school_years')->nullOnDelete();
            $table->timestamps();

            $table->index('lrn', 'idx_students_lrn');
            $table->index('grade_level', 'idx_students_grade');
            $table->index(['last_name', 'first_name'], 'idx_students_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
