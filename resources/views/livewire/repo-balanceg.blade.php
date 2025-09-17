<div class="w-full overflow-x-auto">
    @if (session()->has('error'))
        <div class="text-red-600 mb-4">{{ session('error') }}</div>
    @endif

    @if ($registros->count())
{{--         <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[768px] mx-auto"> --}}
        <div class="relative shadow-md sm:rounded-lg px-2 pb-4 w-full max-w-[868px] ml-0">
            <h1 class="text-red-800 mb-4 text-lg font-semibold">
                Balance General: {{ $vempresa->nombre." ".strtoupper($estemes)." ".$vanio }}
            </h1>
            <!-- Tabla -->
            <div class="overflow-x-auto">
                <table class="w-1/2 md:w-full text-xs text-left border border-gray-300">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            @foreach(array_keys((array)$registros->first()) as $col)
                                @if(!in_array(strtolower($col), ['mes', 'periodo', 'id']))
                                    @switch(ucfirst($col))
                                        @case('Descrip')
                                            <th class="px-4 py-2 border-b border-gray-300">{{ "Cuenta" }}</th>
                                            @break
                                        @case('Mes1')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">{{ strtoupper($estemes)."/".$vanio }}</th>
                                            @break
{{--                                         @case('Mes2')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">{{ $mesant."/".$vanio  }}</th>
                                            @break
                                        @case('Porciento')
                                            <th class="px-4 py-2 border-b border-gray-300 text-right">%</th>
                                            @break --}}
                                    @endswitch
                                @endif
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white text-gray-800">
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">ACTIVO</td>
                            <td></td>
{{--                             <td></td>
                            <td></td> --}}
                        </tr>
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Activo Circulante</td>
                            <td></td>
{{--                             <td></td>
                            <td></td> --}}
                        </tr>
                        @foreach($registros as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right">{{ number_format($fila->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->porciento, 2, '.', ',') }}</td> --}}
                            </tr>
                        @endforeach
                        @foreach($sumas as $filasuma)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Total de activo circulante</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasuma->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right">{{ number_format($filasuma->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format((($filasuma->mes1/$filasuma->mes2)-1)*100, 2, '.', ',') }}</td> --}}
                            </tr>
                        @endforeach                        
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Activo no circulante</td>
                            <td></td>
{{--                             <td></td>
                            <td></td> --}}
                        </tr>                                       
                        @foreach($regactivonc as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right">{{ number_format($fila->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->porciento, 2, '.', ',') }}</td> --}}
                            </tr>
                        @endforeach
                        @foreach($sumasactivonc as $filasanc)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Total de activo no circulante</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filasanc->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right">{{ number_format($filasanc->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format((($filasanc->mes1/$filasanc->mes2)-1)*100, 2, '.', ',')  }}</td> --}}
                            </tr>
                        @endforeach      
                        <tr>
                                <td class="px-4 py-2 text-left font-bold">Total de activo</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filasuma->mes1+$filasanc->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right font-bold">{{ number_format($filasuma->mes2+$filasanc->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format(((($filasuma->mes1+$filasanc->mes1)/($filasuma->mes2+$filasanc->mes2))-1)*100, 2, '.', ',')}}</td> --}}
                        </tr>                                                                                                     
                        <tr>
                            <td></td>
                            <td></td>
{{--                             <td></td>
                            <td></td> --}}
                        </tr>    
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">PASIVO Y CAPITAL CONTABLE</td>
                            <td></td>
{{--                             <td></td>
                            <td></td> --}}
                        </tr>                                       
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Pasivo a corto plazo</td>
                            <td></td>
{{--                             <td></td>
                            <td></td> --}}
                        </tr>                                       
                        @foreach($regpasivoacp as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right">{{ number_format($fila->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->porciento, 2, '.', ',') }}</td> --}}
                            </tr>
                        @endforeach
                        @foreach($sumaspasivoacp as $filaspcp)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Total pasivo a corto plazo</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filaspcp->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right">{{ number_format($filaspcp->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{  number_format((($filaspcp->mes1/$filaspcp->mes2)-1)*100, 2, '.', ',')   }}</td> --}}
                            </tr>
                        @endforeach      
                        <tr>
                            <td class="px-4 py-2 text-left font-bold">Capital contable</td>
                            <td></td>
{{--                             <td></td>
                            <td></td> --}}
                        </tr>                                       
                        @foreach($regcapitalc as $fila)
                            <tr class="border-b border-gray-200 hover:bg-gray-100">
                                <td class="px-4 py-2">&ensp;&ensp;{{str_replace('�', 'Ñ', $fila->descrip)}}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right">{{ number_format($fila->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{ number_format($fila->porciento, 2, '.', ',') }}</td> --}}
                            </tr>
                        @endforeach
                        @foreach($sumascapitalc as $filascap)
                            <tr class="border-b border-gray-200 ">
                                <td class="px-4 py-2 text-left font-bold">Total de capital contable</td>
                                <td class="px-4 py-2 text-right">{{ number_format($filascap->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right">{{ number_format($filascap->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right">{{number_format((($filascap->mes1/$filascap->mes2)-1)*100, 2, '.', ',')}}</td> --}}
                            </tr>
                        @endforeach                                                                                                                               
                        <tr>
                                <td class="px-4 py-2 text-left font-bold">Total de pasivo y capital</td>
                                <td class="px-4 py-2 text-right font-bold">{{ number_format($filascap->mes1+$filaspcp->mes1, 2, '.', ',') }}</td>
{{--                                 <td class="px-4 py-2 text-right font-bold">{{ number_format($filascap->mes2+$filaspcp->mes2, 2, '.', ',') }}</td>
                                <td class="px-4 py-2 text-right font-bold">{{number_format(((($filascap->mes1+$filaspcp->mes1)/($filascap->mes2+$filaspcp->mes2))-1)*100, 2, '.', ',')}}</td> --}}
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
