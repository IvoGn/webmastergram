<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Profil: {{ $user->username }}
            </h2>

            <x-email-verification-warning />

            @if(auth()->id() === $user->id)
            <a href="{{ route('posts.create') }}"
               class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md
                      font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition">
                Neuer Post
            </a>
            @endif
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">Post erfolgreich erstellt!</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center gap-6">
                    <x-user-avatar :avatar-path="$user->avatar_path" :avatar-url="$user->avatar_url" />

                    <div class="flex-1">
                        <div class="text-lg font-semibold">{{ $user->username }}</div>

                        @auth
                            @if(auth()->id() !== $user->id)
                                <div class="mt-3">
                                    @if($isFollowing)
                                        <form method="post" action="{{ route('follow.destroy', $user) }}">
                                            @csrf
                                            @method('delete')

                                            <button type="submit"
                                                class="inline-flex items-center px-4 py-2
                                                       border border-gray-300 rounded-md
                                                       font-semibold text-xs text-gray-700 uppercase tracking-widest
                                                       hover:bg-gray-50 transition">
                                                Unfollow
                                            </button>
                                        </form>
                                    @else
                                        <form method="post" action="{{ route('follow.store', $user) }}">
                                            @csrf

                                            <button type="submit"
                                                class="inline-flex items-center px-4 py-2
                                                       bg-blue-600 border border-transparent rounded-md
                                                       font-semibold text-xs text-white uppercase tracking-widest
                                                       hover:bg-blue-700 transition">
                                                Follow
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        @endauth

                        <div class="mt-3 flex gap-6 text-sm">
                            <div><span class="font-semibold">{{ $user->posts_count }}</span> Posts</div>
                            <div><span class="font-semibold">{{ $user->followers_count }}</span> Follower</div>
                            <div><span class="font-semibold">{{ $user->following_count }}</span> Following</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Posts</h3>

                @if($posts->count() === 0)
                    <p class="text-sm text-gray-600">Noch keine Posts.</p>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach($posts as $post)
                            <a href="{{ route('posts.show', $post) }}" class="block">
                                <div class="bg-gray-100 rounded overflow-hidden h-56">
                                    <img src="{{ asset('storage/'.$post->image_path) }}"
                                        alt="Post"
                                        class="w-full h-full object-cover">
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
