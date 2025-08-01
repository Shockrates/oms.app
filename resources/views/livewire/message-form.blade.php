<div class="p-4 max-w-md mx-auto">
    <input wire:model.live="content" wire:keydown.enter="save"
           class="border rounded px-3 py-2 w-full"
           placeholder="Type and press Enter..." />

    <div class="mt-4 space-y-2">
        @foreach ($messages as $message)
            <livewire:message-item :message="$message" :key="$message->id" />
        @endforeach
    </div>
</div>
