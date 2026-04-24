<div class="{{ $size }} rounded-full bg-gray-200 overflow-hidden flex items-center justify-center">
    @if($avatarPath)
        <img src="{{ asset('storage/'.$avatarPath) }}"
            alt="Avatar"
            class="{{ $size }} object-cover">
    @elseif($avatarUrl)
        <img src="{{ $avatarUrl }}"
            alt="Avatar"
            class="{{ $size }} object-cover">
    @else
        <span class="text-gray-500 text-sm">Kein Avatar</span>
    @endif
</div>