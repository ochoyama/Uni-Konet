@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $foundItem->title }}</h1>
            <p class="page-subtitle">Posted by {{ $foundItem->finder->name }} ({{ '@' . $foundItem->finder->username }}) · Found at {{ $foundItem->location_found }}</p>
        </div>
        <span class="badge badge-{{ $foundItem->status }}">{{ str_replace('_', ' ', $foundItem->status) }}</span>
    </div>

    <div class="grid-2">
        <div class="card">
            @if ($foundItem->photo_path)
                <img src="{{ asset('storage/' . $foundItem->photo_path) }}" alt="{{ $foundItem->title }}" style="width: 100%; height: 240px; object-fit: cover; border-radius: 8px; margin-bottom: 14px;">
            @endif
            <p class="card-meta">Date Found: <strong>{{ $foundItem->date_found->format('M d, Y') }}</strong> · Location: <strong>{{ $foundItem->location_found }}</strong></p>
            <p style="margin-bottom: 16px;">{{ $foundItem->description }}</p>

            @auth
                @if (auth()->id() === $foundItem->user_id && $foundItem->status !== 'recovered')
                    <form action="{{ route('found-items.recover', $foundItem) }}" method="POST" class="inline-form">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline btn-sm">Mark as Recovered</button>
                    </form>
                @endif
            @endauth
        </div>

        <div class="card">
            <h2 class="card-title">Claim This Item</h2>
            @auth
                @if ($foundItem->status === 'recovered')
                    <p class="card-meta">This item has already been recovered by its owner.</p>
                @elseif (auth()->id() === $foundItem->user_id)
                    <p class="card-meta">You posted this item. Review incoming claims below.</p>
                @else
                    <form action="{{ route('found-items.claim', $foundItem) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="proof_details">Proof of Ownership</label>
                            <textarea id="proof_details" name="proof_details" class="form-control" placeholder="Share identifying marks, wallpaper/lock details, stickers, or serial hints..." required>{{ old('proof_details') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="contact_phone">Phone / WhatsApp Number</label>
                            <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', auth()->user()->whatsapp) }}" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Recovery Claim</button>
                    </form>
                @endif
            @else
                <p class="card-meta" style="margin-bottom: 12px;">Please log in to submit a recovery claim.</p>
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login to Claim</a>
            @endauth
        </div>
    </div>

    @auth
        @if (auth()->id() === $foundItem->user_id)
            <div class="card" style="margin-top: 24px;">
                <h2 class="card-title">Submitted Claims ({{ $foundItem->claims->count() }})</h2>
                @forelse ($foundItem->claims as $claim)
                    <div style="border-top: 1px solid var(--border); padding-top: 14px; margin-top: 14px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                            <strong>{{ $claim->claimant->name }} ({{ $claim->contact_phone }})</strong>
                            <span class="badge badge-{{ $claim->status }}">{{ $claim->status }}</span>
                        </div>
                        <p style="margin: 8px 0 10px;">{{ $claim->proof_details }}</p>
                        @if ($claim->status === 'pending')
                            <form action="{{ route('claims.review', $claim) }}" method="POST" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="decision" value="approved">
                                <button type="submit" class="btn btn-primary btn-sm">Approve &amp; Mark Recovered</button>
                            </form>
                            <form action="{{ route('claims.review', $claim) }}" method="POST" class="inline-form">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="decision" value="rejected">
                                <button type="submit" class="btn btn-outline btn-sm">Reject</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="card-meta" style="margin-top: 10px;">No claims submitted yet.</p>
                @endforelse
            </div>
        @endif
    @endauth
@endsection