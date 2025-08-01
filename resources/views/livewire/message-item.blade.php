<div class="bg-gray-100 rounded px-4 py-2 shadow text-gray-800">
    {{ $message->content }}
    <span class="text-sm text-gray-500 float-right">{{ $message->created_at->format('H:i:s') }}</span>
</div>
