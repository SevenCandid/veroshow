<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;

class SubscriptionService
{
    public function current(User $user): Subscription
    {
        $this->ensureDefaultPlans();
        return $user->subscriptions()->with('plan')->whereIn('status', ['active', 'grace'])->latest()->first()
            ?? $this->activateFreePlan($user);
    }

    private function ensureDefaultPlans(): void
    {
        foreach ([
            ['name' => 'Free', 'slug' => 'free', 'price_minor' => 0, 'catalogue_limit' => 1, 'product_limit' => 10, 'image_limit' => 6],
            ['name' => 'Starter', 'slug' => 'starter', 'price_minor' => 4900, 'catalogue_limit' => 5, 'product_limit' => 50, 'image_limit' => 10],
            ['name' => 'Pro', 'slug' => 'pro', 'price_minor' => 9900, 'catalogue_limit' => null, 'product_limit' => null, 'image_limit' => 20],
        ] as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], array_merge($plan, ['currency' => 'GHS', 'billing_interval' => 'monthly', 'is_active' => true]));
        }
    }

    public function activateFreePlan(User $user): Subscription
    {
        $plan = Plan::firstOrCreate(['slug' => 'free'], [
            'name' => 'Free', 'price_minor' => 0, 'currency' => 'GHS',
            'billing_interval' => 'monthly', 'catalogue_limit' => 1,
            'product_limit' => 10, 'image_limit' => 6, 'is_active' => true,
        ]);
        return $user->subscriptions()->create(['plan_id' => $plan->id, 'status' => 'active', 'starts_at' => now()]);
    }

    public function canCreateCatalogue(User $user): bool
    {
        $limit = $this->current($user)->plan->catalogue_limit;
        return $limit === null || $user->catalogues()->count() < $limit;
    }

    public function canCreateProduct(User $user, int $catalogueProductCount): bool
    {
        $limit = $this->current($user)->plan->product_limit;
        return $limit === null || $catalogueProductCount < $limit;
    }
}
