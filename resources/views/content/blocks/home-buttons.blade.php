@guest
    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Sign Up</a>

    <p class="text-muted small mt-3 mb-0">
        Already with us? <a href="{{ route('login') }}">Log in</a>.
    </p>
@else
    <a href="{{ route('cases.create') }}" class="btn btn-primary btn-lg">Raise a repair case</a>
@endguest
