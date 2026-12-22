<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Business profile</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('status') === 'business-profile-updated')
                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm text-green-700">Business profile updated.</div>
            @endif

            <form method="POST" action="{{ route('business-profile.update') }}" class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @method('PATCH')

                <div>
                    <x-input-label for="business_name" value="Business name" />
                    <x-text-input id="business_name" name="business_name" type="text" class="mt-1 block w-full" :value="old('business_name', $profile->business_name)" required autofocus />
                    <x-input-error :messages="$errors->get('business_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="business_description" value="Business description" />
                    <textarea id="business_description" name="business_description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('business_description', $profile->business_description) }}</textarea>
                    <x-input-error :messages="$errors->get('business_description')" class="mt-2" />
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div><x-input-label for="whatsapp_number" value="WhatsApp number" /><x-text-input id="whatsapp_number" name="whatsapp_number" class="mt-1 block w-full" :value="old('whatsapp_number', $profile->whatsapp_number)" /><x-input-error :messages="$errors->get('whatsapp_number')" class="mt-2" /></div>
                    <div><x-input-label for="phone" value="Business phone" /><x-text-input id="phone" name="phone" class="mt-1 block w-full" :value="old('phone', $profile->phone)" /><x-input-error :messages="$errors->get('phone')" class="mt-2" /></div>
                    <div><x-input-label for="email" value="Business email" /><x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $profile->email)" /><x-input-error :messages="$errors->get('email')" class="mt-2" /></div>
                    <div><x-input-label for="city" value="City" /><x-text-input id="city" name="city" class="mt-1 block w-full" :value="old('city', $profile->city)" /><x-input-error :messages="$errors->get('city')" class="mt-2" /></div>
                    <div><x-input-label for="region" value="Region" /><x-text-input id="region" name="region" class="mt-1 block w-full" :value="old('region', $profile->region)" /><x-input-error :messages="$errors->get('region')" class="mt-2" /></div>
                    <div><x-input-label for="address" value="Address" /><x-text-input id="address" name="address" class="mt-1 block w-full" :value="old('address', $profile->address)" /><x-input-error :messages="$errors->get('address')" class="mt-2" /></div>
                </div>

                <div class="flex justify-end">
                    <x-primary-button>Save profile</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
