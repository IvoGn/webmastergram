<x-guest-layout>
    <div class="max-w-2xl mx-auto text-center space-y-6">
        <div class="space-y-2">
            <h1 class="text-4xl font-extrabold text-gray-900">
                Webmastergram
            </h1>
            <p class="text-gray-600">
                Teilen. Folgen. Liken.
            </p>
        </div>

        <div class="flex items-center justify-center gap-3">
            <a href="{{ route('login') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md font-semibold text-sm hover:bg-blue-700">
                Login
            </a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md font-semibold text-sm text-gray-700 hover:bg-gray-50">
                    Registrieren
                </a>
            @endif
        </div>
    </div>
</x-guest-layout>
