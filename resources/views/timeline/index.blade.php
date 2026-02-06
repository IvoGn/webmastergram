<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Timeline</h2>

            @if(auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <span class="text-sm text-red-600">Du kannst nicht posten, deine E-Mail ist nicht verifiziert.</span>
            @endif

            <form method="GET" action="{{ route('timeline') }}" class="flex gap-2 items-center">
                <input name="q"
                    value="{{ $q ?? '' }}"
                    class="border-gray-300 rounded-md w-56"
                    placeholder="User suchen...">

                <button type="submit"
                        class="px-4 py-2 border rounded-md text-sm">
                    Suchen
                </button>

                @if(!empty($q))
                    <a href="{{ route('timeline') }}" class="text-sm underline text-gray-600">Zurücksetzen</a>
                @endif
            </form>

            <a href="{{ route('profile.show', auth()->user()->username) }}"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md
                        font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                    Mein Profil
            </a>

            <a href="{{ route('posts.create') }}"
               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md
                      font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                Neuer Post
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-6">

                {{-- Feed --}}
                <div class="md:col-span-2 space-y-6">
                    @if($posts->count() === 0)
                        <div class="bg-white p-6 shadow sm:rounded-lg">
                            <p class="text-sm text-gray-600">Noch keine Posts in deiner Timeline.</p>
                        </div>
                    @else
                        @foreach($posts as $post)
                            <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                                <a href="{{ route('posts.show', $post) }}" class="block">
                                    <div class="bg-black flex justify-center">
                                        <img src="{{ asset('storage/'.$post->image_path) }}"
                                             alt="Post"
                                             class="w-full max-h-[70vh] object-contain">
                                    </div>
                                </a>

                                <div class="p-4 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <a class="font-semibold hover:underline"
                                           href="{{ route('profile.show', $post->user->username) }}">
                                            {{ $post->user->username }}
                                        </a>
                                        <span class="text-sm text-gray-500">
                                            {{ $post->created_at->format('d.m.Y H:i') }}
                                        </span>
                                    </div>

                                    @if($post->caption)
                                        <div class="text-gray-800 whitespace-pre-line">
                                            {{ $post->caption }}
                                        </div>
                                    @endif

                                    <div class="text-sm text-gray-700">
                                        <span class="font-semibold">{{ $post->liked_by_count }}</span> Likes
                                    </div>

                                    @if($post->liked_by_me)
                                        <form method="post" action="{{ route('posts.unlike', $post) }}" class="mt-2">
                                            @csrf
                                            @method('delete')
                                            <x-primary-button>Unlike</x-primary-button>
                                        </form>
                                    @else
                                        <form method="post" action="{{ route('posts.like', $post) }}" class="mt-2">
                                            @csrf
                                            <x-primary-button>Like</x-primary-button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <div>
                            {{ $posts->links() }}
                        </div>
                    @endif
                </div>

                {{-- Sidebar --}}
                <div class="space-y-6">
                    @if(!empty($q))
                        <div class="bg-white p-6 shadow sm:rounded-lg">
                            <h3 class="font-semibold mb-4">Suchergebnisse</h3>

                            @if($searchResults->count() === 0)
                                <p class="text-sm text-gray-600">Keine Nutzer gefunden.</p>
                            @else
                                <div class="space-y-3">
                                    @foreach($searchResults as $u)
                                        <div class="flex items-center justify-between">
                                            <a class="font-semibold hover:underline"
                                            href="{{ route('profile.show', $u->username) }}">
                                                {{ $u->username }}
                                            </a>

                                            @if($u->avatar_path)
                                                <img src="{{ asset('storage/'.$u->avatar_path) }}"
                                                    class="h-8 w-8 rounded-full object-cover" alt="Avatar">
                                            @elseif($u->avatar_url)
                                                <img src="{{ $u->avatar_url }}"
                                                    class="h-8 w-8 rounded-full object-cover" alt="Avatar">
                                            @else
                                                <div class="h-8 w-8 rounded-full bg-gray-200"></div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="bg-white p-6 shadow sm:rounded-lg">
                        <h3 class="font-semibold mb-4">Du folgst</h3>

                        @if($following->count() === 0)
                            <p class="text-sm text-gray-600">Du folgst noch niemandem.</p>
                        @else
                            <div class="space-y-2">
                                @foreach($following as $u)
                                    <a class="block hover:underline"
                                       href="{{ route('profile.show', $u->username) }}">
                                        {{ $u->username }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
