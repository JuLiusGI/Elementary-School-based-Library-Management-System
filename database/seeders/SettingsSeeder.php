<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'school_name', 'value' => 'My Elementary School', 'type' => 'string', 'description' => 'Name of the school'],
            ['key' => 'school_id', 'value' => '', 'type' => 'string', 'description' => 'School ID number'],
            ['key' => 'school_address', 'value' => '', 'type' => 'string', 'description' => 'School address (shown on printed documents)'],

            // Loan periods
            ['key' => 'student_loan_days', 'value' => '3', 'type' => 'integer', 'description' => 'Loan period for students in days'],
            ['key' => 'student_renewal_limit', 'value' => '1', 'type' => 'integer', 'description' => 'Max renewals for students'],
            ['key' => 'teacher_loan_days', 'value' => '7', 'type' => 'integer', 'description' => 'Loan period for teachers in days'],
            ['key' => 'teacher_renewal_limit', 'value' => '2', 'type' => 'integer', 'description' => 'Max renewals for teachers'],
            ['key' => 'classroom_loan_days', 'value' => '30', 'type' => 'integer', 'description' => 'Loan period for classroom loans in days'],

            // Borrowing limits
            ['key' => 'student_max_books', 'value' => '1', 'type' => 'integer', 'description' => 'Maximum books a student can borrow'],
            ['key' => 'teacher_max_books', 'value' => '3', 'type' => 'integer', 'description' => 'Maximum books a teacher can borrow personally'],
            ['key' => 'classroom_max_books', 'value' => '10', 'type' => 'integer', 'description' => 'Maximum books for classroom loan'],

            // Fines
            ['key' => 'fine_per_day', 'value' => '5.00', 'type' => 'decimal', 'description' => 'Fine amount per day overdue in PHP'],
            ['key' => 'fine_enabled', 'value' => 'true', 'type' => 'boolean', 'description' => 'Enable fine calculation'],
            ['key' => 'block_on_overdue', 'value' => 'true', 'type' => 'boolean', 'description' => 'Block borrowing when has overdue books'],

            // Reservations
            ['key' => 'reservation_enabled', 'value' => 'true', 'type' => 'boolean', 'description' => 'Enable book reservations'],
            ['key' => 'reservation_hold_days', 'value' => '2', 'type' => 'integer', 'description' => 'Days to hold reserved book after available'],

            // Accession
            ['key' => 'accession_prefix', 'value' => '2026', 'type' => 'string', 'description' => 'Current year prefix for accession numbers'],
            ['key' => 'accession_last_number', 'value' => '0', 'type' => 'integer', 'description' => 'Last accession number used'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
