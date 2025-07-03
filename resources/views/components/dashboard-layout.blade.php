<x-app-layout>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <div x-data="{ open: true }" class="flex min-h-screen bg-gray-50 dark:bg-gray-900">

        <!-- Botón hamburguesa -->
        <div class="md:hidden fixed top-4 left-4 z-50">
            <button @click="open = !open" class="p-2 text-gray-800 bg-white rounded-md shadow dark:bg-gray-700 dark:text-white">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Sidebar -->
        <aside :class="{ 'hidden': !open, 'block': open }" class="w-64 bg-white dark:bg-gray-800 shadow-md md:block z-40">
            <div class="px-6 py-4 text-center border-b dark:border-gray-700">
                <span class="text-xl font-semibold text-gray-800 dark:text-white">Menú del sistema</span>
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
                    <svg class="w-5 h-5 mr-2 text-red-700" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z" />
                    </svg>
                    Reportes Mensuales
                </a>
                <a href="#" class="flex items-center px-6 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5 mr-2 text-red-700" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 19V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v13H7a2 2 0 0 0-2 2Zm0 0a2 2 0 0 0 2 2h12M9 3v14m7 0v4" />
                    </svg>
                    Reportes Anuales
                </a>
            </nav>
        </aside>

        <!-- Contenido principal -->
        <main class="flex-1 p-6 transition-all duration-300">
            {{ $slot }}
        </main>
    </div>
</x-app-layout>
