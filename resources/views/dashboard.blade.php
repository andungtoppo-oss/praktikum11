<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-lg font-medium mb-4">
                        Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>!
                    </p>
                    <div class="flex gap-4">
                        <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm font-semibold hover:bg-gray-700">
                            Kelola Kategori
                        </a>
                        <a href="{{ route('products.index') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-500">
                            Kelola Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>