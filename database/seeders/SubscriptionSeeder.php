<?php

namespace Database\Seeders;

use App\Models\Subscription;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Subscription::insert([
            ['name' => '1 Month', 'price' => 7000, 'duration_days' => 30],
            ['name' => '1 Year', 'price' => 70000, 'duration_days' => 365],
            ['name' => 'Lifetime', 'price' => 180000, 'duration_days' => 9999],
        ]);
    }
}
