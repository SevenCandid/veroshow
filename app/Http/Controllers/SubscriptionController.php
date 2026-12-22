<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use App\Models\Plan;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function show(SubscriptionService $subscriptions): View
    {
        $subscription = $subscriptions->current(auth()->user());
        $plans = Plan::where('is_active', true)->orderBy('price_minor')->get();
        return view('subscriptions.show', compact('subscription', 'plans'));
    }
}
