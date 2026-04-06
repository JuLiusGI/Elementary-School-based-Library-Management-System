<?php

namespace Database\Seeders;

use App\Models\Donor;
use Illuminate\Database\Seeder;

class DonorSeeder extends Seeder
{
    public function run(): void
    {
        Donor::create([
            'name' => 'Department of Education',
            'type' => 'deped',
            'notes' => 'DepEd-issued textbooks and learning materials',
        ]);
    }
}
