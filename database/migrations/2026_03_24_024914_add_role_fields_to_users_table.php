<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'librarian', 'teacher'])->default('teacher')->after('password');
            $table->string('employee_id', 50)->nullable()->after('role');
            $table->enum('grade_level', ['kinder', 'grade_1', 'grade_2', 'grade_3', 'grade_4', 'grade_5', 'grade_6'])->nullable()->after('employee_id');
            $table->boolean('is_active')->default(true)->after('grade_level');

            $table->index('role', 'idx_users_role');
            $table->index('employee_id', 'idx_users_employee_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_role');
            $table->dropIndex('idx_users_employee_id');
            $table->dropColumn(['role', 'employee_id', 'grade_level', 'is_active']);
        });
    }
};
