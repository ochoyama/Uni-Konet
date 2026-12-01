@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Report a Found Item</h1>
            <p class="page-subtitle">Share where and when you found the item so the owner can prove ownership.</p>
        </div>
        <a href="{{ route('found-items.index') }}" class="btn btn-outline">Back to Lost &amp; Found</a>
    </div>

    <div class="card" style="max-width: 680px;">
        <form action="{{ route('found-items.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label" for="title">Item Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control" placeholder="e.g. Black Tecno Spark Charger or Blue Umbrella" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="location_found">Campus Location Found</label>
                    <input type="text" id="location_found" name="location_found" value="{{ old('location_found') }}" class="form-control" placeholder="e.g. Central Library 2nd Floor" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="date_found">Date Found</label>
                    <input type="date" id="date_found" name="date_found" value="{{ old('date_found', now()->toDateString()) }}" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description (hold back one secret detail to verify the owner)</label>
                <textarea id="description" name="description" class="form-control" placeholder="Describe the item generally and note how/where the owner can reach you..." required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="photo">Photo (optional, max 2MB)</label>
                <input type="file" id="photo" name="photo" accept="image/*" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Publish Found Item</button>
        </form>
    </div>
@endsection