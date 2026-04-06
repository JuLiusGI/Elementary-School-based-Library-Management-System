<?php

namespace Tests\Feature;

use App\Models\SchoolYear;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolYearTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_view_school_years(): void
    {
        $response = $this->actingAs($this->admin)->get(route('school-years.index'));

        $response->assertStatus(200);
    }

    public function test_admin_can_create_school_year(): void
    {
        $response = $this->actingAs($this->admin)->post(route('school-years.store'), [
            'name' => '2026-2027',
            'start_date' => '2026-06-01',
            'end_date' => '2027-03-31',
        ]);

        $response->assertRedirect(route('school-years.index'));
        $this->assertDatabaseHas('school_years', ['name' => '2026-2027']);
    }

    public function test_admin_can_set_current_school_year(): void
    {
        $sy1 = SchoolYear::create([
            'name' => '2025-2026',
            'start_date' => '2025-06-01',
            'end_date' => '2026-03-31',
            'is_current' => true,
            'is_archived' => false,
        ]);

        $sy2 = SchoolYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-06-01',
            'end_date' => '2027-03-31',
            'is_current' => false,
            'is_archived' => false,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('school-years.set-current', $sy2));

        $response->assertRedirect();
        $sy1->refresh();
        $sy2->refresh();
        $this->assertFalse($sy1->is_current);
        $this->assertTrue($sy2->is_current);
    }

    public function test_cannot_archive_current_school_year(): void
    {
        $sy = SchoolYear::create([
            'name' => '2025-2026',
            'start_date' => '2025-06-01',
            'end_date' => '2026-03-31',
            'is_current' => true,
            'is_archived' => false,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('school-years.archive', $sy));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $sy->refresh();
        $this->assertFalse($sy->is_archived);
    }

    public function test_admin_can_archive_non_current_school_year(): void
    {
        $sy = SchoolYear::create([
            'name' => '2024-2025',
            'start_date' => '2024-06-01',
            'end_date' => '2025-03-31',
            'is_current' => false,
            'is_archived' => false,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('school-years.archive', $sy));

        $response->assertRedirect();
        $sy->refresh();
        $this->assertTrue($sy->is_archived);
    }

    public function test_school_year_name_must_be_unique(): void
    {
        SchoolYear::create([
            'name' => '2025-2026',
            'start_date' => '2025-06-01',
            'end_date' => '2026-03-31',
            'is_current' => true,
            'is_archived' => false,
        ]);

        $response = $this->actingAs($this->admin)->post(route('school-years.store'), [
            'name' => '2025-2026',
            'start_date' => '2025-06-01',
            'end_date' => '2026-03-31',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_librarian_cannot_manage_school_years(): void
    {
        $librarian = User::factory()->librarian()->create();

        $response = $this->actingAs($librarian)->get(route('school-years.index'));

        $response->assertStatus(403);
    }
}
