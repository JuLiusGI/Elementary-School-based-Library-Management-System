<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Setting;
use App\Models\User;
use App\Services\FineCalculatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FineTest extends TestCase
{
    use RefreshDatabase;

    private User $librarian;

    protected function setUp(): void
    {
        parent::setUp();
        $this->librarian = User::factory()->librarian()->create();

        Setting::create(['key' => 'fine_enabled', 'value' => 'true', 'type' => 'boolean']);
        Setting::create(['key' => 'fine_per_day', 'value' => '5.00', 'type' => 'decimal']);
    }

    public function test_fine_calculation_for_overdue_book(): void
    {
        $borrowing = $this->createBorrowing(daysOverdue: 3);

        $service = app(FineCalculatorService::class);
        $fine = $service->calculateFine($borrowing);

        $this->assertEquals(15.00, $fine); // 3 days * ₱5.00
    }

    public function test_no_fine_for_on_time_return(): void
    {
        $borrowing = $this->createBorrowing(daysOverdue: 0);

        $service = app(FineCalculatorService::class);
        $fine = $service->calculateFine($borrowing);

        $this->assertEquals(0, $fine);
    }

    public function test_fine_record_created_on_overdue_return(): void
    {
        $borrowing = $this->createBorrowing(daysOverdue: 5);

        $service = app(FineCalculatorService::class);
        $fineRecord = $service->createFineRecord($borrowing);

        $this->assertNotNull($fineRecord);
        $this->assertEquals(25.00, (float) $fineRecord->amount); // 5 * 5.00
        $this->assertEquals('pending', $fineRecord->status);
    }

    public function test_no_fine_record_when_fines_disabled(): void
    {
        Setting::set('fine_enabled', 'false');

        $borrowing = $this->createBorrowing(daysOverdue: 3);

        $service = app(FineCalculatorService::class);
        $fineRecord = $service->createFineRecord($borrowing);

        $this->assertNull($fineRecord);
    }

    public function test_librarian_can_view_fines_page(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('fines.index'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_pay_fine(): void
    {
        $borrowing = $this->createBorrowing(daysOverdue: 2);
        $fine = Fine::create([
            'borrowing_id' => $borrowing->id,
            'amount' => 10.00,
            'reason' => 'overdue',
            'status' => 'pending',
            'amount_paid' => 0,
        ]);

        $response = $this->actingAs($this->librarian)->post(route('fines.pay', $fine), [
            'amount' => 10.00,
        ]);

        $response->assertRedirect();
        $fine->refresh();
        $this->assertEquals('paid', $fine->status);
        $this->assertEquals(10.00, (float) $fine->amount_paid);
    }

    public function test_partial_fine_payment(): void
    {
        $borrowing = $this->createBorrowing(daysOverdue: 2);
        $fine = Fine::create([
            'borrowing_id' => $borrowing->id,
            'amount' => 10.00,
            'reason' => 'overdue',
            'status' => 'pending',
            'amount_paid' => 0,
        ]);

        $service = app(FineCalculatorService::class);
        $service->recordPayment($fine, 5.00, $this->librarian->id);

        $fine->refresh();
        $this->assertEquals('partial', $fine->status);
        $this->assertEquals(5.00, (float) $fine->amount_paid);
    }

    public function test_librarian_can_waive_fine(): void
    {
        $borrowing = $this->createBorrowing(daysOverdue: 2);
        $fine = Fine::create([
            'borrowing_id' => $borrowing->id,
            'amount' => 10.00,
            'reason' => 'overdue',
            'status' => 'pending',
            'amount_paid' => 0,
        ]);

        $response = $this->actingAs($this->librarian)->post(route('fines.waive', $fine));

        $response->assertRedirect();
        $fine->refresh();
        $this->assertEquals('waived', $fine->status);
    }

    private function createBorrowing(int $daysOverdue): Borrowing
    {
        $book = Book::create([
            'title' => 'Test Book',
            'material_type' => 'textbook',
            'total_copies' => 1,
            'available_copies' => 0,
        ]);

        $copy = BookCopy::create([
            'book_id' => $book->id,
            'accession_number' => '2026-'.str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'copy_number' => 1,
            'condition' => 'good',
            'status' => 'borrowed',
            'acquisition_type' => 'purchased',
        ]);

        return Borrowing::create([
            'book_copy_id' => $copy->id,
            'borrower_type' => 'student',
            'borrower_id' => 1,
            'loan_type' => 'personal',
            'borrowed_at' => now()->subDays($daysOverdue + 3),
            'due_date' => now()->subDays($daysOverdue),
            'returned_at' => $daysOverdue > 0 ? now() : now()->subDays(1),
            'is_overdue' => $daysOverdue > 0,
            'overdue_days' => $daysOverdue,
            'borrowed_by' => $this->librarian->id,
        ]);
    }
}
