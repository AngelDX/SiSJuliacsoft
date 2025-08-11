<div class="py-2">
    <div class="mx-6 mb-4">
        <h2 class="text-3xl font-bold">Gestión de Vehiculos</h2>
        <div class="border-b-2 w-60 mt-2"></div>
    </div>
    <div class="mx-auto sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-gray-400 sm:rounded-lg p-4">
            <div class="flex items-center justify-between gap-2 mb-4 rounded-md">
                <div class="w-full gap-2">
                    <!--Input de busqueda   -->
                    <div class="">
                        <x-input wire:model.live="search" icon="magnifying-glass" placeholder="Buscar vehiculo"/>
                    </div>
                    <!--Filtros   -->
                    {{-- <div class="mb-2 w-1/4 text-gray-500">
                        <x-native-select
                            :options="[['name'=>'Activos','id'=>1],['name'=>'Inactivos','id'=>0]]"
                            option-label="name" option-value="id"
                            wire:model.live="active"
                        />
                    </div> --}}
                </div>
                <!--Boton nuevo   -->
                <div>
                    <x-button primary label="Nuevo" icon="plus" wire:click="create()"></x-button>
                    @include('livewire.vehicle-create')
                </div>
            </div>
            <div class="grid md:grid-cols-2 2xl:grid-cols-3 gap-4">
                @foreach ($vehicles as $vehicle)
                <div class="w-full h-50 relative bg-gray-300 rounded-lg motion-safe:hover:scale-[1.01] transition-all duration-250 hover:shadow-md shadow-gray-50">
                    <div class="absolute text-lg left-0 top-0 bg-gray-600 text-white w-full py-1 text-center rounded-t-lg">
                        <i class="fa-solid fa-grip"></i> {{$vehicle->placa}} <i class="fa-solid fa-grip"></i>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm h-full overflow-hidden">
                        <div class="mt-10">
                            <figure class="object-cover overflow-hidden shadow-md rounded-lg">
                                {{-- <img src="{{$vehicle->image->url}}" class="w-full"/> --}}
                                <img src="@if($vehicle->image){{Storage::url($vehicle->image->url)}}@else img/sinfoto.png @endif">
                            </figure>
                        </div>
                        <div class="mt-11">
                            <div>
                                <div><span class="font-bold text-indigo-600">Color: </span><span class="text-gray-900 text-[12px]"> {{$vehicle->color}}</span></div>
                                <div><span class="font-bold text-indigo-600">Marca: </span><span class="text-gray-900 text-[12px]"> {{$vehicle->marca}}</span></div>
                                <div><span class="font-bold text-indigo-600">Modelo:</span><span class="text-gray-900 text-[12px]"> {{$vehicle->modelo}}</span></div>
                                <div><span class="font-bold text-indigo-600">Sede:</span><span class="text-gray-900 text-[12px]"> {{$vehicle->sede}}</span></div>
                                <div><span class="font-bold text-indigo-600">Condición:</span><span class="text-gray-900 text-[12px]"> {{$vehicle->condicion}}</span></div>
                                <div class="font-bold text-indigo-600">Conductor:</div>
                                <div>{{$vehicle->propietario1}}</div>
                            </div>
                        </div>
                    </div>
                    <div class="absolute top-1 right-1">
                        <x-mini-button rounded primary icon="pencil" wire:click="edit({{$vehicle}})"/>
                    </div>
                    <div class="absolute bottom-1 left-1">
                        <x-mini-button rounded primary icon="camera" wire:click="openUpload({{$vehicle}})"/>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="mt-2">
                @if(!$vehicles->count())
                <x-alert title="* No existe ningun registro coincidente" info />
                @endif
            </div>
        </div>
        <div class="mt-2">
            {{$vehicles->links()}}
        </div>
    </div>
    @if($isOpenUpload)
        @include('livewire.vehicle-upload')
    @endif
</div>
