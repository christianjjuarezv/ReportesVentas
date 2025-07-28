<x-dashboard-layout>
    <div class="w-full px-4">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Estado de Resultados</h1>

        <div class="mb-6">
            <form method="GET" action="{{ route('edores.index') }}" 
                  class="flex flex-wrap gap-4 items-center">
                
                <select name="empresa" 
                        class="border rounded px-3 py-2 min-w-[180px] max-w-[250px] w-full sm:w-auto" 
                        required>
                    <option value="">Seleccione Empresa</option>
                    @foreach($empresas as $empresa)
                        <option value="{{ $empresa->siglas }}">{{ $empresa->nombre }}</option>
                    @endforeach
                </select>

                <select name="mes" class="border rounded px-3 py-2 w-full sm:w-auto" required>
                    <option value="">Mes</option>
                    @foreach(['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'] as $mes)
                        <option value="{{ $mes }}">{{ ucfirst($mes) }}</option>
                    @endforeach            
                </select>

                <select name="anio" class="border rounded px-3 py-2 w-full sm:w-auto" required>
                    <option value="">Año</option>
                    @for($i = now()->year; $i >= now()->subYears(5)->year; $i--)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>

                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full sm:w-auto">
                    Mostrar Reporte
                </button>
            </form>
        </div>

        @if (request()->filled(['empresa', 'mes', 'anio']))
            <div class="w-full">
                @livewire('repo-edores', [
                    'empresa' => request('empresa'),
                    'mes' => request('mes'),
                    'anio' => request('anio')
                ])
            </div>
        @endif
    </div>
</x-dashboard-layout>
