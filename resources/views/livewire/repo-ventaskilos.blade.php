<div class="w-full overflow-x-auto">
    @if (session()->has('error'))
        <div class="text-red-600 mb-4">{{ session('error') }}</div>
    @endif

    @if ($semanas->count())
        {{-- <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[768px] mx-auto"> --}}
        <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[1080px] ml-0">
            <h1 class="text-red-800 mb-4 text-lg font-semibold">
                {{ "Semanas de ".strtoupper($estemes)." ".$vanio }}
            </h1>
                <select name="semanasr" wire:model.live="semanasel"
                        class="border rounded px-3 py-2 min-w-[180px] max-w-[270px] w-full sm:w-auto text-sm" 
                        required>
                    <option value="">Seleccione Semana</option>
                    @foreach($semanas as $semana)
                        <option value="{{ $semana->fecisem2 }}">
                        {{'Del '.date("d-m-Y", strtotime($semana->fecisem2)).
                          ' al '.date("d-m-Y", strtotime($semana->fecfsem2)) }}
                        </option>
                    @endforeach
                </select>

            <!-- Tabla -->
             <div class="overflow-x-auto">
                <table class="w-full text-[10px] text-left border border-gray-300">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            @foreach(array_keys((array)$ventassem->first()) as $col)
                                @if(!in_array(strtolower($col), ['mes', 'periodo', 'id']))
                                    @switch(ucfirst($col))
                                        @case('Razon')
                                            <th class="px-4 py-2 border-b border-gray-300 text-left">{{ "RAZON" }}</th>
                                            @break
                                        @case('Sucursal')
                                            <th class="px-4 py-2 border-b border-gray-300 text-left">{{ "SUCURSAL" }}</th>
                                            @break
                                        @case('Kgfierro1')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'KGS. FIERRO '.date("d-m-Y", strtotime($ventassem[0]->fecisem1)).
                                               ' al '.date("d-m-Y", strtotime($ventassem[0]->fecfsem1)) }} 
                                            </th>
                                            @break
                                        @case('Kgfierro2')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'KGS. FIERRO '.date("d-m-Y", strtotime($ventassem[0]->fecisem2)).
                                               ' al '.date("d-m-Y", strtotime($ventassem[0]->fecfsem2)) }} 
                                            </th>
                                            @break
                                        @case('Difierro')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                                DIFERENCIA EN KGS.
                                            </th>
                                            @break
                                        @case('Kgperfil1')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'KGS. PERFILES '.date("d-m-Y", strtotime($ventassem[0]->fecisem1)).
                                               ' al '.date("d-m-Y", strtotime($ventassem[0]->fecfsem1)) }} 
                                            </th>
                                            @break
                                        @case('Kgperfil2')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'KGS. PERFILES '.date("d-m-Y", strtotime($ventassem[0]->fecisem2)).
                                               ' al '.date("d-m-Y", strtotime($ventassem[0]->fecfsem2)) }} 
                                            </th>
                                            @break
                                        @case('Difperfil')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                                DIFERENCIA EN KGS.
                                            </th>
                                            @break                                            
                                        @case('Totkg1')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'TOTAL VENTAS EN KGS. '.date("d-m-Y", strtotime($ventassem[0]->fecisem1)).
                                               ' al '.date("d-m-Y", strtotime($ventassem[0]->fecfsem1)) }} 
                                            </th>
                                            @break
                                        @case('Totkg2')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'TOTAL VENTAS EN KGS. '.date("d-m-Y", strtotime($ventassem[0]->fecisem2)).
                                               ' al '.date("d-m-Y", strtotime($ventassem[0]->fecfsem2)) }} 
                                            </th>
                                            @break
                                        @case('Diftotkg')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                                DIFERENCIA EN KGS.
                                            </th>
                                            @break
                                    @endswitch
                                @endif
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white text-gray-800">
                        @foreach($ventassem as $fila)
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="px-4 py-2 text-left">{{str_replace('?', 'Ñ', $fila->razon)}}</td>
                                    <td class="px-4 py-2 text-left">{{str_replace('?', 'Ñ', $fila->sucursal)}}</td>                                    
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->kgfierro1, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->kgfierro2, 2, '.', ',') }}</td>
                                    @if ($fila->difierro<0)
                                        <td class="px-4 py-2 text-right font-bold text-red-800 border-r-2 border-gray-500">    
                                    @else
                                        <td class="px-4 py-2 text-right border-r-2 border-gray-500">                                        
                                    @endif
                                    {{ number_format($fila->difierro, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->kgperfil1, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->kgperfil2, 2, '.', ',') }}</td>                                    
                                    @if ($fila->difperfil<0)
                                        <td class="px-4 py-2 text-right font-bold text-red-800 border-r-2 border-gray-500">    
                                    @else
                                        <td class="px-4 py-2 text-right border-r-2 border-gray-500">                                        
                                    @endif                                    
                                    {{ number_format($fila->difperfil, 2, '.', ',') }}</td>                                    
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->totkg1, 2, '.', ',') }}</td>                                    
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->totkg2, 2, '.', ',') }}</td>                                    
                                    @if ($fila->diftotkg<0)
                                        <td class="px-4 py-2 text-right font-bold text-red-800">    
                                    @else
                                        <td class="px-4 py-2 text-right ">                                        
                                    @endif                                    
                                    {{ number_format($fila->diftotkg, 2, '.', ',') }}</td>                                    
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> 
        </div>
    @else
        <p class="text-gray-500 mt-4">
            No se encontró información de <strong>{{ strtoupper($estemes)." ".$vanio }}</strong>.
        </p>
    @endif
</div>
