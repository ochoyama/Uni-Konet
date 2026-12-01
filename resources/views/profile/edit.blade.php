@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Profile</h1>
            <p class="page-subtitle">Update your account details and profile picture shown on your campus posts.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm">&larr; Back to Feed</a>
    </div>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label class="form-label">Current Profile Picture</label>
                <div class="profile-summary">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="avatar avatar-md">
                    @else
                        <div class="avatar avatar-md avatar-fallback">{{ $user->initials }}</div>
                    @endif
                    <div>
                        <p><strong>{{ $user->name }}</strong></p>
                        <p class="card-meta card-meta-flush">{{ '@' . $user->username }}</p>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="avatar">Upload New Profile Picture (JPG, PNG, WEBP — max 3MB)</label>
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/jpeg,image/png,image/webp"
                    class="form-control"
                >
                @error('avatar')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            @if ($user->avatar_path)
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remove_avatar" value="1" @checked(old('remove_avatar'))>
                        Remove current profile picture
                    </label>
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    class="form-control"
                    required
                >
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    class="form-control"
                    required
                >
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="department">Department</label>
                    <input
                        type="text"
                        id="department"
                        name="department"
                        value="{{ old('department', $user->department) }}"
                        class="form-control"
                        placeholder="e.g. Computer Science"
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="level">Level</label>
                    <input
                        type="text"
                        id="level"
                        name="level"
                        value="{{ old('level', $user->level) }}"
                        class="form-control"
                        placeholder="e.g. 400L"
                    >
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="whatsapp">WhatsApp Number</label>
                <input
                    type="text"
                    id="whatsapp"
                    name="whatsapp"
                    value="{{ old('whatsapp', $user->whatsapp) }}"
                    class="form-control"
                    placeholder="e.g. 08012345678"
                >
            </div>

            <button type="submit" class="btn btn-primary">Save Profile</button>
        </form>
    </div>
@endsection