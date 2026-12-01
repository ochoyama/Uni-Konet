@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Student Profile</h1>
            <p class="page-subtitle">Set your account name to your real name or business name—it appears on every post you share.</p>
        </div>
        <a href="{{ route('posts.create') }}" class="btn btn-coral btn-sm">+ Create Post</a>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="profile-summary">
                <div class="avatar-badge">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div>
                    <h2 class="card-title card-meta-flush">{{ $user->name }}</h2>
                    <p class="card-meta card-meta-flush">{{ '@' . $user->username }} · {{ $user->email }}</p>
                </div>
            </div>

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label class="form-label" for="name">Account / Business Display Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" class="form-control" required>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="department">Department</label>
                        <input type="text" id="department" name="department" value="{{ old('department', $user->department) }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="level">Level</label>
                        <input type="text" id="level" name="level" value="{{ old('level', $user->level) }}" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="whatsapp">WhatsApp Number</label>
                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $user->whatsapp) }}" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
            </form>
        </div>

        <div class="card">
            <h2 class="card-title">My Posts ({{ $user->posts->count() }})</h2>
            <p class="card-meta">Quick links to your lost-and-found items and business listings.</p>

            @forelse ($user->posts as $post)
                <div class="profile-item-row">
                    <div>
                        <a href="{{ route('posts.show', $post) }}"><strong>{{ $post->title }}</strong></a>
                        <p class="card-meta card-meta-sub">{{ $post->type === 'found_item' ? 'Lost & Found' : 'Business / Market' }}</p>
                    </div>
                    <span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                </div>
            @empty
                <p class="card-meta card-meta-flush">You haven't created any posts yet.</p>
            @endforelse
        </div>
    </div>
@endsection