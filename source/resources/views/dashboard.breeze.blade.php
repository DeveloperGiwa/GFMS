<x-app-layout>

<div class="py-6 px-6">

    <div class="mb-8">
        <h1 class="text-3xl font-bold">
            GFMS Dashboard
        </h1>

        <p class="text-gray-500">
            Welcome back, {{ auth()->user()->name }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500 text-sm">Today's Production</h3>

            <div class="text-3xl font-bold mt-2">
                {{ number_format($productionToday) }}
            </div>

            <div class="mt-2 text-green-600">
                ▲ Compared with Yesterday
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500 text-sm">Today's Sales</h3>

            <div class="text-3xl font-bold mt-2">
                {{ number_format($salesToday) }}
            </div>

            <div class="mt-2 text-green-600">
                ▲ Compared with Yesterday
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500 text-sm">Revenue Today</h3>

            <div class="text-3xl font-bold mt-2">
                ₦{{ number_format($revenueToday,2) }}
            </div>

            <div class="mt-2 text-green-600">
                ▲ Compared with Yesterday
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="text-gray-500 text-sm">Current Stock</h3>

            <div class="text-3xl font-bold mt-2">
                {{ number_format($stock) }}
            </div>

            <div class="mt-2 text-blue-600">
                Bags Available
            </div>
        </div>

    </div>

</div>

</x-app-layout>
