<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', 500);
            $table->string('author', 255)->nullable();
            $table->string('publisher', 255)->nullable();
            $table->string('isbn', 20)->nullable();
            $table->year('publication_year')->nullable();
            $table->string('edition', 50)->nullable();
            $table->text('description')->nullable();

            // Categorization
            $table->foreignId('subject_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->foreignId('grade_level_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->enum('material_type', ['textbook', 'fiction', 'reference'])->default('textbook');

            // Copy tracking (auto-updated by observers)
            $table->unsignedInteger('total_copies')->default(0);
            $table->unsignedInteger('available_copies')->default(0);

            $table->string('cover_image', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('material_type', 'idx_books_material');
            $table->index('isbn', 'idx_books_isbn');
        });

        // Fulltext index only supported on MySQL/MariaDB
        if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'])) {
            Schema::table('books', function (Blueprint $table) {
                $table->fullText(['title', 'author', 'publisher'], 'idx_books_search');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
