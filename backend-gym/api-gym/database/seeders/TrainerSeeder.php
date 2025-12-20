<?php

namespace Database\Seeders;

use App\Models\Trainer;
use Illuminate\Database\Seeder;

class TrainerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trainers = [
            ['name' => 'Sarah Williams', 'email' => 'sarah@gym.com', 'phone' => '+1234567890', 'specialization' => 'Yoga & Pilates', 'experience_years' => 8, 'rating' => 4.9, 'salary' => 5000],
            ['name' => 'Mike Johnson', 'email' => 'mike@gym.com', 'phone' => '+1234567891', 'specialization' => 'HIIT & Boxing', 'experience_years' => 6, 'rating' => 4.8, 'salary' => 4500],
            ['name' => 'David Brown', 'email' => 'david@gym.com', 'phone' => '+1234567892', 'specialization' => 'Strength Training', 'experience_years' => 10, 'rating' => 4.9, 'salary' => 5500],
            ['name' => 'Emma Wilson', 'email' => 'emma@gym.com', 'phone' => '+1234567893', 'specialization' => 'Cardio & Fitness', 'experience_years' => 5, 'rating' => 4.7, 'salary' => 4000],
            ['name' => 'Chris Martinez', 'email' => 'chris@gym.com', 'phone' => '+1234567894', 'specialization' => 'CrossFit', 'experience_years' => 7, 'rating' => 4.8, 'salary' => 4800],
            ['name' => 'Jessica Lee', 'email' => 'jessica@gym.com', 'phone' => '+1234567895', 'specialization' => 'Dance Fitness', 'experience_years' => 4, 'rating' => 4.6, 'salary' => 3800],
            ['name' => 'Alex Thompson', 'email' => 'alex@gym.com', 'phone' => '+1234567896', 'specialization' => 'Bodybuilding', 'experience_years' => 9, 'rating' => 4.9, 'salary' => 5200],
            ['name' => 'Maria Garcia', 'email' => 'maria@gym.com', 'phone' => '+1234567897', 'specialization' => 'Zumba & Aerobics', 'experience_years' => 5, 'rating' => 4.7, 'salary' => 4200],
            ['name' => 'Ryan Cooper', 'email' => 'ryan@gym.com', 'phone' => '+1234567898', 'specialization' => 'Martial Arts', 'experience_years' => 8, 'rating' => 4.8, 'salary' => 4900],
            ['name' => 'Sophia Anderson', 'email' => 'sophia@gym.com', 'phone' => '+1234567899', 'specialization' => 'Pilates & Stretching', 'experience_years' => 6, 'rating' => 4.7, 'salary' => 4300],
            ['name' => 'Kevin Davis', 'email' => 'kevin@gym.com', 'phone' => '+1234567900', 'specialization' => 'Powerlifting', 'experience_years' => 7, 'rating' => 4.8, 'salary' => 4700],
            ['name' => 'Amanda Taylor', 'email' => 'amanda@gym.com', 'phone' => '+1234567901', 'specialization' => 'Functional Training', 'experience_years' => 5, 'rating' => 4.6, 'salary' => 4100],
        ];

        foreach ($trainers as $trainerData) {
            Trainer::create($trainerData);
        }
    }
}
