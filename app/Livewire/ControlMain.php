<?php

namespace App\Livewire;

use App\Models\Vehicle;
use Illuminate\Support\Arr;
use Livewire\Attributes\On;
use Livewire\Component;

class ControlMain extends Component{
    public $number_plate;
    public $search;

    #[On('echo:placas,VehiculoNotificado')]
    public function onControlSent($payload){
        //dd($payload);
        $this->number_plate=Arr::get($payload, 'plate');
    }

    public function render(){
        $msg="";
        $number_plate=$this->number_plate;
        $vehicle=Vehicle::where('placa',$number_plate)->first();
        //$vehicle=Vehicle::where('placa','Z2B-690')->first();
        if($vehicle==null){
            $vehicle=new Vehicle();
            $msg="Vehiculo no encontrado en la base de datos";
        }
        //dd($vehicle);
        return view('livewire.control-main',compact('vehicle','number_plate','msg'));
    }
}
