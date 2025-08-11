<?php

namespace App\Livewire;

use App\Models\Plate;
use Livewire\Component;
use Livewire\WithPagination;

class PlateMain extends Component{
    use WithPagination;
    public $search;

    public function render(){
        $plates=Plate::latest('id')->where('number','LIKE','%'.$this->search.'%')->paginate();
        return view('livewire.plate-main',compact('plates'));
    }
}
