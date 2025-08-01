<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Message;

class MessageItem extends Component
{
    public Message $message;
    
    public function render()
    {
        return view('livewire.message-item');
    }
}
