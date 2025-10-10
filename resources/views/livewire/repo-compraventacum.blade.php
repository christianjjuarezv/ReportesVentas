<div class="w-full overflow-x-auto">
    @if (session()->has('error'))
        <div class="text-red-600 mb-4">{{ session('error') }}</div>
    @endif

    @if ($semanas->count())
        {{-- <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[768px] mx-auto"> --}}
        <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[868px] ml-0">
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
                <table class="w-full text-xs text-left border border-gray-300">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            @foreach(array_keys((array)$ventassem->first()) as $col)
                                @if(!in_array(strtolower($col), ['mes', 'periodo', 'id']))
                                    @switch(ucfirst($col))
                                        @case('Tienda')
                                            <th class="px-4 py-2 border-b border-gray-300 text-left">{{ "TIENDAS" }}</th>
                                            @break
                                        @case('Ventasacum')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'VENTAS ACUMULADAS AL '.date("d-m-Y", strtotime($ventassem[0]->fecfsem)) }} 
                                            </th>
                                            @break
                                        @case('Comprasacum')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{'COMPRAS ACUMULADAS AL '.date("d-m-Y", strtotime($ventassem[0]->fecfsem)) }} 
                                            </th>
                                            @break
                                        @case('Difacum')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                                DIFERENCIA DE VENTAS
                                            </th>
                                            @break
                                        @case('Promacum')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                                PROMEDIO ACUMULADO % COMPRAS
                                            </th>
                                            @break
                                        @case('Cmp30')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center bg-green-100">
                                                {{'COMPRAS MAYORES AL 30% CON RELACIÓN A VENTAS ACUMULADAS AL '.date("d-m-Y", strtotime($ventassem[0]->fecfsem)) }} 
                                            </th>
                                            @break                                            
                                    @endswitch
                                @endif
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white text-gray-800">
                        @php
                            $tsemana1=0;
                            $tsemana2=0;
                            $tdifulsem=0;
                            $tpromseman=0;
                            $difsempro=0;
                            $tsemana12=0;
                            $tsemana22=0;
                            $tdifulsem2=0;
                            $tpromseman2=0;
                            $difsempro2=0;    
                            $tdassube=0;                        
                            $tdasbaja=0;                        
                        @endphp
                        @foreach($ventassem as $fila)
                            @if(trim($fila->tienda)!='OJO DE AGUA' && 
                                str_replace('?', 'Ñ', trim($fila->tienda))!='MONTAÑAHILARIO' && 
                                trim($fila->tienda)!='SURTIACEROSHILARIO')
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="px-4 py-2 text-left">{{str_replace('?', 'Ñ', $fila->tienda)}}</td>
                                    @if($fila->cmp30)
                                        <td class="px-4 py-2 text-right font-bold">{{ number_format($fila->ventasacum, 2, '.', ',') }}</td>
                                        <td class="px-4 py-2 text-right font-bold">{{ number_format($fila->comprasacum, 2, '.', ',') }}</td>
                                        <td class="px-4 py-2 text-right font-bold">{{ number_format($fila->difacum, 2, '.', ',') }}</td>
                                        <td class="px-4 py-2 text-right font-bold">{{ number_format($fila->promacum, 2, '.', ',') }}</td>
                                    @else
                                        @if (trim($fila->tienda)!='MARISOLHILARIO')
                                            <td class="px-4 py-2 text-right text-red-700">{{ number_format($fila->ventasacum, 2, '.', ',') }}</td>
                                            <td class="px-4 py-2 text-right text-red-700">{{ number_format($fila->comprasacum, 2, '.', ',') }}</td>
                                            <td class="px-4 py-2 text-right text-red-700">{{ number_format($fila->difacum, 2, '.', ',') }}</td>
                                            <td class="px-4 py-2 text-right text-red-700">{{ number_format($fila->promacum, 2, '.', ',') }}</td>                                    
                                        @else
                                            <td class="px-4 py-2 text-right">{{ number_format($fila->ventasacum, 2, '.', ',') }}</td>
                                            <td class="px-4 py-2 text-right">{{ number_format($fila->comprasacum, 2, '.', ',') }}</td>
                                            <td class="px-4 py-2 text-right">{{ number_format($fila->difacum, 2, '.', ',') }}</td>
                                            <td class="px-4 py-2 text-right">{{ number_format($fila->promacum, 2, '.', ',') }}</td>                                                                            
                                        @endif
                                    @endif
                                    @php
                                        $tdassube+=1
                                    @endphp
                                    @if ($tdassube<=$ventassemsube->count() && $ventassemsube->count()>0)
                                        <td class="px-4 py-2 text-left ">{{str_replace('?', 'Ñ', $ventassemsube[$tdassube-1]->tienda)}}</td>
                                    @endif

                                </tr>
                                @php
                                    $tsemana1+=$fila->ventasacum;
                                    $tsemana2+=$fila->comprasacum;
                                    $tdifulsem+=$fila->difacum;
                                    $tpromseman+=$fila->promacum;
                                @endphp
                            @endif
                            @if ($loop->last)
                            <tr class="font-bold bg-gray-200 text-right">
                                <td>TOTALES</td>
                                <td>{{ number_format($tsemana1, 2, '.', ',')}}</td>
                                <td>{{ number_format($tsemana2, 2, '.', ',')}}</td>
                                <td>{{ number_format($tdifulsem, 2, '.', ',') }}</td>
                                <td>{{ number_format(($tsemana2/$tsemana1)*100, 2, '.', ',') }}</td>
                            </tr>
                            @endif
                        @endforeach
                        
                        @foreach($ventassem as $fila)
                            @if(trim($fila->tienda)=='OJO DE AGUA' || 
                                str_replace('?', 'Ñ', trim($fila->tienda))=='MONTAÑAHILARIO' || 
                                trim($fila->tienda)=='SURTIACEROSHILARIO')
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="px-4 py-2 text-left">{{str_replace('?', 'Ñ', $fila->tienda)}}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($fila->ventasacum, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($fila->comprasacum, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($fila->difacum, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($fila->promacum, 2, '.', ',') }}</td>
                                </tr>
                                @php
                                    $tsemana12+=$fila->ventasacum;
                                    $tsemana22+=$fila->comprasacum;
                                    $tdifulsem2+=$fila->difacum;
                                    $tpromseman2+=$fila->promacum;
                                @endphp
                            @endif
                            @if ($loop->last)
                            <tr class="font-bold bg-gray-200 text-right">
                                <td>TOTALES</td>
                                <td>{{ number_format($tsemana12, 2, '.', ',')}}</td>
                                <td>{{ number_format($tsemana22, 2, '.', ',')}}</td>
                                <td>{{ number_format($tdifulsem2, 2, '.', ',') }}</td>
                                <td>{{ number_format(($tsemana22/$tsemana12)*100, 2, '.', ',') }}</td>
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
