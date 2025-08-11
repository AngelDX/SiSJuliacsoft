<?php

namespace App\Livewire;

use App\Livewire\Forms\VehicleForm;
use App\Models\Image;
use App\Models\Vehicle;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use WireUi\Traits\WireUiActions;

class VehicleMain extends Component{
    use WithPagination;
    use WireUiActions;
    use WithFileUploads;

    public $isOpen=false;
    public $search;
    public VehicleForm $form;
    public ?Vehicle $vehicle;

    public $isOpenUpload=false;
    public $vehicleItem,$photovehicle;

    public function render(){
        $vehicles=Vehicle::where('placa','LIKE','%'.$this->search.'%')->paginate();
        return view('livewire.vehicle-main',compact('vehicles'));
    }

    public function confirmSimple($group): void{
        $this->dialog()->confirm([
            'title'=> '¿Seguro que deseas eliminar el registro?',
            'icon'=> 'error',
            'method'=> 'destroy',
            'params'=> $group
        ]);
    }

    public function create(){
        $this->isOpen=true;
        $this->form->reset();
        $this->reset(['vehicle']);
        $this->resetValidation();
    }

    public function edit(Vehicle $vehicle){
        // dd($member);
        $this->vehicle=$vehicle;
        $this->form->fill($vehicle);
        $this->isOpen=true;
        $this->resetValidation();
    }

    public function store(){
        $this->validate();
        if(!isset($this->vehicle->id)){
            Vehicle::create($this->form->all());
            $this->notification()->send([
                'icon' => 'success',
                'title' => 'Registro creado...',
            ]);
        }else{
            $this->vehicle->update($this->form->all());
            $this->notification()->send([
                'icon' => 'success',
                'title' => 'Registro actualizado...',
            ]);
        }
        $this->reset(['isOpen']);
    }

    public function destroy(Vehicle $vehicle){
        //$member->delete();
        $vehicle->update(['active'=>false]);
        //return redirect()->route('members');
        $this->notification()->send([
            'icon' => 'info',
            'title' => 'El miembro paso al grupo inactivos',
        ]);
    }

    public function renovate(Vehicle $vehicle){
        $vehicle->update(['active'=>true]);
        $this->notification()->send([
            'icon' => 'success',
            'title' => 'Se restauró al miembro al grupo activos',
        ]);
    }

    public function updatingSearch(){
        $this->resetPage();
    }

    public function openUpload($item){
        $this->isOpenUpload=true;
        $this->vehicleItem=$item;
    }

    public function imageUpload(){
        $this->validate([
            'photovehicle' => 'required',
        ]);
        $image=Image::find($this->vehicleItem["id"]);
        $url=$this->photovehicle->store('vehicles','public');
        if(!$image){
            Image::create([
                'url'=>$url,
                'imageable_id'=>$this->vehicleItem["id"],
                'imageable_type'=>Vehicle::class
            ]);
        }else{
            $image->update([
                'url'=>$url,
            ]);
        }

        $this->isOpenUpload=false;
        $this->reset(['photovehicle']);
        $this->resetValidation();
        // return redirect()->route('admin.sales-files',$this->sales);
    }
}
