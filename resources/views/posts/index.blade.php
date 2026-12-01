@extends('layouts.app')

@section('content')
    <section class="hero-banner">
        <div>
            <span class="hero-eyebrow">Campus Community &amp; Student Hustles</span>
            <h1 class="hero-heading">Uni Konet campus interact</h1>
            <p class="hero-copy">Recover lost-and-found items across campus or discover student business products and services—all from one simple feed.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('posts.create') }}" class="btn btn-hero-light">+ Create a Post</a>
            @guest
                <a href="{{ route('register') }}" class="btn btn-hero-outline">Join unikonet</a>
            @endguest
        </div>
    </section>

    <form method="GET" action="{{ route('home') }}" class="card filter-card">
        <div class="grid-2">
            <div class="form-group form-group-compact">
                <label class="form-label" for="search">Search posts</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search title, description, or campus spot...">
            </div>
            <div class="form-group form-group-compact">
                <label class="form-label" for="type">Category</label>
                <div class="filter-row">
                    <select id="type" name="type" class="form-control">
                        <option value="">All Posts</option>
                        <option value="found_item" @selected(request('type') === 'found_item')>Lost &amp; Found Item</option>
                        <option value="business_post" @selected(request('type') === 'business_post')>Business Product / Service</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </div>
    </form>

    <div class="grid-2">
        @forelse ($posts as $post)
            <article class="card post-card">
                @if ($post->photo_path)
                    <img src="{{ route('media.show', ['path' => $post->photo_path]) }}" alt="{{ $post->title }}" class="post-thumb">
                @endif

                <div class="post-badges">
                    <span class="badge {{ $post->type === 'found_item' ? 'badge-found' : 'badge-business' }}">
                        {{ $post->type === 'found_item' ? 'Lost & Found' : 'Business / Market' }}
                    </span>
                    <span class="badge badge-{{ $post->status }}">{{ ucfirst($post->status) }}</span>
                </div>

                <h2 class="card-title"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>

                @if ($post->type === 'business_post' && !is_null($post->price))
                    <p class="price">₦{{ number_format($post->price, 2) }}</p>
                @endif

                <div class="post-author">
                    @if ($post->user && $post->user->avatar_url)
                        <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->name }}" class="avatar avatar-sm">
                    @else
                        <div class="avatar avatar-sm avatar-fallback">{{ $post->user->initials ?? 'U' }}</div>
                    @endif
                    <div class="post-author-meta">
                        <span class="post-author-name">{{ $post->user->name ?? 'Campus Student' }}</span>
                        @if ($post->location)
                            <span class="post-author-time">📍 {{ $post->location }}</span>
                        @endif
                    </div>
                </div>

                <p class="post-excerpt">{{ \Illuminate\Support\Str::limit($post->description, 145) }}</p>

                <div class="post-footer">
                    <span class="card-meta card-meta-flush">{{ $post->created_at->diffForHumans() }}</span>
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-outline btn-sm">View Details</a>
                </div>
            </article>
        @empty
            <div class="card">
                <p class="card-meta card-meta-flush">No posts yet. Click <strong>+ Create a Post</strong> to share a found item or business offer.</p>
            </div>
        @endforelse
    </div>
@endsection