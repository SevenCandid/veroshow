<aside class="bg-white border-r border-gray-200 sm:min-h-screen sm:w-64" x-data="{ open: false }">
    <div class="flex items-center justify-between border-b border-gray-100 px-6 py-5">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3"><x-application-logo class="h-10 w-auto fill-current text-gray-800"/><span class="text-lg font-semibold text-gray-900">VeroShow</span></a>
        <button class="sm:hidden" @click="open = !open" aria-label="Toggle navigation">☰</button>
    </div>
    <div class="px-4 py-5">
        <p class="px-3 pb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">Workspace</p>
        <nav class="space-y-1">
            <a href="{{ route('dashboard') }}" class="block rounded-md px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-indigo-50 font-semibold text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">Dashboard</a>
            <a href="{{ route('catalogues.index') }}" class="block rounded-md px-3 py-2 text-sm {{ request()->routeIs('catalogues.*') ? 'bg-indigo-50 font-semibold text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">Menus & Catalogues</a>
            <a href="{{ route('products.index') }}" class="block rounded-md px-3 py-2 text-sm {{ request()->routeIs('products.*') ? 'bg-indigo-50 font-semibold text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">Products</a>
            <a href="{{ route('business-profile.edit') }}" class="block rounded-md px-3 py-2 text-sm {{ request()->routeIs('business-profile.*') ? 'bg-indigo-50 font-semibold text-indigo-700' : 'text-gray-600 hover:bg-gray-100' }}">Business profile</a>
        </nav>
        <div class="mt-8 border-t border-gray-100 pt-4">
            <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')" class="w-full">Account settings</x-nav-link>
            <form method="POST" action="{{ route('logout') }}" class="mt-1">@csrf<button class="w-full rounded-md px-3 py-2 text-left text-sm text-gray-600 hover:bg-gray-100">Log out</button></form>
        </div>
    </div>
</aside>
