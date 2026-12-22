<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Free', 'slug' => 'free', 'price_minor' => 0, 'catalogue_limit' => 1, 'product_limit' => 10, 'image_limit' => 6],
            ['name' => 'Starter', 'slug' => 'starter', 'price_minor' => 4900, 'catalogue_limit' => 5, 'product_limit' => 50, 'image_limit' => 10],
            ['name' => 'Pro', 'slug' => 'pro', 'price_minor' => 9900, 'catalogue_limit' => null, 'product_limit' => null, 'image_limit' => 20],
        ] as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], array_merge($plan, ['currency' => 'GHS', 'billing_interval' => 'monthly', 'is_active' => true]));
        }

        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
