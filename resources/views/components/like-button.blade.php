@auth
    <div>
        @if($liked)
            <form method="post" action="{{ route('posts.unlike', $postId) }}">
                @csrf
                @method('delete')
                <x-primary-button>Unlike</x-primary-button>
            </form>
        @else
            <form method="post" action="{{ route('posts.like', $postId) }}">
                @csrf
                <x-primary-button>Like</x-primary-button>
            </form>
        @endif
    </div>
@endauth

@guest
    <div class="text-sm text-gray-600">
        Zum Liken bitte einloggen.
    </div>
@endguest