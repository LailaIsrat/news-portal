@extends('layouts.guest')

@section('title', 'Forgot password')

@section('content')
    <h1 class="h3 mb-4">Forgot password</h1>
    <p>Enter your email address and we'll send you a password reset link.</p>

    @if (session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                class="form-control @error('email') is-invalid @enderror"
                autocomplete="email" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Send password reset link</button>
    </form>

    <p class="mt-4 mb-0"><a href="{{ route('login') }}">Back to log in</a></p>
@endsection
