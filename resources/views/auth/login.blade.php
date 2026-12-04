@extends('layouts.guest')

@section('title', 'Log in')

@section('content')
    <h1 class="h3 mb-4">Log in</h1>

    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                autocomplete="username" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password"
                class="form-control @error('password') is-invalid @enderror"
                autocomplete="current-password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input id="remember" type="checkbox" name="remember" value="1"
                class="form-check-input" @checked(old('remember'))>
            <label for="remember" class="form-check-label">Remember me</label>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('password.request') }}">Forgot your password?</a>
            <button type="submit" class="btn btn-primary">Log in</button>
        </div>
    </form>

    <p class="mt-4 mb-0">Don't have an account? <a href="{{ route('register') }}">Sign up</a></p>
@endsection