<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_full_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Book Titles');
        $response->assertSee('Active Loans');
        $response->assertSee('Popular This Month');
        $response->assertSee('Recent Activity');
    }

    public function test_librarian_sees_full_dashboard(): void
    {
        $librarian = User::factory()->librarian()->create();

        $response = $this->actingAs($librarian)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Book Titles');
    }

    public function test_teacher_sees_personal_dashboard(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($teacher)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Currently Borrowed');
        $response->assertSee('My Current Books');
    }

    public function test_unauthenticated_redirects_to_login(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }
}
