@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Create a Campus Post</h1>
            <p class="page-subtitle">Posting as <strong>{{ auth()->user()->name }}</strong> — attach a clear photo so students can recognize items or products.</p>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm">&larr; Back to Feed</a>
    </div>

    <div class="card form-card">
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom: 16px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-label" for="type">Post Type</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="found_item" @selected(old('type') === 'found_item')>Lost &amp; Found Item</option>
                    <option value="business_post" @selected(old('type') === 'business_post')>Business Product / Service</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="title">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" class="form-control" placeholder="e.g. Found Student ID Card or Homemade Shawarma" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="location">Campus Location</label>
                    <input type="text" id="location" name="location" value="{{ old('location') }}" class="form-control" placeholder="e.g. Main Library, Hostel B, Faculty Gate">
                </div>

                <div class="form-group" id="priceField">
                    <label class="form-label" for="price">Price (₦) — Business Posts</label>
                    <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price') }}" class="form-control" placeholder="e.g. 2500">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description &amp; Contact Note</label>
                <textarea id="description" name="description" class="form-control" placeholder="Include clear details so students can verify an item or reach out about your product/service..." required>{{ old('description') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="photo">Attach Photo (JPG, PNG, WEBP — max 4MB)</label>
                <div class="upload-box">
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control">
                    <img id="photoPreview" class="upload-preview is-hidden" alt="Selected photo preview">
                </div>
                @error('photo')
                    <div class="alert alert-error" style="margin-top: 8px;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-coral btn-block">Publish Post</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('type');
            const priceField = document.getElementById('priceField');
            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photoPreview');
            let currentObjectUrl = null;

            function syncPriceVisibility() {
                priceField.style.display = typeSelect.value === 'business_post' ? 'block' : 'none';
            }
            typeSelect.addEventListener('change', syncPriceVisibility);
            syncPriceVisibility();

            photoInput.addEventListener('change', function () {
                if (currentObjectUrl) {
                    URL.revokeObjectURL(currentObjectUrl);
                    currentObjectUrl = null;
                }

                const file = this.files && this.files[0];
                if (!file) {
                    photoPreview.classList.add('is-hidden');
                    photoPreview.removeAttribute('src');
                    return;
                }

                currentObjectUrl = URL.createObjectURL(file);
                photoPreview.src = currentObjectUrl;
                photoPreview.classList.remove('is-hidden');
            });
        });
    </script>
@endsection