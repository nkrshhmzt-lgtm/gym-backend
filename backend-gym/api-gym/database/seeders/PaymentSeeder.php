<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Trainer;
use App\Models\Payment;
use App\Models\Membership;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membership payments
        $memberships = Membership::all();
        foreach ($memberships as $membership) {
            Payment::create([
                'member_id' => $membership->member_id,
                'trainer_id' => null,
                'amount' => $membership->price,
                'payment_date' => $membership->start_date,
                'type' => 'membership',
                'notes' => 'Membership payment for ' . $membership->plan_type . ' plan',
            ]);
        }

        // Training payments (some members pay trainers)
        $trainers = Trainer::all();
        $members = Member::all();

        for ($i = 0; $i < 30; $i++) {
            $trainer = $trainers->random();
            $member = $members->random();
            $amount = rand(100, 500);

            Payment::create([
                'member_id' => $member->id,
                'trainer_id' => $trainer->id,
                'amount' => $amount,
                'payment_date' => Carbon::now()->subDays(rand(1, 90)),
                'type' => 'training',
                'notes' => 'Training session payment',
            ]);
        }
    }
}
