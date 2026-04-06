<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $librarian;

    private User $teacher;

    protected function setUp(): void
    {
        parent::setUp();
        $this->librarian = User::factory()->librarian()->create();
        $this->teacher = User::factory()->teacher()->create();

        Setting::create(['key' => 'accession_prefix', 'value' => '2026', 'type' => 'string']);
        Setting::create(['key' => 'accession_last_number', 'value' => '0', 'type' => 'integer']);
    }

    public function test_librarian_can_view_books_index(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('books.index'));

        $response->assertStatus(200);
    }

    public function test_teacher_cannot_access_books_management(): void
    {
        $response = $this->actingAs($this->teacher)->get(route('books.index'));

        $response->assertStatus(403);
    }

    public function test_librarian_can_create_book(): void
    {
        $subject = Category::create(['name' => 'Math', 'type' => 'subject', 'code' => 'MATH', 'display_order' => 1, 'is_active' => true]);
        $gradeLevel = Category::create(['name' => 'Grade 1', 'type' => 'grade_level', 'code' => 'G1', 'display_order' => 1, 'is_active' => true]);

        $response = $this->actingAs($this->librarian)->post(route('books.store'), [
            'title' => 'Test Book Title',
            'author' => 'Test Author',
            'material_type' => 'textbook',
            'subject_id' => $subject->id,
            'grade_level_id' => $gradeLevel->id,
            'initial_copies' => 1,
            'condition' => 'good',
            'acquisition_type' => 'purchased',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('books', ['title' => 'Test Book Title']);
    }

    public function test_book_creation_requires_title(): void
    {
        $response = $this->actingAs($this->librarian)->post(route('books.store'), [
            'author' => 'Test Author',
            'material_type' => 'textbook',
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_librarian_can_update_book(): void
    {
        $book = Book::create([
            'title' => 'Original Title',
            'author' => 'Original Author',
            'material_type' => 'textbook',
            'total_copies' => 0,
            'available_copies' => 0,
        ]);

        $response = $this->actingAs($this->librarian)->put(route('books.update', $book), [
            'title' => 'Updated Title',
            'author' => 'Updated Author',
            'material_type' => 'textbook',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('books', ['id' => $book->id, 'title' => 'Updated Title']);
    }

    public function test_librarian_can_delete_book(): void
    {
        $book = Book::create([
            'title' => 'Book to Delete',
            'material_type' => 'textbook',
            'total_copies' => 0,
            'available_copies' => 0,
        ]);

        $response = $this->actingAs($this->librarian)->delete(route('books.destroy', $book));

        $response->assertRedirect();
        $this->assertSoftDeleted('books', ['id' => $book->id]);
    }

    public function test_librarian_can_add_book_copy(): void
    {
        $book = Book::create([
            'title' => 'Test Book',
            'material_type' => 'textbook',
            'total_copies' => 0,
            'available_copies' => 0,
        ]);

        $response = $this->actingAs($this->librarian)->post(route('books.copies.store', $book), [
            'copies' => 1,
            'condition' => 'good',
            'acquisition_type' => 'purchased',
        ]);

        $response->assertRedirect();
        $book->refresh();
        $this->assertEquals(1, $book->total_copies);
        $this->assertEquals(1, $book->available_copies);
        $this->assertEquals(1, $book->copies()->count());
    }

    public function test_unauthenticated_user_cannot_access_books(): void
    {
        $response = $this->get(route('books.index'));

        $response->assertRedirect(route('login'));
    }
}
