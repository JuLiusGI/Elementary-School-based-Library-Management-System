<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');

        $users = [
            ['name' => 'Admin User', 'email' => 'admin@school.edu.ph', 'role' => 'admin', 'employee_id' => 'HT-001', 'grade_level' => null],
            ['name' => 'Library Teacher', 'email' => 'librarian@school.edu.ph', 'role' => 'librarian', 'employee_id' => 'LIB-001', 'grade_level' => null],
            ['name' => 'Kinder Teacher', 'email' => 'kinder@school.edu.ph', 'role' => 'teacher', 'employee_id' => 'T-001', 'grade_level' => 'kinder'],
            ['name' => 'Grade 1 Teacher', 'email' => 'grade1@school.edu.ph', 'role' => 'teacher', 'employee_id' => 'T-002', 'grade_level' => 'grade_1'],
            ['name' => 'Grade 2 Teacher', 'email' => 'grade2@school.edu.ph', 'role' => 'teacher', 'employee_id' => 'T-003', 'grade_level' => 'grade_2'],
            ['name' => 'Grade 3 Teacher', 'email' => 'grade3@school.edu.ph', 'role' => 'teacher', 'employee_id' => 'T-004', 'grade_level' => 'grade_3'],
            ['name' => 'Grade 4 Teacher', 'email' => 'grade4@school.edu.ph', 'role' => 'teacher', 'employee_id' => 'T-005', 'grade_level' => 'grade_4'],
            ['name' => 'Grade 5 Teacher', 'email' => 'grade5@school.edu.ph', 'role' => 'teacher', 'employee_id' => 'T-006', 'grade_level' => 'grade_5'],
            ['name' => 'Grade 6 Teacher', 'email' => 'grade6@school.edu.ph', 'role' => 'teacher', 'employee_id' => 'T-007', 'grade_level' => 'grade_6'],
        ];

        foreach ($users as $user) {
            User::create(array_merge($user, ['password' => $password]));
        }
    }
}
