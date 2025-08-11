
<div>
    <div class="mb-6">
        <h2 class="text-3xl font-bold">Control de ingreso</h2>
        <div class="border-b-2 w-72 mt-2"></div>
    </div>
    <div class="py-6 mx-auto sm:px-6 lg:px-8 bg-indigo-100">
        @if ($vehicle->condicion=='HABILITADO')
            <div class="bg-green-400 overflow-hidden shadow-xl sm:rounded-lg px-4 py-4 dark:bg-gray-800/50 dark:bg-gradient-to-bl">
        @elseif ($vehicle->condicion=='DESHABILITADO')
            <div class="bg-red-400 overflow-hidden shadow-xl sm:rounded-lg px-4 py-4 dark:bg-gray-800/50 dark:bg-gradient-to-bl">
        @else
            <div class="bg-slate-50 overflow-hidden shadow-xl sm:rounded-lg px-4 py-4 dark:bg-gray-800/50 dark:bg-gradient-to-bl">
        @endif

        <div class="p-6">
            <div class="grid md:grid-cols-2 bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="bg-cover p-6">
                    @if ($vehicle->image)
                        <img src="{{Storage::url($vehicle->image->url)}}">
                    @else
                        <img src="img/default.png" class="m-auto">
                    @endif
                </div>
                <div class="p-4">
                    <h1 class="text-gray-900 font-bold text-2xl">Categoria: {{$vehicle->categoria}}</h1>
                    <div class="grid grid-cols-6">
                        <p class="col-span-2 mt-2 text-gray-600 text-lg"><b>Placa:</b></p>
                        <p class="col-span-4 mt-3">{{$vehicle->placa}}</p>
                    </div>
                    <div class="grid grid-cols-6">
                        <div class="col-span-2 mt-2 text-gray-600 text-lg"><b>Marca:</b></div>
                        <div class="col-span-4 mt-3">{{$vehicle->marca}}</div>
                    </div>
                    <div class="grid grid-cols-6">
                        <p class="col-span-2 mt-2 text-gray-600 text-lg"><b>Modelo:</b></p>
                        <p class="col-span-4 mt-3">{{$vehicle->modelo}}</p>
                    </div>
                    <div class="grid grid-cols-6">
                        <p class="col-span-2 mt-2 text-gray-600 text-lg"><b>sede:</b></p>
                        <p class="col-span-4 mt-3">{{$vehicle->sede}}</p>
                    </div>
                    <div class="grid grid-cols-6">
                        <p class="col-span-2 mt-2 text-gray-600 text-lg"><b>Propietario:</b></p>
                        <p class="col-span-4 mt-3">
                            @if ($vehicle->owner)
                                {{$vehicle->owner->fullname}}
                            @endif
                        </p>
                    </div>

                    <div class="mt-6">
                        @if ($vehicle->condicion=="HABILITADO")
                            <h3 class="bg-green-200 text-center p-6 text-2xl font-bold border-y-4 border-green-600">
                                EL VEHICULO PUEDE INGRESAR
                            </h3>
                        @elseif ($vehicle->condicion=="DESHABILITADO")
                            <h3 class="bg-red-200 text-center p-6 text-2xl font-bold border-y-4 border-red-600">
                                EL VEHICULO NO PUEDE INGRESAR
                            </h3>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="mx-auto sm:px-6 lg:px-8">{{$number_plate.": ".$msg}}</div>
    </div>
</div>
