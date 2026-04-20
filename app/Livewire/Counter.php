<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{

    public $count = 5;
    public $myNum = 8;

    public function render()
    {
        return view('livewire.counter');
    }

    public function increment() /* Action */
    {
        $this->count++; // modifica l'attributo pubblico => richiama la funzione render()
    }

    public function decrement()
    {
        $this->count--; // modifica l'attributo pubblico => richiama la funzione render()
    }

    public function incrementByNum($num) /* Action Parametrica */
    {

        $this->count += $num;
        /* uguale a fare 
        $this->count = $this->count + $num; */
    }
}
