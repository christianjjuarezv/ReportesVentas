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
                        <option value="{{ $semana->fecfsem }}">
                        {{'Del '.date("d-m-Y", strtotime($semana->fecisem)).
                          ' al '.date("d-m-Y", strtotime($semana->fecfsem)) }}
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
                                        @case('Tienda')
                                            <th class="px-4 py-2 border-b border-gray-300 text-left">{{ "TIENDA" }}</th>
                                            @break
                                        @case('Ventasem')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'VENTAS DEL '.date("d-m-Y", strtotime($ventassem[0]->fecisem)).
                                               ' AL '.date("d-m-Y", strtotime($ventassem[0]->fecfsem)) }} 
                                            </th>
                                            @break
                                        @case('Comprasem')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'COMPRAS DEL '.date("d-m-Y", strtotime($ventassem[0]->fecisem)).
                                               ' AL '.date("d-m-Y", strtotime($ventassem[0]->fecfsem)) }} 
                                            </th>
                                            @break
                                        @case('Difsem')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'DIFERENCIA DEL '.date("d-m-Y", strtotime($ventassem[0]->fecisem)).
                                               ' AL '.date("d-m-Y", strtotime($ventassem[0]->fecfsem)).' DE VENTA' }} 
                                            </th>
                                            @break
                                        @case('Promsem')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'PROMEDIO DEL '.date("d-m-Y", strtotime($ventassem[0]->fecisem)).
                                               ' AL '.date("d-m-Y", strtotime($ventassem[0]->fecfsem)).' DE COMPRA' }} 
                                            </th>
                                            @break
                                    @endswitch
                                @endif
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white text-gray-800">
                        @php
                            $tventasem=0;
                            $tcomprasem=0;
                            $tdifsem=0;
                            $tpromsem=0;
                            $tdassube=0;                        
                            $tdasbaja=0;
                            $tventasem2=0;
                            $tcomprasem2=0;
                            $tdifsem2=0;
                            $tpromsem2=0;                                                    
                        @endphp                        
                        @foreach($ventassem as $fila)
                            @if(trim($fila->tienda)!='OJO DE AGUA' && 
                                str_replace('?', 'Ñ', trim($fila->tienda))!='MONTAÑAHILARIO' && 
                                trim($fila->tienda)!='SURTIACEROSHILARIO')
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="px-4 py-2 text-left">{{str_replace('?', 'Ñ', $fila->tienda)}}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->ventasem, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->comprasem, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->difsem, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->promsem, 2, '.', ',') }}</td>                                    
                                </tr>
                                @php
                                    $tventasem+=$fila->ventasem;
                                    $tcomprasem+=$fila->comprasem;
                                    $tdifsem+=$fila->difsem;
                                    $tpromsem+=$fila->promsem;
                                @endphp
                            @endif
                            @if ($loop->last)
                                <tr class="font-bold bg-gray-200 text-right">
                                    <td>TOTALES</td>
                                    <td>{{ number_format($tventasem, 2, '.', ',')}}</td>
                                    <td>{{ number_format($tcomprasem, 2, '.', ',')}}</td>
                                    <td>{{ number_format($tdifsem, 2, '.', ',') }}</td>
                                    <td>{{ number_format(($tcomprasem/$tventasem)*100, 2, '.', ',') }}</td>
                                </tr>
                            @endif                            
                        @endforeach
                        @foreach($ventassem as $fila)
                            @if(trim($fila->tienda)=='OJO DE AGUA' || 
                                str_replace('?', 'Ñ', trim($fila->tienda))=='MONTAÑAHILARIO' || 
                                trim($fila->tienda)=='SURTIACEROSHILARIO')
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="px-4 py-2 text-left">{{str_replace('?', 'Ñ', $fila->tienda)}}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->ventasem, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->comprasem, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->difsem, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->promsem, 2, '.', ',') }}</td>                                    
                                </tr>
                                @php
                                    $tventasem2+=$fila->ventasem;
                                    $tcomprasem2+=$fila->comprasem;
                                    $tdifsem2+=$fila->difsem;
                                    $tpromsem2+=$fila->promsem;
                                @endphp
                            @endif
                            @if ($loop->last)
                                <tr class="font-bold bg-gray-200 text-right">
                                    <td>TOTALES</td>
                                    <td>{{ number_format($tventasem2, 2, '.', ',')}}</td>
                                    <td>{{ number_format($tcomprasem2, 2, '.', ',')}}</td>
                                    <td>{{ number_format($tdifsem2, 2, '.', ',') }}</td>
                                    <td>{{ number_format(($tcomprasem2/$tventasem2)*100, 2, '.', ',') }}</td>
                                </tr>
                            @endif                            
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
