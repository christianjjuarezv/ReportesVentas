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
 <x-app-layout>
    <div class="flex min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Sidebar -->
        <aside class="w-64 bg-white dark:bg-gray-800 shadow-md">
            <div class="px-6 py-4 text-center border-b dark:border-gray-700">
                <span class="text-xl font-semibold text-gray-800 dark:text-white">Mi Panel</span>
            </div>
            <nav class="mt-4 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 12l2-2m0 0l7-7 7 7m-9 2v8m4-8v8m-4 0h4" />
                    </svg>
                    Inicio
                </a>
                <a href="#" class="flex items-center px-6 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 00-3-3.87M12 3a4 4 0 014 4v4m-4 4a4 4 0 01-4-4V7a4 4 0 014-4z" />
                    </svg>
                    Usuarios
                </a>
                <a href="#" class="flex items-center px-6 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5 mr-2 text-purple-500" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 8c-2.21 0-4 1.79-4 4v8h8v-8c0-2.21-1.79-4-4-4z" />
                        <path d="M16 12h2a2 2 0 012 2v6h-6v-6a2 2 0 012-2z" />
                    </svg>
                    Propiedades
                </a>
            </nav>
        </aside>

        <!-- Content -->
        <div class="flex-1 p-6">
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Dashboard</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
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
            </div>
        </div>
    </div>
</x-app-layout>
