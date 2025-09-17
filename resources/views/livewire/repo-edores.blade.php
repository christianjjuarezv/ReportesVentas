<div class="w-full overflow-x-auto">
    @if (session()->has('error'))
        <div class="text-red-600 mb-4">{{ session('error') }}</div>
    @endif

    @if ($registros->count())
{{--         <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[768px] mx-auto"> --}}
        <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[868px] ml-0">
            <h1 class="text-red-800 mb-4 text-lg font-semibold">
                Estado de Resultados: {{ $vempresa->nombre." ".strtoupper($estemes)." ".$vanio }}
            </h1>
            <!-- Tabla -->
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-gray-300">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            @foreach(array_keys((array)$registros->first()) as $col)
                                @if(!in_array(strtolower($col), ['mes', 'periodo', 'id']))
                                    @switch(ucfirst($col))
                                        @case('Descrip')
                                            <th class="px-4 py-2 border-b border-gray-300">{{ " " }}</th>
                                            @break
                                        @case('Estemes')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">Este mes</th>
                                            @break
                                        @case('Pventas')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">% de las ventas</th>
                                            @break
                                        @case('Acummes')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">Acum. este mes</th>
                                            @break
                                        @case('Pacummes')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">% de las ventas</th>
                                            @break
                                    @endswitch
                                @endif
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white text-gray-800">
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Ingresos</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        @foreach($registros as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach
                        @foreach($sumas as $filasumv)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Total de Ingresos</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumv->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumv->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumv->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumv->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach     
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Costos</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>                                       
                        @foreach($regcostos as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach
                        @foreach($sumascostos as $filasumc)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Costo Total</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumc->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumc->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumc->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumc->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach      
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Utilidad Bruta</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->estemes-$filasumc->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->pventas-$filasumc->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->acummes-$filasumc->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->pacummes-$filasumc->pacummes, 2, '.', ',') }}</td>
                        </tr>                                                                                                     
                        <tr>
                            <td ></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>    
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Gastos generales</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>                                       
                        @foreach($reggastos as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach
                        @foreach($sumasgastos as $filasumg)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Costo Total</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumg->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumg->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumg->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumg->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach      
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Utilidad de operación</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->estemes-$filasumc->estemes-$filasumg->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->pventas-$filasumc->pventas-$filasumg->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->acummes-$filasumc->acummes-$filasumg->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->pacummes-$filasumc->pacummes-$filasumg->pacummes, 2, '.', ',') }}</td>
                        </tr>    
                        <tr>
                            <td ></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>    
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Otros Ingresos y Gastos</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>                                       
                        @foreach($regotros as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach
                        @foreach($sumasotros as $filasumo)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Total de Otros Ingresos y Gastos</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumo->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumo->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumo->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumo->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach                                                                                                                               
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Impuestos</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>                                       
                        @foreach($regimpuestos as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach
                        @foreach($sumasimpuestos as $filasumi)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Total de Impuestos</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumi->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumi->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumi->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasumi->pacummes, 2, '.', ',') }}</td>
                            </tr>
                        @endforeach      
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Utilidad neta</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->estemes-$filasumc->estemes-$filasumg->estemes+($filasumo->estemes)-$filasumi->estemes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->pventas-$filasumc->pventas-$filasumg->pventas+($filasumo->pventas)-$filasumi->pventas, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->acummes-$filasumc->acummes-$filasumg->acummes+($filasumo->acummes)-$filasumi->acummes, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasumv->pacummes-$filasumc->pacummes-$filasumg->pacummes+($filasumo->pacummes)-$filasumi->pacummes, 2, '.', ',') }}</td>
                        </tr>                                                                                                                                                                             
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <p class="text-gray-500 mt-4">
            No se encontró información de <strong>{{ $vempresa->nombre." ".strtoupper($estemes)." ".$vanio }}</strong>.
        </p>
    @endif
</div>
