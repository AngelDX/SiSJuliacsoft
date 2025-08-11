<div>
    <div class="mb-6">
        <h2 class="text-3xl font-bold">Placas detectadas</h2>
        <div class="border-b-2 w-60 mt-2"></div>
    </div>
    <div class="mb-2">
        <flux:input wire:model.live="search" icon="magnifying-glass" placeholder="Search orders" />
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left responsive-table text-sm">
            <thead class="hidden sm:table-header-group bg-gray-500 text-gray-100 font-semibold">
                <tr>
                    <th class="th-class">ID</th>
                    <th class="th-class">Placa</th>
                    <th class="th-class">OCR</th>
                    <th class="th-class">P. placa</th>
                    <th class="th-class">P. Vehiculo</th>
                    <th class="th-class">Tamaño</th>
                    <th class="th-class">Fecha y hora</th>
                    <th class="th-class">Ingreso</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plates as $item)
                <tr class="border-b border-gray-200 md:border-none">
                    <td class="td-class" data-label="ID">{{$item->id}}</td>
                    <td class="td-class" data-label="Placa">{{$item->number}}</td>
                    <td class="td-class" data-label="OCR">{{number_format($item->ocrscore,3)}}</td>
                    <td class="td-class" data-label="P. placa">{{number_format($item->platescore,3)}}</td>
                    <td class="td-class" data-label="P. Vehiculo">{{number_format($item->vehiclescore,3)}}</td>
                    <td class="td-class" data-label="Tamaño">{{$item->dimension}}</td>
                    <td class="td-class" data-label="Fecha y hora">{{$item->created_at}}</td>
                    <td class="td-class" data-label="Ingreso">{{Carbon\Carbon::parse($item->created_at)->diffForHumans()}}</td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>
        {{$plates->links()}}
    </div>
</div>
