{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="card auth-card">
        <span class="badge badge-business" style="margin-bottom: 10px;">Campus Account</span>
        <h1 class="card-title-lg">Create Uni Konet Account</h1>
        <p class="card-meta">Enter your real name or your business name as your account display name.</p>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="name">Your Name or Business Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="department">Department</label>
                    <input type="text" id="department" name="department" value="{{ old('department') }}" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="level">Level</label>
                    <input type="text" id="level" name="level" value="{{ old('level') }}" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="whatsapp">WhatsApp Number</label>
                <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" class="form-control">
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
            </div>

            <button type="submit" class="btn btn-coral btn-block">Create Account</button>
        </form>

        <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Login here</a></p>
    </div>
@endsection