<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('type', ['subject', 'grade_level']);
            $table->string('code', 20)->nullable();
            $table->text('description')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('type', 'idx_categories_type');
            $table->unique(['type', 'name'], 'uk_category_type_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
