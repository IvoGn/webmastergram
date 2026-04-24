@if(auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
    <span class="text-sm text-red-600">Du kannst nicht posten, deine E-Mail ist nicht verifiziert.</span>
@endif