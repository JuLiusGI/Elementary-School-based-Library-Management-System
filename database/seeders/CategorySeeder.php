<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $gradeLevels = [
            ['name' => 'Kindergarten', 'code' => 'kinder', 'display_order' => 1],
            ['name' => 'Grade 1', 'code' => 'grade_1', 'display_order' => 2],
            ['name' => 'Grade 2', 'code' => 'grade_2', 'display_order' => 3],
            ['name' => 'Grade 3', 'code' => 'grade_3', 'display_order' => 4],
            ['name' => 'Grade 4', 'code' => 'grade_4', 'display_order' => 5],
            ['name' => 'Grade 5', 'code' => 'grade_5', 'display_order' => 6],
            ['name' => 'Grade 6', 'code' => 'grade_6', 'display_order' => 7],
            ['name' => 'All Levels', 'code' => 'all', 'display_order' => 8],
        ];

        foreach ($gradeLevels as $level) {
            Category::create(array_merge($level, ['type' => 'grade_level']));
        }

        $subjects = [
            ['name' => 'Reading & Literacy', 'code' => 'reading', 'display_order' => 1],
            ['name' => 'Language / English', 'code' => 'english', 'display_order' => 2],
            ['name' => 'Filipino', 'code' => 'filipino', 'display_order' => 3],
            ['name' => 'Mathematics', 'code' => 'math', 'display_order' => 4],
            ['name' => 'Science', 'code' => 'science', 'display_order' => 5],
            ['name' => 'Araling Panlipunan', 'code' => 'ap', 'display_order' => 6],
            ['name' => 'MAPEH', 'code' => 'mapeh', 'display_order' => 7],
            ['name' => 'EPP', 'code' => 'epp', 'display_order' => 8],
            ['name' => 'GMRC / EsP', 'code' => 'gmrc', 'display_order' => 9],
            ['name' => 'General Fiction', 'code' => 'fiction', 'display_order' => 10],
            ['name' => 'General Reference', 'code' => 'reference', 'display_order' => 11],
        ];

        foreach ($subjects as $subject) {
            Category::create(array_merge($subject, ['type' => 'subject']));
        }
    }
}
