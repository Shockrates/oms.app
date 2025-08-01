<div>
    <h2>Hello, {{ $name }}!</h2>
    <input type="text" wire:model.live="name" placeholder="Type your name">
    <div>
    <h1>{{ $count }}</h1>
 
    <button wire:click="increment">+</button>
 
    <button wire:click="decrement">-</button>
</div>
</div>