<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\CheckIn;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class CheckInSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = Member::all();

        // Create check-ins for the last 7 days
        for ($day = 0; $day < 7; $day++) {
            $date = Carbon::now()->subDays($day);
            
            // Random number of check-ins per day (5-15)
            $checkInsCount = rand(5, 15);
            
            for ($i = 0; $i < $checkInsCount; $i++) {
                $member = $members->random();
                $activeMembership = $member->memberships()
                    ->where('status', 'active')
                    ->where('end_date', '>=', $date)
                    ->latest()
                    ->first();
                
                // Check if membership is active
                $status = 'success';
                if (!$activeMembership || $activeMembership->end_date < $date) {
                    $status = 'expired';
                }

                // Random time during the day (6 AM to 10 PM)
                $hour = rand(6, 22);
                $minute = rand(0, 59);
                $checkInTime = $date->copy()->setTime($hour, $minute);

                CheckIn::create([
                    'member_id' => $member->id,
                    'check_in_time' => $checkInTime,
                    'status' => $status,
                ]);
            }
        }
    }
}
