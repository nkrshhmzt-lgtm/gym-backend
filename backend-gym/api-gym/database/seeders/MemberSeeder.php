<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            ['name' => 'Ahmed Hassan', 'email' => 'ahmed@example.com', 'phone' => '+1234567890', 'age' => 28, 'weight' => 75.5],
            ['name' => 'Sarah Johnson', 'email' => 'sarah@example.com', 'phone' => '+1234567891', 'age' => 25, 'weight' => 60.0],
            ['name' => 'Michael Brown', 'email' => 'michael@example.com', 'phone' => '+1234567892', 'age' => 32, 'weight' => 85.0],
            ['name' => 'Emily Davis', 'email' => 'emily@example.com', 'phone' => '+1234567893', 'age' => 29, 'weight' => 65.5],
            ['name' => 'David Wilson', 'email' => 'david@example.com', 'phone' => '+1234567894', 'age' => 35, 'weight' => 90.0],
            ['name' => 'Lisa Anderson', 'email' => 'lisa@example.com', 'phone' => '+1234567895', 'age' => 27, 'weight' => 58.0],
            ['name' => 'James Taylor', 'email' => 'james@example.com', 'phone' => '+1234567896', 'age' => 30, 'weight' => 80.0],
            ['name' => 'Emma Martinez', 'email' => 'emma@example.com', 'phone' => '+1234567897', 'age' => 26, 'weight' => 62.0],
            ['name' => 'Robert Garcia', 'email' => 'robert@example.com', 'phone' => '+1234567898', 'age' => 33, 'weight' => 88.0],
            ['name' => 'Olivia White', 'email' => 'olivia@example.com', 'phone' => '+1234567899', 'age' => 24, 'weight' => 55.0],
            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '+1234567900', 'age' => 31, 'weight' => 82.0],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone' => '+1234567901', 'age' => 28, 'weight' => 63.0],
            ['name' => 'Mike Johnson', 'email' => 'mike@example.com', 'phone' => '+1234567902', 'age' => 29, 'weight' => 77.0],
            ['name' => 'Sarah Williams', 'email' => 'sarahw@example.com', 'phone' => '+1234567903', 'age' => 26, 'weight' => 59.0],
            ['name' => 'David Brown', 'email' => 'davidb@example.com', 'phone' => '+1234567904', 'age' => 34, 'weight' => 91.0],
        ];

        foreach ($members as $index => $memberData) {
            $memberId = 'M' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
            $qrCode = 'QR-' . Str::random(10);

            Member::create([
                'member_id' => $memberId,
                'name' => $memberData['name'],
                'email' => $memberData['email'],
                'phone' => $memberData['phone'],
                'age' => $memberData['age'],
                'weight' => $memberData['weight'],
                'qr_code' => $qrCode,
            ]);
        }
    }
}
