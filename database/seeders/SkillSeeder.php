<?php

namespace Database\Seeders;

use App\Models\Skill;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            // Frontend
            ['name' => 'HTML', 'category' => 'Frontend', 'description' => 'Hypertext Markup Language'],
            ['name' => 'CSS', 'category' => 'Frontend', 'description' => 'Cascading Style Sheets'],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'description' => 'Programming language for web'],
            ['name' => 'React', 'category' => 'Frontend', 'description' => 'JavaScript library for UI'],
            ['name' => 'Vue.js', 'category' => 'Frontend', 'description' => 'Progressive JavaScript framework'],
            ['name' => 'Angular', 'category' => 'Frontend', 'description' => 'TypeScript-based framework'],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'description' => 'Utility-first CSS framework'],
            ['name' => 'Bootstrap', 'category' => 'Frontend', 'description' => 'CSS framework'],

            // Backend
            ['name' => 'PHP', 'category' => 'Backend', 'description' => 'Server-side scripting language'],
            ['name' => 'Laravel', 'category' => 'Backend', 'description' => 'PHP framework'],
            ['name' => 'Node.js', 'category' => 'Backend', 'description' => 'JavaScript runtime'],
            ['name' => 'Express.js', 'category' => 'Backend', 'description' => 'Node.js framework'],
            ['name' => 'Python', 'category' => 'Backend', 'description' => 'Programming language'],
            ['name' => 'Django', 'category' => 'Backend', 'description' => 'Python web framework'],
            ['name' => 'Flask', 'category' => 'Backend', 'description' => 'Python micro framework'],
            ['name' => 'Java', 'category' => 'Backend', 'description' => 'Programming language'],
            ['name' => 'Spring Boot', 'category' => 'Backend', 'description' => 'Java framework'],

            // Database
            ['name' => 'MySQL', 'category' => 'Database', 'description' => 'Relational database'],
            ['name' => 'PostgreSQL', 'category' => 'Database', 'description' => 'Advanced relational database'],
            ['name' => 'MongoDB', 'category' => 'Database', 'description' => 'NoSQL database'],
            ['name' => 'Redis', 'category' => 'Database', 'description' => 'In-memory data store'],
            ['name' => 'Firebase', 'category' => 'Database', 'description' => 'Cloud database platform'],

            // Mobile
            ['name' => 'Flutter', 'category' => 'Mobile', 'description' => 'Cross-platform mobile framework'],
            ['name' => 'React Native', 'category' => 'Mobile', 'description' => 'Mobile framework by Facebook'],
            ['name' => 'Android', 'category' => 'Mobile', 'description' => 'Android app development'],
            ['name' => 'iOS', 'category' => 'Mobile', 'description' => 'iOS app development'],
            ['name' => 'Kotlin', 'category' => 'Mobile', 'description' => 'Android programming language'],
            ['name' => 'Swift', 'category' => 'Mobile', 'description' => 'iOS programming language'],

            // Design
            ['name' => 'UI Design', 'category' => 'Design', 'description' => 'User Interface design'],
            ['name' => 'UX Design', 'category' => 'Design', 'description' => 'User Experience design'],
            ['name' => 'Figma', 'category' => 'Design', 'description' => 'Design tool'],
            ['name' => 'Adobe XD', 'category' => 'Design', 'description' => 'Design and prototyping tool'],
            ['name' => 'Photoshop', 'category' => 'Design', 'description' => 'Image editing software'],
            ['name' => 'Illustrator', 'category' => 'Design', 'description' => 'Vector graphics software'],

            // DevOps
            ['name' => 'Git', 'category' => 'DevOps', 'description' => 'Version control system'],
            ['name' => 'Docker', 'category' => 'DevOps', 'description' => 'Containerization platform'],
            ['name' => 'AWS', 'category' => 'DevOps', 'description' => 'Amazon Web Services'],
            ['name' => 'CI/CD', 'category' => 'DevOps', 'description' => 'Continuous Integration/Deployment'],

            // Data Science
            ['name' => 'Machine Learning', 'category' => 'Data Science', 'description' => 'AI and ML'],
            ['name' => 'Data Analysis', 'category' => 'Data Science', 'description' => 'Analyzing data'],
            ['name' => 'TensorFlow', 'category' => 'Data Science', 'description' => 'ML framework'],
            ['name' => 'Pandas', 'category' => 'Data Science', 'description' => 'Data manipulation library'],

            // Other
            ['name' => 'Project Management', 'category' => 'Other', 'description' => 'Managing projects'],
            ['name' => 'Agile/Scrum', 'category' => 'Other', 'description' => 'Project methodology'],
            ['name' => 'Technical Writing', 'category' => 'Other', 'description' => 'Documentation'],
            ['name' => 'Testing/QA', 'category' => 'Other', 'description' => 'Quality assurance'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }
    }
}
