{{-- <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <x-welcome />
            </div>
        </div>
    </div>
</x-app-layout>
 --}}
 <x-dashboard-layout>
    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Página de inicio</h1>
    <h2 class="text-2xl text-gray-800 dark:text-white mb-4">Sistema de Información Integral</h2>

{{--     <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <!-- Card 1 -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
            <h2 class="text-lg font-semibold text-gray-700 dark:text-white">Total Usuarios</h2>
            <p class="text-gray-500 dark:text-gray-300">48 registrados</p>
        </div>

        <!-- Card 2 -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
            <h2 class="text-lg font-semibold text-gray-700 dark:text-white">Propiedades</h2>
            <p class="text-gray-500 dark:text-gray-300">15 activas</p>
        </div>

        <!-- Card 3 -->
        <div class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
            <h2 class="text-lg font-semibold text-gray-700 dark:text-white">Solicitudes</h2>
            <p class="text-gray-500 dark:text-gray-300">7 pendientes</p>
        </div>
    </div> --}}
</x-dashboard-layout>
