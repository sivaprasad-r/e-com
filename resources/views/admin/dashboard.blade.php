<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-blue-100 p-4 rounded-lg">
                            <h3 class="text-lg font-bold">Total Orders</h3>
                            <p class="text-2xl">{{ $totalOrders }}</p>
                        </div>
                        <div class="bg-green-100 p-4 rounded-lg">
                            <h3 class="text-lg font-bold">Total Revenue</h3>
                            <p class="text-2xl">${{ number_format($totalRevenue, 2) }}</p>
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('admin.products.index') }}" class="text-blue-600 hover:underline">Manage Products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
