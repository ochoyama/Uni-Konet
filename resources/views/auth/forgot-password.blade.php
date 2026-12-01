{{-- resources/views/auth/forgot-password.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="card auth-card">
        <span class="badge badge-found" style="margin-bottom: 10px;">Account Recovery</span>
        <h1 class="card-title-lg">Forgot Password</h1>
        <p class="card-meta">Enter your Uni Konet email address and we will send you a link to reset your password.</p>

        @if (session('status'))
            <div class="alert alert-success" style="margin-bottom: 14px;">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom: 14px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control"
                    placeholder="you@example.com"
                    required
                    autofocus
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Send Password Reset Link</button>
        </form>

        <p class="auth-switch">Remembered your password? <a href="{{ route('login') }}">Back to Login</a></p>
    </div>
@endsection