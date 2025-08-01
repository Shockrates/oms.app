<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Message;

class MessageForm extends Component
{
       public $content = '';
       
    public function save()
    {
        if (trim($this->content) === '') return;

        Message::create(['content' => $this->content]);
        $this->content = '';
    }

    public function render()
    {
        return view('livewire.message-form', [
            'messages' => Message::latest()->get(),
        ]);
    }
}
