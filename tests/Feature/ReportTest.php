<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $librarian;

    protected function setUp(): void
    {
        parent::setUp();
        $this->librarian = User::factory()->librarian()->create();
    }

    public function test_librarian_can_view_reports_hub(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('reports.index'));

        $response->assertStatus(200);
        $response->assertSee('Reports');
    }

    public function test_librarian_can_view_inventory_report(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('reports.inventory'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_view_circulation_report(): void
    {
        // Circulation report uses MySQL MONTH() function, skip on SQLite
        if (config('database.default') === 'sqlite') {
            $this->markTestSkipped('Circulation report uses MySQL-specific MONTH() function.');
        }

        $response = $this->actingAs($this->librarian)->get(route('reports.circulation'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_view_overdue_report(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('reports.overdue'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_view_popular_report(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('reports.popular'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_view_donations_report(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('reports.donations'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_view_annual_report(): void
    {
        // Annual report uses MySQL MONTH() function, skip on SQLite
        if (config('database.default') === 'sqlite') {
            $this->markTestSkipped('Annual report uses MySQL-specific MONTH() function.');
        }

        $response = $this->actingAs($this->librarian)->get(route('reports.annual'));

        $response->assertStatus(200);
    }

    public function test_teacher_cannot_access_reports(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($teacher)->get(route('reports.index'));

        $response->assertStatus(403);
    }
}
