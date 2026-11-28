<br>
@auth
    <a href="{{ route('cases.create') }}" class="btn btn-primary btn-lg mb-4">Start a Repair Case</a>
@else
    <a href="{{ route('register') }}" class="btn btn-primary btn-lg mb-4">Sign Up</a>
@endauth
