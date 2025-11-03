<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Plan::create(
            [
                'name' => 'Free Plan',
                'price' => 0,
                'duration' => 'Lifetime',
                'max_users' => 5,
                'max_customers' => 5,
                'max_vendors' => 5,
                'storage_limit' => 20,
                'enable_chatgpt' => 'on',
                // 'image' => 'plans/free_plan.png',
            ]
        );
    }
}
