<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-4">
                    <h3 class="text-lg font-semibold">Welcome to VeroShow</h3>
                    <p class="text-gray-600">Set up your business profile before creating your first menu or catalogue.</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('business-profile.edit') }}" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Manage business profile</a>
                        <a href="{{ route('catalogues.index') }}" class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">My menus & catalogues</a>
                        <a href="{{ route('catalogues.create') }}" class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Create menu or catalogue</a>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">My products</a>
                    </div>
                    @isset($subscription)
                        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-indigo-100 bg-indigo-50 px-4 py-3">
                            <div><p class="text-xs font-semibold uppercase tracking-wide text-indigo-600">Current plan</p><p class="font-semibold text-gray-900">{{ $subscription->plan->name }} <span class="font-normal text-gray-600">· {{ $subscription->plan->catalogue_limit ?? 'Unlimited' }} catalogues · {{ $subscription->plan->product_limit ?? 'Unlimited' }} products per catalogue</span></p></div>
                            <a href="{{ route('subscription.show') }}" class="text-sm font-semibold text-indigo-700 hover:underline">Manage subscription →</a>
                        </div>
                    @endisset
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
