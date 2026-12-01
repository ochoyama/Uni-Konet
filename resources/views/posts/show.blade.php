@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $post->title }}</h1>
            <p class="page-subtitle">Posted {{ $post->created_at->diffForHumans() }}</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm">&larr; Back to Feed</a>
    </div>

    <div class="detail-grid">
        <div class="card">
            <div class="post-badges">
                <span class="badge {{ $post->type === 'found_item' ? 'badge-found' : 'badge-business' }}">
                    {{ $post->type === 'found_item' ? 'Lost & Found' : 'Business / Market' }}
                </span>
                <span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
            </div>

            @if ($post->photo_path)
                <img src="{{ route('media.show', ['path' => $post->photo_path]) }}" alt="{{ $post->title }}" class="post-detail-img">
            @endif

            @if ($post->type === 'business_post' && !is_null($post->price))
                <p class="price-lg">₦{{ number_format($post->price, 2) }}</p>
            @endif

            <div class="meta-pill-row">
                @if ($post->location)
                    <span class="meta-pill">📍 {{ $post->location }}</span>
                @endif
                <span class="meta-pill">Status: {{ ucfirst($post->status) }}</span>
            </div>

            <p class="post-body">{{ $post->description }}</p>

            @auth
                @if (auth()->id() === $post->user_id)
                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary btn-sm">Edit Post</a>
                    <div class="post-owner-actions">
                        <form action="{{ route('posts.status', $post) }}" method="POST" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline btn-sm">
                                Mark as {{ $post->status === 'open' ? 'Resolved' : 'Open' }}
                            </button>
                        </form>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger-outline btn-sm">Delete Post</button>
                        </form>
                    </div>
                @endif
            @endauth
        </div>

        <aside class="card">
            <h2 class="card-title">Posted By</h2>
            <div class="profile-summary">
                @if ($post->user && $post->user->avatar_url)
                    <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}" class="avatar avatar-sm">
                @else
                    <div class="avatar avatar-sm avatar-fallback">{{ $post->user->initials ?? 'U' }}</div>
                @endif
                <div>
                    <p><strong>{{ $post->user->name }}</strong></p>
                    <p class="card-meta card-meta-flush">{{ '@' . $post->user->username }}</p>
                </div>
            </div>

            @if ($post->user->department || $post->user->level)
                <p class="card-meta">
                    {{ $post->user->department ?? 'Campus Member' }}
                    @if ($post->user->level) · {{ $post->user->level }} @endif
                </p>
            @endif

            @if ($post->user->whatsapp)
                <p class="card-meta">WhatsApp: <strong>{{ $post->user->whatsapp }}</strong></p>
                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $post->user->whatsapp) }}" target="_blank" rel="noopener" class="btn btn-primary btn-block btn-sm">
                    Chat on WhatsApp
                </a>
            @else
                <p class="card-meta card-meta-flush">No WhatsApp number listed on this account.</p>
            @endif
        </aside>
    </div>
@endsection