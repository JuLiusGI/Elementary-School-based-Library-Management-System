<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\SchoolYear;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use App\Services\BorrowingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingTest extends TestCase
{
    use RefreshDatabase;

    private User $librarian;

    private Book $book;

    private BookCopy $copy;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->librarian = User::factory()->librarian()->create();

        SchoolYear::create([
            'name' => '2025-2026',
            'start_date' => '2025-06-01',
            'end_date' => '2026-03-31',
            'is_current' => true,
            'is_archived' => false,
        ]);

        $this->book = Book::create([
            'title' => 'Test Book',
            'material_type' => 'textbook',
            'total_copies' => 1,
            'available_copies' => 1,
        ]);

        $this->copy = BookCopy::create([
            'book_id' => $this->book->id,
            'accession_number' => '2026-0001',
            'copy_number' => 1,
            'condition' => 'good',
            'status' => 'available',
            'acquisition_type' => 'purchased',
        ]);

        $this->student = Student::create([
            'lrn' => '123456789012',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'grade_level' => 'grade_3',
            'section' => 'Rose',
            'is_active' => true,
        ]);

        // Seed required settings
        Setting::create(['key' => 'student_loan_days', 'value' => '3', 'type' => 'integer']);
        Setting::create(['key' => 'student_max_books', 'value' => '1', 'type' => 'integer']);
        Setting::create(['key' => 'teacher_loan_days', 'value' => '7', 'type' => 'integer']);
        Setting::create(['key' => 'teacher_max_books', 'value' => '3', 'type' => 'integer']);
        Setting::create(['key' => 'classroom_loan_days', 'value' => '30', 'type' => 'integer']);
        Setting::create(['key' => 'classroom_max_books', 'value' => '10', 'type' => 'integer']);
        Setting::create(['key' => 'block_on_overdue', 'value' => 'true', 'type' => 'boolean']);
        Setting::create(['key' => 'fine_enabled', 'value' => 'true', 'type' => 'boolean']);
        Setting::create(['key' => 'fine_per_day', 'value' => '5.00', 'type' => 'decimal']);
        Setting::create(['key' => 'reservation_enabled', 'value' => 'true', 'type' => 'boolean']);
        Setting::create(['key' => 'reservation_hold_days', 'value' => '2', 'type' => 'integer']);
    }

    public function test_librarian_can_view_borrowing_page(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('borrowing.index'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_checkout_book_to_student(): void
    {
        $response = $this->actingAs($this->librarian)->post(route('borrowing.checkout'), [
            'book_copy_id' => $this->copy->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
            'loan_type' => 'personal',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('borrowings', [
            'book_copy_id' => $this->copy->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
        ]);

        $this->copy->refresh();
        $this->assertEquals('borrowed', $this->copy->status);

        $this->book->refresh();
        $this->assertEquals(0, $this->book->available_copies);
    }

    public function test_librarian_can_return_book(): void
    {
        $borrowing = $this->checkoutBook();

        $response = $this->actingAs($this->librarian)->post(route('borrowing.return', $borrowing));

        $response->assertRedirect();

        $borrowing->refresh();
        $this->assertNotNull($borrowing->returned_at);

        $this->copy->refresh();
        $this->assertEquals('available', $this->copy->status);

        $this->book->refresh();
        $this->assertEquals(1, $this->book->available_copies);
    }

    public function test_cannot_checkout_unavailable_book(): void
    {
        $this->copy->update(['status' => 'borrowed']);

        $response = $this->actingAs($this->librarian)->post(route('borrowing.checkout'), [
            'book_copy_id' => $this->copy->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
            'loan_type' => 'personal',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_cannot_exceed_borrowing_limit(): void
    {
        // Student limit is 1 book - checkout first book
        $this->checkoutBook();

        // Create a second copy
        $copy2 = BookCopy::create([
            'book_id' => $this->book->id,
            'accession_number' => '2026-0002',
            'copy_number' => 2,
            'condition' => 'good',
            'status' => 'available',
            'acquisition_type' => 'purchased',
        ]);

        $response = $this->actingAs($this->librarian)->post(route('borrowing.checkout'), [
            'book_copy_id' => $copy2->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
            'loan_type' => 'personal',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_overdue_blocks_new_borrowing(): void
    {
        // Create an overdue borrowing
        Borrowing::create([
            'book_copy_id' => $this->copy->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
            'loan_type' => 'personal',
            'borrowed_at' => now()->subDays(10),
            'due_date' => now()->subDays(7),
            'is_overdue' => true,
            'borrowed_by' => $this->librarian->id,
        ]);

        $copy2 = BookCopy::create([
            'book_id' => $this->book->id,
            'accession_number' => '2026-0003',
            'copy_number' => 2,
            'condition' => 'good',
            'status' => 'available',
            'acquisition_type' => 'purchased',
        ]);

        $response = $this->actingAs($this->librarian)->post(route('borrowing.checkout'), [
            'book_copy_id' => $copy2->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
            'loan_type' => 'personal',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    public function test_due_date_calculated_correctly_for_student(): void
    {
        $this->checkoutBook();

        $borrowing = Borrowing::latest()->first();
        $expectedDue = now()->addDays(3)->toDateString();

        $this->assertEquals($expectedDue, $borrowing->due_date->toDateString());
    }

    public function test_teacher_can_view_own_borrowings(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($teacher)->get(route('borrowing.my'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_view_active_borrowings(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('borrowing.active'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_view_overdue_list(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('borrowing.overdue'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_view_history(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('borrowing.history'));

        $response->assertStatus(200);
    }

    private function checkoutBook(): Borrowing
    {
        $service = app(BorrowingService::class);

        return $service->checkout(
            $this->copy,
            'student',
            $this->student->id,
            'personal',
            $this->librarian,
        );
    }
}
