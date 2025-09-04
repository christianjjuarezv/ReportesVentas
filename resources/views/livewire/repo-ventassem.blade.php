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
                        <option value="{{ $semana->fecisem2 }}">
                        {{'Del '.date("d-m-Y", strtotime($semana->fecisem2)).
                          ' al '.date("d-m-Y", strtotime($semana->fecfsem2)) }}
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
                                        @case('Semana1')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{ date("d-m-Y", strtotime($ventassem[0]->fecisem1)).
                                               ' al '.date("d-m-Y", strtotime($ventassem[0]->fecfsem1)) }} 
                                            </th>
                                            @break
                                        @case('Semana2')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            {{ date("d-m-Y", strtotime($ventassem[0]->fecisem2)).
                                               ' al '.date("d-m-Y", strtotime($ventassem[0]->fecfsem2)) }} 
                                            </th>
                                            @break
                                        @case('Difulsem')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                                DIFERENCIA ULTIMAS SEMANAS
                                            </th>
                                            @break
                                        @case('Promseman')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            PROMEDIO SEMANAL ANUALIZADO
                                            </th>
                                            @break
                                        @case('Difsempro')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center">
                                            DIFERENCIA SEMANAL VS PROMEDIO
                                            </th>
                                            @break
                                        @case('Subio')
                                            <th class="px-4 py-2 border-b border-gray-300 text-center bg-green-100">
                                            SUBIERON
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
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->semana1, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->semana2, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->difulsem, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right ">{{ number_format($fila->promseman, 2, '.', ',') }}</td>
                                    @if($fila->bajo)
                                        <td class="px-4 py-2 text-right border-r-2 border-l-2 border-b-2 border-t-2 border-red-400 p-2 bg-red-100">{{ number_format($fila->difsempro, 2, '.', ',') }}</td>
                                    @else
                                        @if ($fila->subio)
                                            <td class="px-4 py-2 text-right border-r-2 border-l-2 border-b-2 border-t-2 border-green-400 p-2 bg-green-100">{{ number_format($fila->difsempro, 2, '.', ',') }}</td>
                                        @else
                                            <td class="px-4 py-2 text-right border-r-2 border-gray-300 p-2">{{ number_format($fila->difsempro, 2, '.', ',') }}</td>                                            
                                        @endif
                                    @endif
                                    @php
                                        $tdassube+=1
                                    @endphp
                                    @if ($tdassube<=$ventassemsube->count() && $ventassemsube->count()>0)
                                        <td class="px-4 py-2 text-left ">{{str_replace('?', 'Ñ', $ventassemsube[$tdassube-1]->tienda)}}</td>
                                    @endif
                                    @if ($tdassube==$ventassemsube->count()+1)
                                        <td class="px-4 py-2 text-center bg-gray-200 font-bold bg-red-100">BAJARON</td>
                                    @endif
                                    @if ($tdassube>=$ventassemsube->count()+2)
                                        @php
                                            $tdasbaja+=1;
                                        @endphp
                                        @if ($tdasbaja<=$ventassembaja->count() && $ventassembaja->count()>0)
                                            <td class="px-4 py-2 text-left">{{str_replace('?', 'Ñ', $ventassembaja[$tdasbaja-1]->tienda)}}</td>
                                        @endif
                                    @endif
                                </tr>
                                @php
                                    $tsemana1+=$fila->semana1;
                                    $tsemana2+=$fila->semana2;
                                    $tdifulsem+=$fila->difulsem;
                                    $tpromseman+=$fila->promseman;
                                    $difsempro+=$fila->difsempro;
                                @endphp
                            @endif
                            @if ($loop->last)
                            <tr class="font-bold bg-gray-200 text-right">
                                <td>TOTALES</td>
                                <td>{{ number_format($tsemana1, 2, '.', ',')}}</td>
                                <td>{{ number_format($tsemana2, 2, '.', ',')}}</td>
                                <td>{{ number_format($tdifulsem, 2, '.', ',') }}</td>
                                <td>{{ number_format($tpromseman, 2, '.', ',') }}</td>
                                <td class="border-r-2 border-gray-300 p-2">{{ number_format($difsempro, 2, '.', ',') }}</td>
                            </tr>
                            @endif
                        @endforeach
                        
                        @foreach($ventassem as $fila)
                            @if(trim($fila->tienda)=='OJO DE AGUA' || 
                                str_replace('?', 'Ñ', trim($fila->tienda))=='MONTAÑAHILARIO' || 
                                trim($fila->tienda)=='SURTIACEROSHILARIO')
                                <tr class="border-b border-gray-200 hover:bg-gray-100">
                                    <td class="px-4 py-2 text-left">{{str_replace('?', 'Ñ', $fila->tienda)}}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($fila->semana1, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($fila->semana2, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($fila->difulsem, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right">{{ number_format($fila->promseman, 2, '.', ',') }}</td>
                                    <td class="px-4 py-2 text-right border-r-2 border-gray-300 p-2">{{ number_format($fila->difsempro, 2, '.', ',') }}</td>
                                </tr>
                                @php
                                    $tsemana12+=$fila->semana1;
                                    $tsemana22+=$fila->semana2;
                                    $tdifulsem2+=$fila->difulsem;
                                    $tpromseman2+=$fila->promseman;
                                    $difsempro2+=$fila->difsempro;
                                @endphp
                            @endif
                            @if ($loop->last)
                            <tr class="font-bold bg-gray-200 text-right">
                                <td>TOTALES</td>
                                <td>{{ number_format($tsemana12, 2, '.', ',')}}</td>
                                <td>{{ number_format($tsemana22, 2, '.', ',')}}</td>
                                <td>{{ number_format($tdifulsem2, 2, '.', ',') }}</td>
                                <td>{{ number_format($tpromseman2, 2, '.', ',') }}</td>
                                <td class="border-r-2 border-gray-300 p-2">{{ number_format($difsempro2, 2, '.', ',') }}</td>
                            </tr>
                            @endif                            
                        @endforeach
                    </tbody>
                </table>
                @if($ventassemcien->count())
                    <div overflow-x-auto>
                        <h3 class="font-bold">EXCELENTE PARA LAS TIENDAS DE MÁS DE 100,000 EN VENTAS:</h3>
                        <div overflow-x-auto>
                            @foreach($ventassemcien as $fila)
                                @if ($loop->last)
                                    <span class="inline-flex items-center gap-1">
                                        <p class="text-bold">{{trim(str_replace('?', 'Ñ', $fila->tienda))}}</p>
                                        <svg class="w-7 h-7 text-yellow-400 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13.849 4.22c-.684-1.626-3.014-1.626-3.698 0L8.397 8.387l-4.552.361c-1.775.14-2.495 2.331-1.142 3.477l3.468 2.937-1.06 4.392c-.413 1.713 1.472 3.067 2.992 2.149L12 19.35l3.897 2.354c1.52.918 3.405-.436 2.992-2.15l-1.06-4.39 3.468-2.938c1.353-1.146.633-3.336-1.142-3.477l-4.552-.36-1.754-4.17Z"/>
                                        </svg>                         
                                    </span>
                                @else
                                    {{str_replace('?', 'Ñ', $fila->tienda).","}}
                                @endif
                            @endforeach
                        </div>
                    </div>                    
                @endif 

            </div> 
        </div>
    @else
        <p class="text-gray-500 mt-4">
            No se encontró información de <strong>{{ strtoupper($estemes)." ".$vanio }}</strong>.
        </p>
    @endif
</div>
