<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Welcome, {{ Auth::user()->name }}!</h3>
                    
                    @role('admin')
                        <p>You are logged in as an Admin.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">Go to Admin Dashboard</a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div class="bg-blue-50 dark:bg-gray-700 p-4 rounded-lg">
                                <h4 class="font-bold text-lg">Start Shopping</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Browse our latest products.</p>
                                <a href="{{ route('products.index') }}" class="inline-block mt-3 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Go to Shop
                                </a>
                            </div>
                            <div class="bg-green-50 dark:bg-gray-700 p-4 rounded-lg">
                                <h4 class="font-bold text-lg">My Orders</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">View your order history.</p>
                                <a href="{{ route('orders.index') }}" class="inline-block mt-3 bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    View Orders
                                </a>
                            </div>
                        </div>
                    @endrole
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
