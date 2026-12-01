{{-- resources/views/auth/reset-password.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="card auth-card">
        <span class="badge badge-found" style="margin-bottom: 10px;">Security Update</span>
        <h1 class="card-title-lg">Reset Password</h1>
        <p class="card-meta">Choose a strong new password (at least 8 characters) for your Uni Konet account.</p>

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom: 14px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $email) }}"
                    class="form-control"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password">New Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimum 8 characters"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirm New Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Re-enter new password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
        </form>

        <p class="auth-switch"><a href="{{ route('login') }}">Return to Login</a></p>
    </div>
@endsection