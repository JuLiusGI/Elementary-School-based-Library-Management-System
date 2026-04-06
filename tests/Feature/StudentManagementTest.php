<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $librarian;

    protected function setUp(): void
    {
        parent::setUp();
        $this->librarian = User::factory()->librarian()->create();
    }

    public function test_librarian_can_view_students_list(): void
    {
        $response = $this->actingAs($this->librarian)->get(route('students.index'));

        $response->assertStatus(200);
    }

    public function test_librarian_can_create_student(): void
    {
        $response = $this->actingAs($this->librarian)->post(route('students.store'), [
            'lrn' => '123456789012',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'grade_level' => 'grade_3',
            'section' => 'Rose',
            'guardian_name' => 'Maria Dela Cruz',
            'guardian_contact' => '09171234567',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('students', ['lrn' => '123456789012', 'first_name' => 'Juan']);
    }

    public function test_student_lrn_must_be_unique(): void
    {
        Student::create([
            'lrn' => '123456789012',
            'first_name' => 'Existing',
            'last_name' => 'Student',
            'grade_level' => 'grade_1',
            'section' => 'A',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->librarian)->post(route('students.store'), [
            'lrn' => '123456789012',
            'first_name' => 'Duplicate',
            'last_name' => 'LRN',
            'grade_level' => 'grade_2',
            'section' => 'B',
        ]);

        $response->assertSessionHasErrors('lrn');
    }

    public function test_librarian_can_update_student(): void
    {
        $student = Student::create([
            'lrn' => '123456789012',
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'grade_level' => 'grade_3',
            'section' => 'Rose',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->librarian)->put(route('students.update', $student), [
            'lrn' => '123456789012',
            'first_name' => 'Juan Updated',
            'last_name' => 'Dela Cruz',
            'grade_level' => 'grade_4',
            'section' => 'Lily',
        ]);

        $response->assertRedirect();
        $student->refresh();
        $this->assertEquals('Juan Updated', $student->first_name);
        $this->assertEquals('grade_4', $student->grade_level);
    }

    public function test_teacher_cannot_manage_students(): void
    {
        $teacher = User::factory()->teacher()->create();

        $response = $this->actingAs($teacher)->get(route('students.index'));

        $response->assertStatus(403);
    }

    public function test_student_full_name_accessor(): void
    {
        $student = Student::create([
            'lrn' => '123456789012',
            'first_name' => 'Juan',
            'middle_name' => 'Pedro',
            'last_name' => 'Dela Cruz',
            'suffix' => 'Jr.',
            'grade_level' => 'grade_3',
            'section' => 'Rose',
            'is_active' => true,
        ]);

        $this->assertEquals('Juan P. Dela Cruz Jr.', $student->full_name);
    }
}
