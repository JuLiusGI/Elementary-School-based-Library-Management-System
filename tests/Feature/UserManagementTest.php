<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $librarian;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $this->librarian = User::factory()->librarian()->create();
    }

    public function test_admin_can_view_users_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('users.index'));

        $response->assertStatus(200);
    }

    public function test_librarian_cannot_access_user_management(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('users.index'));

        $response->assertStatus(403);
    }

    public function test_admin_can_create_user(): void
    {
        $response = $this->actingAs($this->admin)->post(route('users.store'), [
            'name' => 'New Teacher',
            'email' => 'newteacher@school.edu.ph',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'teacher',
        ]);

        $response->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'newteacher@school.edu.ph',
            'role' => 'teacher',
        ]);
    }

    public function test_admin_can_update_user(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($this->admin)->put(route('users.update', $teacher), [
            'name' => 'Updated Name',
            'email' => $teacher->email,
            'role' => 'librarian',
        ]);

        $response->assertRedirect(route('users.index'));
        $teacher->refresh();
        $this->assertEquals('Updated Name', $teacher->name);
        $this->assertEquals('librarian', $teacher->role);
    }

    public function test_admin_can_deactivate_user(): void
    {
        $teacher = User::factory()->teacher()->create(['is_active' => true]);

        $response = $this->actingAs($this->admin)->patch(route('users.toggle-active', $teacher));

        $response->assertRedirect();
        $teacher->refresh();
        $this->assertFalse($teacher->is_active);
    }

    public function test_admin_cannot_deactivate_self(): void
    {
        $response = $this->actingAs($this->admin)->patch(route('users.toggle-active', $this->admin));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->admin->refresh();
        $this->assertTrue($this->admin->is_active);
    }

    public function test_admin_can_reset_user_password(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($this->admin)->patch(route('users.reset-password', $teacher), [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    }

    public function test_user_creation_requires_email_unique(): void
    {
        $response = $this->actingAs($this->admin)->post(route('users.store'), [
            'name' => 'Duplicate',
            'email' => $this->librarian->email,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'teacher',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_teacher_cannot_access_user_management(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($teacher)->get(route('users.index'));

        $response->assertStatus(403);
    }
}
