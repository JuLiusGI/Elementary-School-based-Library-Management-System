<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private User $librarian;

    private Book $book;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->librarian = User::factory()->librarian()->create();

        $this->book = Book::create([
            'title' => 'Reserved Book',
            'material_type' => 'textbook',
            'total_copies' => 1,
            'available_copies' => 0,
        ]);

        BookCopy::create([
            'book_id' => $this->book->id,
            'accession_number' => '2026-0001',
            'copy_number' => 1,
            'condition' => 'good',
            'status' => 'borrowed',
            'acquisition_type' => 'purchased',
        ]);

        $this->student = Student::create([
            'lrn' => '123456789012',
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'grade_level' => 'grade_3',
            'section' => 'Rose',
            'is_active' => true,
        ]);

        Setting::create(['key' => 'reservation_enabled', 'value' => 'true', 'type' => 'boolean']);
        Setting::create(['key' => 'reservation_hold_days', 'value' => '2', 'type' => 'integer']);
    }

    public function test_librarian_can_view_reservations(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('reservations.index'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_create_reservation(): void
    {
        $response = $this->actingAs($this->librarian)->post(route('reservations.store'), [
            'book_id' => $this->book->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'book_id' => $this->book->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
            'status' => 'pending',
        ]);
    }

    public function test_cannot_reserve_available_book(): void
    {
        $this->book->update(['available_copies' => 1]);

        $service = app(ReservationService::class);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('available copies');

        $service->create($this->book, 'student', $this->student->id, $this->librarian);
    }

    public function test_cannot_duplicate_reservation(): void
    {
        $service = app(ReservationService::class);
        $service->create($this->book, 'student', $this->student->id, $this->librarian);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('already have an active reservation');

        $service->create($this->book, 'student', $this->student->id, $this->librarian);
    }

    public function test_librarian_can_cancel_reservation(): void
    {
        $reservation = Reservation::create([
            'book_id' => $this->book->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
            'reserved_at' => now(),
            'status' => 'pending',
            'created_by' => $this->librarian->id,
        ]);

        $response = $this->actingAs($this->librarian)->post(route('reservations.cancel', $reservation));

        $response->assertRedirect();
        $reservation->refresh();
        $this->assertEquals('cancelled', $reservation->status);
    }

    public function test_reservations_disabled_blocks_creation(): void
    {
        Setting::set('reservation_enabled', 'false');

        $service = app(ReservationService::class);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('disabled');

        $service->create($this->book, 'student', $this->student->id, $this->librarian);
    }

    public function test_expire_ready_reservations(): void
    {
        $reservation = Reservation::create([
            'book_id' => $this->book->id,
            'borrower_type' => 'student',
            'borrower_id' => $this->student->id,
            'reserved_at' => now()->subDays(5),
            'status' => 'ready',
            'expires_at' => now()->subDay(),
            'created_by' => $this->librarian->id,
        ]);

        $service = app(ReservationService::class);
        $expired = $service->expireReadyReservations();

        $this->assertEquals(1, $expired);
        $reservation->refresh();
        $this->assertEquals('expired', $reservation->status);
    }
}
