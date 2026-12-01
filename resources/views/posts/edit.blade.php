@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Post</h1>
            <p class="page-subtitle">Update details for this post.</p>
        </div>
        <a href="{{ route('posts.show', $post) }}" class="btn btn-outline btn-sm">&larr; Back to Post</a>
    </div>

    <div class="card form-card">
        @if ($errors->any())
            <div class="alert alert-error" style="margin-bottom: 16px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label class="form-label" for="type">Post Type</label>
                <select id="type" name="type" class="form-control" required>
                    <option value="found_item" @selected(old('type', $post->type) === 'found_item')>Lost &amp; Found Item</option>
                    <option value="business_post" @selected(old('type', $post->type) === 'business_post')>Business Product / Service</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="title">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" class="form-control" required>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label class="form-label" for="location">Campus Location</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $post->location) }}" class="form-control">
                </div>

                <div class="form-group" id="priceField">
                    <label class="form-label" for="price">Price (₦) — Business Posts</label>
                    <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $post->price) }}" class="form-control">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="description">Description &amp; Contact Note</label>
                <textarea id="description" name="description" class="form-control" required>{{ old('description', $post->description) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label" for="photo">Post Photo (JPG, PNG, WEBP — max 4MB)</label>
                <div class="upload-box">
                    @if ($post->photo_path)
                        <img id="photoPreview" src="{{ route('media.show', ['path' => $post->photo_path]) }}" class="upload-preview" alt="{{ $post->title }}">
                        <label class="checkbox-row">
                            <input type="checkbox" id="removePhotoCheckbox" name="remove_photo" value="1" @checked(old('remove_photo'))>
                            <span>Remove current photo</span>
                        </label>
                    @else
                        <img id="photoPreview" class="upload-preview is-hidden" alt="Selected photo preview">
                    @endif
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control">
                </div>
                @error('photo')
                    <div class="alert alert-error" style="margin-top: 8px;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('type');
            const priceField = document.getElementById('priceField');
            const photoInput = document.getElementById('photo');
            const photoPreview = document.getElementById('photoPreview');
            const removeCheckbox = document.getElementById('removePhotoCheckbox');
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
                if (!file) return;

                if (removeCheckbox) {
                    removeCheckbox.checked = false;
                }

                currentObjectUrl = URL.createObjectURL(file);
                photoPreview.src = currentObjectUrl;
                photoPreview.classList.remove('is-hidden');
            });
        });
    </script>
@endsection