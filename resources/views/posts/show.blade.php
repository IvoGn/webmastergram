<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Post von {{ $post->user->username }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto px-4">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="flex flex-col">
                    <div class="bg-black flex items-center justify-center max-h-[75vh]">
                        <img src="{{ asset('storage/'.$post->image_path) }}"
                            alt="Post"
                            class="max-h-[75vh] w-auto object-contain">
                    </div>

                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <a href="{{ route('profile.show', $post->user->username) }}"
                            class="font-semibold hover:underline">
                                {{ $post->user->username }}
                            </a>

                            <div class="text-sm text-gray-500">
                                {{ $post->created_at->format('d.m.Y H:i') }}
                            </div>
                        </div>

                        @if($post->caption)
                            <div class="text-gray-800 whitespace-pre-line">
                                {{ $post->caption }}
                            </div>
                        @endif

                        <div class="text-sm text-gray-700">
                            <span class="font-semibold">{{ $post->liked_by_count }}</span> Likes
                        </div>

                        @auth
                            <div>
                                @if($likedByMe)
                                    <form method="post" action="{{ route('posts.unlike', $post) }}">
                                        @csrf
                                        @method('delete')
                                        <x-primary-button>Unlike</x-primary-button>
                                    </form>
                                @else
                                    <form method="post" action="{{ route('posts.like', $post) }}">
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
