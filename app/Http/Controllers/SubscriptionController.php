<?php

namespace App\Http\Controllers;

use App\Services\SubscriptionService;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function show(SubscriptionService $subscriptions): View
    {
        $subscription = $subscriptions->current(auth()->user());
        return view('subscriptions.show', compact('subscription'));
    }
}
