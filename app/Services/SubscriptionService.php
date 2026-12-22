<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;

class SubscriptionService
{
    public function current(User $user): Subscription
    {
        return $user->subscriptions()->with('plan')->whereIn('status', ['active', 'grace'])->latest()->first()
            ?? $this->activateFreePlan($user);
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
