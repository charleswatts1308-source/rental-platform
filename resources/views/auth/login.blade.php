@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header text-white" style="background-color: #047857;">
                <h4 class="mb-0">Login to Your Account</h4>
            </div>
            <div class="card-body p-4">
                {{-- Redirect Notice. The contact form gets its own wording: someone
                     bounced from there was trying to SEND something, not read a
                     members page, and a landlord arriving this way must not be told
                     to register. The enquiry address is deliberately NOT printed
                     here — a public page gets scraped; the letter carries it. --}}
                @php
                    $intendedPath = rtrim(parse_url(session('url.intended', ''), PHP_URL_PATH) ?? '', '/');
                @endphp
                @if ($intendedPath === '/contact')
                    <div class="alert alert-warning mb-3" role="alert">
                        <strong>Sending us a message</strong><br>
                        Our contact form is for signed-in members — it keeps out automated spam. Please login or <a href="{{ route('register') }}">register</a>.
                        <p class="mb-0 mt-2">If you are a landlord, the letter you received tells you how to reach us.</p>
                    </div>
                @elseif (session()->has('url.intended'))
                    <div class="alert alert-warning mb-3" role="alert">
                        <strong>Members Only</strong><br>
                        We reserve these pages for members, so please login or <a href="{{ route('register') }}">register</a>.
                    </div>
                @endif

                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert alert-success mb-3" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                               name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                               name="password" required autocomplete="current-password">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                        <label class="form-check-label" for="remember_me">
                            Remember me
                        </label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-decoration-none">
                                Forgot your password?
                            </a>
                        @endif

                        <button type="submit" class="btn btn-primary">
                            Log in
                        </button>
                    </div>

                    <div class="text-center mt-3">
                        <p class="mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-decoration-none">Register here</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
