<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Trainer;
use Illuminate\Database\Seeder;

class TrainerMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $trainers = Trainer::all();
        $members = Member::all();

        // Assign random members to trainers
        foreach ($trainers as $trainer) {
            // Each trainer gets 3-8 random members
            $randomMembers = $members->random(rand(3, min(8, $members->count())));
            $trainer->members()->attach($randomMembers->pluck('id'));
        }
    }
}

