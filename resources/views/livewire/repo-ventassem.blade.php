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
                        {{'Del '.date("d-m-Y", strtotime($semana->fecisem1)).
                          ' al '.date("d-m-Y", strtotime($semana->fecfsem1)) }}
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
            
            @if ($usuario->username!='admin' && $ventassem->count()>0 && !empty($vobs))
                <br>
                <div class="col-span-2">
                    <label for="obs" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Observaciones</label>
                    <textarea rows="7" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" name="Observaciones" id="observaciones" disabled>
                        {{ trim($vobs) }}
                    </textarea> 
                </div>
            @endif
            
        </div>
    @else
        <p class="text-gray-500 mt-4">
            No se encontró información de <strong>{{ strtoupper($estemes)." ".$vanio }}</strong>.
        </p>
    @endif
    <br>
    <button wire:click="openModal" class="block text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800 @if(!($usuario->username=='admin') || $ventassem->count()==0) hidden @endif" type="button">
    Agregar/Modificar Observaciones
    </button>

    @if($showModal)
    <div id="crud-modal" tabindex="-1" aria-hidden="false" class="flex overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-gray-900 bg-opacity-50">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        Comparativo de Ventas Semanales
                    </h3>
                    <button wire:click="closeModal" type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <form class="p-4 md:p-5">
                    <div class="grid gap-4 mb-4 grid-cols-2">
                        <div class="col-span-2">
                            <label for="obs" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Observaciones</label>
                            <textarea wire:model="obs" id="obs" rows="7" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder=""></textarea>
                        </div>
                    </div>
                    <button type="submit" wire:click.prevent="actualizaObs" class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                        <svg class="me-1 -ms-1 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14.304 4.844 2.852 2.852M7 7H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1v-4.5m2.409-9.91a2.017 2.017 0 0 1 0 2.853l-6.844 6.844L8 14l.713-3.565 6.844-6.844a2.015 2.015 0 0 1 2.852 0Z"/>
                        </svg>
                        Guardar/Actualizar
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>
