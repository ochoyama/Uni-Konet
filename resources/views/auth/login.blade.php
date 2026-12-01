{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="card auth-card">
        <span class="badge badge-found" style="margin-bottom: 10px;">Welcome Back</span>
        <h1 class="card-title-lg">Login to Uni Konet</h1>
        <p class="card-meta">Sign in to post found items, share business offers, and more</p>

        @if (session('status'))
            <div class="alert alert-success" style="margin-bottom: 14px;">{{ session('status') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <div class="form-group">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <label class="form-label" for="password" style="margin-bottom: 0;">Password</label>
                   
                </div>
                <input type="password" id="password" name="password" class="form-control" required style="margin-top: 6px;">
                
                @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" style="font-size: 0.875rem; font-weight: 500;">Forgot password?</a>
                    @endif
            </div>
            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>

        <p class="auth-switch">New to Uni Konet? <a href="{{ route('register') }}">Create a student account</a></p>
    </div>
@endsection