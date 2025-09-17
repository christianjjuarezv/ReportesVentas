<div class="w-full overflow-x-auto">
    @if (session()->has('error'))
        <div class="text-red-600 mb-4">{{ session('error') }}</div>
    @endif

    @if ($registros->count())
{{--        <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[768px] mx-auto"> --}}
        <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[868px] ml-0">
            <h1 class="text-red-800 mb-4 text-lg font-semibold">
                Balanza de Comprobación: {{ $vempresa->nombre." ".strtoupper($estemes)." ".$vanio }}
            </h1>

            <!-- Buscador -->
            <div class="pb-4 bg-white dark:bg-gray-900">
                <label for="table-search" class="sr-only">Buscar</label>
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" fill="none" viewBox="0 0 20 20">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input wire:model.live="search" type="text" id="table-search"
                        class="block w-full sm:w-80 pt-2 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white uppercase"
                        placeholder="Buscar...">
                </div>
                <div class="flex items-center mb-4 mt-4">
                    <input wire:model.live="consaldo" id="checkbox" type="checkbox"  class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded-sm focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="default-checkbox" class="ms-2 text-sm font-medium text-gray-900 dark:text-gray-300">Cuentas con saldo</label>
                </div>
            </div>

            <!-- Tabla -->
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-gray-300">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            @foreach(array_keys((array)$registros->first()) as $col)
                                @if(!in_array(strtolower($col), ['mes', 'periodo', 'id']))
                                    @switch(ucfirst($col))
                                        @case('Cuenta')
                                            <th class="px-4 py-2 border-b border-gray-300">{{ ucfirst($col) }}</th>
                                            @break
                                        @case('Nombre')
                                            <th class="px-4 py-2 border-b border-gray-300">{{ ucfirst($col) }}</th>
                                            @break
                                        @case('Sdo__ini_')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">Saldo Inicial</th>
                                            @break
                                        @case('Debe')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">{{ ucfirst($col) }}</th>
                                            @break
                                        @case('Haber')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">{{ ucfirst($col) }}</th>
                                            @break
                                        @case('Sdo__fin_')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">Saldo Final</th>
                                            @break
                                    @endswitch
                                @endif
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white text-gray-800">
                        @foreach($registros as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">{{substr($fila->cuenta,0,10) }}</td>
                                <td class="px-4 py-2">{{ str_replace('�', 'Ñ', $fila->nombre) }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->sdo__ini_, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->debe, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->haber, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->sdo__fin_, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach
                    <tfoot>
                        @foreach($sumas as $filasum)
                            <tr class="border-b border-gray-200 bg-red-100">
                                <td class="px-4 py-2"></td>
                                <td class="px-4 py-2 text-right">TOTALES</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasum->sini-$filasum->sini, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasum->debe, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasum->haber, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasum->sfin-$filasum->sfin, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach                    
                    </tfoot>
                    </tbody>
                </table>
            </div>
            <div class="mt-4">
                {{ $registros->links() }}
            </div>
        </div>
    @else
        <p class="text-gray-500 mt-4">
            No se encontró información de <strong>{{ $vempresa->nombre." ".strtoupper($estemes)." ".$vanio }}</strong>.
        </p>
    @endif
</div>
