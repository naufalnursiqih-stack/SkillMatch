<?php

namespace Database\Seeders;

use App\Models\Interest;
use Illuminate\Database\Seeder;

class InterestSeeder extends Seeder
{
    public function run(): void
    {
        $interests = [
            ['name' => 'Web Development', 'category' => 'Development'],
            ['name' => 'Mobile Development', 'category' => 'Development'],
            ['name' => 'Desktop Applications', 'category' => 'Development'],
            ['name' => 'Game Development', 'category' => 'Development'],
            ['name' => 'AI & Machine Learning', 'category' => 'Development'],
            ['name' => 'Data Science', 'category' => 'Development'],
            ['name' => 'DevOps', 'category' => 'Development'],
            ['name' => 'Cloud Computing', 'category' => 'Development'],
            ['name' => 'Blockchain', 'category' => 'Development'],
            ['name' => 'IoT', 'category' => 'Development'],
            ['name' => 'UI/UX Design', 'category' => 'Design'],
            ['name' => 'Graphic Design', 'category' => 'Design'],
            ['name' => 'Product Management', 'category' => 'Management'],
            ['name' => 'Project Management', 'category' => 'Management'],
        ];

        foreach ($interests as $interest) {
            Interest::create($interest);
        }
    }
}
