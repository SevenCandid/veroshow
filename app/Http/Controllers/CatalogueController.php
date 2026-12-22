<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCatalogueRequest;
use App\Http\Requests\UpdateCatalogueRequest;
use App\Models\Catalogue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Services\SubscriptionService;

class CatalogueController extends Controller
{
    public function index(): View { return view('catalogues.index', ['catalogues' => auth()->user()->catalogues()->latest()->get()]); }
    public function create(): View { return view('catalogues.create', ['profiles' => auth()->user()->businessProfiles()->get()]); }
    public function store(StoreCatalogueRequest $request): RedirectResponse
    {
        $data = $request->validated(); $data['type'] = $data['type'] ?? 'catalogue';
        abort_unless(auth()->user()->businessProfiles()->whereKey($data['business_profile_id'])->exists(), 403);
        if (!(new SubscriptionService)->canCreateCatalogue(auth()->user())) return back()->withErrors(['name' => 'Your current plan has reached its catalogue limit.']);
        $data['user_id'] = auth()->id(); $data['slug'] = $this->uniqueSlug($data['name']);
        $catalogue = Catalogue::create($data);
        return redirect()->route('catalogues.edit', $catalogue);
    }
    public function edit(Catalogue $catalogue): View { $this->authorize('update', $catalogue); return view('catalogues.edit', compact('catalogue')); }
    public function update(UpdateCatalogueRequest $request, Catalogue $catalogue): RedirectResponse { $this->authorize('update', $catalogue); $catalogue->update($request->validated()); return back()->with('status', 'catalogue-updated'); }
    public function destroy(Catalogue $catalogue): RedirectResponse { $this->authorize('delete', $catalogue); $catalogue->delete(); return redirect()->route('catalogues.index'); }
    public function publish(Catalogue $catalogue): RedirectResponse { $this->authorize('update', $catalogue); $catalogue->update(['publication_status' => 'published', 'published_at' => now()]); return back(); }
    public function unpublish(Catalogue $catalogue): RedirectResponse { $this->authorize('update', $catalogue); $catalogue->update(['publication_status' => 'draft', 'published_at' => null]); return back(); }
    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'catalogue'; $slug = $base; $i = 2;
        while (Catalogue::where('slug', $slug)->exists()) $slug = $base.'-'.$i++;
        return $slug;
    }
}
