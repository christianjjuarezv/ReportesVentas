<x-dashboard-layout>
<div class="p-6">

    <form method="GET" action="{{ route('balanza.index') }}" class="mb-6 flex gap-4 items-center">
        <select name="empresa" class="border rounded px-3 py-2" required>
            <option value="">Seleccione Empresa</option>
            @foreach($empresas as $empresa)
                <option value="{{ $empresa->siglas }}">{{ $empresa->nombre }}</option>
            @endforeach
        </select>

        <select name="mes" class="border rounded px-3 py-2" required>
            <option value="">Mes</option>
{{--             @foreach ($meses as $mes)
                <option value="{{ $mes }}" {{ request('mes') == $mes ? 'selected' : '' }}>
                    {{ $mes }}
                </option>
            @endforeach --}}
            @foreach(['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'] as $mes)
                <option value="{{ $mes }}">{{ ucfirst($mes) }}</option>
            @endforeach            
        </select>

        <select name="anio" class="border rounded px-3 py-2" required>
            <option value="">Año</option>
{{--             @foreach ($años as $anio)
                <option value="{{ $anio }}" {{ request('anio') == $anio ? 'selected' : '' }}>
                    {{ $anio }}
                </option>
            @endforeach --}}
            @for($i = now()->year; $i >= now()->subYears(5)->year; $i--)
                <option value="{{ $i }}">{{ $i }}</option>
            @endfor
        </select>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Mostrar
        </button>
    </form>

    @if (request()->filled(['empresa', 'mes', 'anio']))
        @livewire('tabla-balanza', [
            'empresa' => request('empresa'),
            'mes' => request('mes'),
            'anio' => request('anio')
        ])
    @endif

</div>
</x-dashboard-layout>