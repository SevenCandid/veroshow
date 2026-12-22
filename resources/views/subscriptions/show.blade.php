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
        </div>
    </div>
</x-app-layout>
