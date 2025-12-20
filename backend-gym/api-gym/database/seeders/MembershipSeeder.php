<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Membership;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MembershipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = Member::all();
        $planTypes = ['Basic', 'Standard', 'Premium'];
        $planPrices = ['Basic' => 500, 'Standard' => 800, 'Premium' => 1200];

        foreach ($members as $index => $member) {
            // Some members have active memberships, some expired, some near expiry
            $planType = $planTypes[array_rand($planTypes)];
            $price = $planPrices[$planType];

            if ($index < 8) {
                // Active memberships
                $startDate = Carbon::now()->subMonths(rand(1, 6));
                $endDate = Carbon::now()->addMonths(rand(1, 12));
                $status = 'active';
            } elseif ($index < 12) {
                // Near expiry (within 30 days)
                $startDate = Carbon::now()->subMonths(11);
                $endDate = Carbon::now()->addDays(rand(7, 30));
                $status = 'active';
            } else {
                // Expired memberships
                $startDate = Carbon::now()->subMonths(rand(12, 18));
                $endDate = Carbon::now()->subDays(rand(1, 60));
                $status = 'expired';
            }

            Membership::create([
                'member_id' => $member->id,
                'plan_type' => $planType,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'price' => $price,
                'status' => $status,
            ]);
        }
    }
}
