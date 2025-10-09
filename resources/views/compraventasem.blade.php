<x-dashboard-layout>
    <div class="w-full px-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Comparativo de Compra, Venta en pesos, Externos e Internos, Semanal</h1>

        <div class="mb-6">
            <form method="GET" action="{{ route('compraventasem.index') }}" 
                  class="flex flex-wrap gap-4 items-center">
                
                <select name="anio" class="border rounded px-3 py-2 w-full sm:w-auto" required>
                    <option value="">Año</option>
                    @for($i = now()->year; $i >= now()->subYears(5)->year; $i--)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
                <select name="mes" class="border rounded px-3 py-2 w-full sm:w-auto" required>
                    <option value="">Mes</option>
                    @foreach(['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'] as $mes)
                        <option value="{{ $mes }}">{{ ucfirst($mes) }}</option>
                    @endforeach            
                </select>
                <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center me-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                  <svg class="w-4 h-4 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m11.5 11.5 2.071 1.994M4 10h5m11 0h-1.5M12 7V4M7 7V4m10 3V4m-7 13H8v-2l5.227-5.292a1.46 1.46 0 0 1 2.065 2.065L10 17Zm-5 3h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z"/>
                  </svg>
                Mostrar Semanas
                </button>

            </form>
        </div>

        @if (request()->filled(['mes', 'anio']))
            <div class="w-full">
                @livewire('repo-compraventasem', [
                    'mes' => request('mes'),
                    'anio' => request('anio')
                ])
            </div>
        @endif
    </div>
</x-dashboard-layout>
