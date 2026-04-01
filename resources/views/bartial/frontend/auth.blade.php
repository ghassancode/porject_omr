@if (Route::has('login'))

    @auth
        <a href="{{ url('/dashboard') }}" class="">
            Dashboard
        </a>
    @else
        <a href="{{ route('login') }}" class="">
            Log in
        </a>

        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="">
                Register
            </a>
        @endif
    @endauth

@endif

@if (Route::has('login'))
    <div class="h-14.5 hidden lg:block"></div>
@endif
