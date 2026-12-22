<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateBusinessProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\View\View;

class BusinessProfileController extends Controller
{
    use AuthorizesRequests;

    public function edit(): View
    {
        $profile = auth()->user()->businessProfiles()->firstOrCreate([], ['business_name' => auth()->user()->name . "'s Business"]);
        $this->authorize('view', $profile);
        return view('business-profile.edit', compact('profile'));
    }

    public function update(UpdateBusinessProfileRequest $request): RedirectResponse
    {
        $profile = auth()->user()->businessProfiles()->firstOrCreate([], ['business_name' => auth()->user()->name . "'s Business"]);
        $this->authorize('update', $profile);
        $profile->update($request->validated());
        return back()->with('status', 'business-profile-updated');
    }
}
