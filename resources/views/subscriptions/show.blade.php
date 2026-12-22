<x-app-layout>
    <x-slot name="title">Subscription</x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-100">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-indigo-600">Current plan</p>
                        <h2 class="mt-1 text-2xl font-bold text-gray-900">{{ $subscription->plan->name }}</h2>
                        <p class="mt-1 text-sm text-gray-500">{{ ucfirst($subscription->status) }} · {{ ucfirst($subscription->plan->billing_interval) }} billing</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700">Active</span>
                </div>
                <div class="mt-6 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-lg bg-gray-50 p-4"><p class="text-sm text-gray-500">Catalogues</p><p class="mt-1 text-lg font-bold">{{ $subscription->plan->catalogue_limit ?? 'Unlimited' }}</p></div>
                    <div class="rounded-lg bg-gray-50 p-4"><p class="text-sm text-gray-500">Products per catalogue</p><p class="mt-1 text-lg font-bold">{{ $subscription->plan->product_limit ?? 'Unlimited' }}</p></div>
                    <div class="rounded-lg bg-gray-50 p-4"><p class="text-sm text-gray-500">Images per product</p><p class="mt-1 text-lg font-bold">{{ $subscription->plan->image_limit }}</p></div>
                </div>
                @if($subscription->plan->price_minor === 0)
                    <p class="mt-6 rounded-lg border border-indigo-100 bg-indigo-50 p-4 text-sm text-indigo-800">You are currently using the Free plan. Upgrade options will be available when payments are enabled.</p>
                @endif
            </div>
            <div>
                <div class="mb-3"><h3 class="text-xl font-bold text-gray-900">Available plans</h3><p class="text-sm text-gray-500">Choose the plan that fits your business. Paid upgrades will be enabled with Paystack.</p></div>
                <div class="grid gap-4 md:grid-cols-3">
                    @foreach($plans as $plan)
                        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 {{ $subscription->plan_id === $plan->id ? 'ring-indigo-500' : 'ring-gray-100' }}">
                            <div class="flex items-start justify-between gap-2"><h4 class="text-lg font-bold text-gray-900">{{ $plan->name }}</h4>@if($subscription->plan_id === $plan->id)<span class="rounded-full bg-indigo-50 px-2 py-1 text-xs font-semibold text-indigo-700">Current</span>@endif</div>
                            <p class="mt-2 text-2xl font-black text-gray-900">{{ $plan->price_minor === 0 ? 'Free' : 'GHS '.number_format($plan->price_minor / 100, 2) }}<span class="text-sm font-normal text-gray-500">{{ $plan->price_minor === 0 ? '' : ' / month' }}</span></p>
                            <ul class="mt-4 space-y-2 text-sm text-gray-600"><li>✓ {{ $plan->catalogue_limit ?? 'Unlimited' }} catalogues</li><li>✓ {{ $plan->product_limit ?? 'Unlimited' }} products per catalogue</li><li>✓ {{ $plan->image_limit }} images per product</li></ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
