<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\GroupFund;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 12 members for the Kosh group
        $members = [
            ['name' => 'Raj Kumar', 'join_date' => '2024-01-15'],
            ['name' => 'Priya Sharma', 'join_date' => '2024-01-20'],
            ['name' => 'Amit Patel', 'join_date' => '2024-02-01'],
            ['name' => 'Neha Singh', 'join_date' => '2024-02-05'],
            ['name' => 'Vikram Gupta', 'join_date' => '2024-02-10'],
            ['name' => 'Anjali Verma', 'join_date' => '2024-03-01'],
            ['name' => 'Suresh Kumar', 'join_date' => '2024-03-05'],
            ['name' => 'Deepa Rao', 'join_date' => '2024-03-15'],
            ['name' => 'Arjun Nair', 'join_date' => '2024-04-01'],
            ['name' => 'Maya Desai', 'join_date' => '2024-04-10'],
            ['name' => 'Rohit Bhatt', 'join_date' => '2024-04-15'],
            ['name' => 'Sonia Kapoor', 'join_date' => '2024-04-20'],
        ];

        foreach ($members as $memberData) {
            Member::create([
                'name' => $memberData['name'],
                'join_date' => $memberData['join_date'],
                'status' => 'active',
            ]);
        }

        // Initialize group fund
        GroupFund::firstOrCreate([], ['balance' => 0]);
    }
}
