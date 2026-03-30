<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'name' => 'First Step',
                'description' => 'Joined your first project',
                'icon' => 'fa-flag-checkered',
                'criteria' => 'first_project'
            ],
            [
                'name' => 'Team Player',
                'description' => 'Joined 5 projects',
                'icon' => 'fa-users',
                'criteria' => 'join_5_projects'
            ],
            [
                'name' => 'Project Master',
                'description' => 'Completed 10 projects',
                'icon' => 'fa-trophy',
                'criteria' => 'complete_10_projects'
            ],
            [
                'name' => '5 Star Member',
                'description' => 'Maintained 5.0 average rating',
                'icon' => 'fa-star',
                'criteria' => 'perfect_rating'
            ],
            [
                'name' => 'Task Champion',
                'description' => 'Completed 50 tasks',
                'icon' => 'fa-check-circle',
                'criteria' => 'complete_50_tasks'
            ],
            [
                'name' => 'Communicator',
                'description' => 'Sent 100 chat messages',
                'icon' => 'fa-comments',
                'criteria' => 'send_100_messages'
            ],
        ];

        foreach ($badges as $badge) {
            Badge::create($badge);
        }
    }
}
