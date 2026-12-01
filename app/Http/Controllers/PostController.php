<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('user')->latest();

        if ($request->filled('type') && in_array($request->type, ['found_item', 'business_post'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('description', 'like', "%{$term}%")
                  ->orWhere('location', 'like', "%{$term}%");
            });
        }

        $posts = $query->get();

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:found_item,business_post'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2500'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'location' => ['nullable', 'string', 'max:150'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $photoPath = null;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            if (!$file->isValid()) {
                return back()
                    ->withErrors(['photo' => 'Photo upload failed: ' . $file->getErrorMessage()])
                    ->withInput();
            }

            $photoPath = $this->storePostPhoto($file);

            if (!$photoPath || !Storage::disk('uploads')->exists($photoPath)) {
                return back()
                    ->withErrors(['photo' => 'Unable to save photo to C:/unikonet_uploads. Verify folder permissions and disk config.'])
                    ->withInput();
            }
        }

        $post = Post::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['type'] === 'business_post' ? ($validated['price'] ?? null) : null,
            'location' => $validated['location'] ?? null,
            'status' => 'open',
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('posts.show', $post)->with('status', 'Post published on Uni Konet!');
    }

    public function show(Post $post)
    {
        $post->load('user');

        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'type' => ['required', 'in:found_item,business_post'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:2500'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'location' => ['nullable', 'string', 'max:150'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $photoPath = $post->photo_path;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            if (!$file->isValid()) {
                return back()
                    ->withErrors(['photo' => 'Photo upload failed: ' . $file->getErrorMessage()])
                    ->withInput();
            }

            $newPath = $this->storePostPhoto($file);

            if (!$newPath || !Storage::disk('uploads')->exists($newPath)) {
                return back()
                    ->withErrors(['photo' => 'Unable to save updated photo to C:/unikonet_uploads.'])
                    ->withInput();
            }

            if ($photoPath && Storage::disk('uploads')->exists($photoPath)) {
                Storage::disk('uploads')->delete($photoPath);
            }

            $photoPath = $newPath;
        } elseif ($request->boolean('remove_photo')) {
            if ($photoPath && Storage::disk('uploads')->exists($photoPath)) {
                Storage::disk('uploads')->delete($photoPath);
            }

            $photoPath = null;
        }

        $post->update([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['type'] === 'business_post' ? ($validated['price'] ?? null) : null,
            'location' => $validated['location'] ?? null,
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('posts.show', $post)->with('status', 'Post updated!');
    }

    public function toggleStatus(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        $nextStatus = $post->status === 'open' ? 'resolved' : 'open';
        $post->update(['status' => $nextStatus]);

        return back()->with('status', "Post marked as {$nextStatus}.");
    }

    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403);
        }

        if ($post->photo_path && Storage::disk('uploads')->exists($post->photo_path)) {
            Storage::disk('uploads')->delete($post->photo_path);
        }

        $post->delete();

        return redirect()->route('home')->with('status', 'Post deleted.');
    }

    private function storePostPhoto($file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $folder = 'posts/' . now()->format('Y/m');
        $filename = Str::uuid() . '.' . $extension;

        return (string) Storage::disk('uploads')->putFileAs($folder, $file, $filename);
    }
}