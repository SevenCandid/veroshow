<x-app-layout><x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Add product to menu / catalogue</h2></x-slot><div class="py-12"><div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8"><form method="POST" enctype="multipart/form-data" action="{{ route('products.store') }}" class="space-y-5 rounded-lg bg-white p-6 shadow-sm">@csrf
@include('products.form', ['product' => null])
<x-primary-button>Save product</x-primary-button></form></div></div></x-app-layout>
