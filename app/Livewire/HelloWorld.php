<?php

namespace App\Livewire;

use Livewire\Component;

class HelloWorld extends Component
{
  
    public $name = '';

    public $count = 10;
 
    public function increment()
    {
        $this->count++;
    }
    
    public function decrement()
    {
        $this->count--;
    }
    public function render()
    {
        return view('livewire.hello-world');
    }
}
