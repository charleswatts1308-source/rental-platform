@guest
    <a href="{{ route('register') }}" class="btn btn-primary btn-lg mt-2">Sign up</a>
@else
    <a href="{{ route('cases.create') }}" class="btn btn-primary btn-lg mt-2">Raise a repair case</a>
@endguest
