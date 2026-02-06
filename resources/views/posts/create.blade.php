<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Neuer Post
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                <form method="post" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div>
                        <x-input-label for="image" value="Bild" />
                        <input id="image" name="image" type="file" accept="image/*" required>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    <div class="mt-4">
                        <x-input-label for="caption" value="Beschreibung" />
                        <textarea id="caption" name="caption"
                            class="mt-1 block w-full border-gray-300 rounded-md"
                            rows="4">{{ old('caption') }}</textarea>
                        <x-input-error :messages="$errors->get('caption')" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <x-primary-button>Posten</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
