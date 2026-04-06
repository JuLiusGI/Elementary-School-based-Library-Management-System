<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();

        // Seed all required settings
        $settings = [
            ['key' => 'school_name', 'value' => 'Test Elementary School', 'type' => 'string'],
            ['key' => 'school_id', 'value' => '100000', 'type' => 'string'],
            ['key' => 'school_address', 'value' => '', 'type' => 'string'],
            ['key' => 'student_loan_days', 'value' => '3', 'type' => 'integer'],
            ['key' => 'student_renewal_limit', 'value' => '1', 'type' => 'integer'],
            ['key' => 'teacher_loan_days', 'value' => '7', 'type' => 'integer'],
            ['key' => 'teacher_renewal_limit', 'value' => '2', 'type' => 'integer'],
            ['key' => 'classroom_loan_days', 'value' => '30', 'type' => 'integer'],
            ['key' => 'student_max_books', 'value' => '1', 'type' => 'integer'],
            ['key' => 'teacher_max_books', 'value' => '3', 'type' => 'integer'],
            ['key' => 'classroom_max_books', 'value' => '10', 'type' => 'integer'],
            ['key' => 'fine_per_day', 'value' => '5.00', 'type' => 'decimal'],
            ['key' => 'fine_enabled', 'value' => 'true', 'type' => 'boolean'],
            ['key' => 'block_on_overdue', 'value' => 'true', 'type' => 'boolean'],
            ['key' => 'reservation_enabled', 'value' => 'true', 'type' => 'boolean'],
            ['key' => 'reservation_hold_days', 'value' => '2', 'type' => 'integer'],
            ['key' => 'accession_prefix', 'value' => '2026', 'type' => 'string'],
            ['key' => 'accession_last_number', 'value' => '0', 'type' => 'integer'],
        ];

        foreach ($settings as $s) {
            Setting::create($s);
        }
    }

    public function test_admin_can_view_settings(): void
    {
        $response = $this->actingAs($this->admin)->get(route('settings.index'));

        $response->assertStatus(200);
        $response->assertSee('System Settings');
    }

    public function test_admin_can_update_settings(): void
    {
        $response = $this->actingAs($this->admin)->put(route('settings.update'), [
            'school_name' => 'Updated School Name',
            'school_id' => '999999',
            'student_loan_days' => 5,
            'student_renewal_limit' => 2,
            'teacher_loan_days' => 14,
            'teacher_renewal_limit' => 3,
            'classroom_loan_days' => 60,
            'student_max_books' => 2,
            'teacher_max_books' => 5,
            'classroom_max_books' => 20,
            'fine_per_day' => 10.00,
            'fine_enabled' => 1,
            'block_on_overdue' => 1,
            'reservation_enabled' => 1,
            'reservation_hold_days' => 3,
            'accession_prefix' => '2027',
        ]);

        $response->assertRedirect(route('settings.index'));
        $response->assertSessionHas('success');

        $this->assertEquals(5, Setting::get('student_loan_days'));
        $this->assertEquals(14, Setting::get('teacher_loan_days'));
        $this->assertEquals(10.00, Setting::get('fine_per_day'));
        $this->assertEquals('Updated School Name', Setting::get('school_name'));
    }

    public function test_librarian_cannot_access_settings(): void
    {
        $librarian = User::factory()->librarian()->create();

        $response = $this->actingAs($librarian)->get(route('settings.index'));

        $response->assertStatus(403);
    }

    public function test_setting_model_get_returns_typed_values(): void
    {
        $this->assertIsInt(Setting::get('student_loan_days'));
        $this->assertIsFloat(Setting::get('fine_per_day'));
        $this->assertIsBool(Setting::get('fine_enabled'));
        $this->assertIsString(Setting::get('school_name'));
    }

    public function test_setting_model_get_returns_default_for_missing_key(): void
    {
        $this->assertEquals('fallback', Setting::get('nonexistent_key', 'fallback'));
    }

    public function test_boolean_settings_toggled_off(): void
    {
        $response = $this->actingAs($this->admin)->put(route('settings.update'), [
            'school_name' => 'Test School',
            'school_id' => '100000',
            'student_loan_days' => 3,
            'student_renewal_limit' => 1,
            'teacher_loan_days' => 7,
            'teacher_renewal_limit' => 2,
            'classroom_loan_days' => 30,
            'student_max_books' => 1,
            'teacher_max_books' => 3,
            'classroom_max_books' => 10,
            'fine_per_day' => 5.00,
            // fine_enabled, block_on_overdue, reservation_enabled NOT submitted = unchecked
            'reservation_hold_days' => 2,
            'accession_prefix' => '2026',
        ]);

        $response->assertRedirect();
        $this->assertFalse(Setting::get('fine_enabled'));
        $this->assertFalse(Setting::get('block_on_overdue'));
        $this->assertFalse(Setting::get('reservation_enabled'));
    }
}
