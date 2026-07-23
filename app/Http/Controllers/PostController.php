<?php
namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('backend.pages.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('backend.pages.posts.create');
    }

    public function store(Request $request)
    {
        // 1. Validate the new fields
        $request->validate([
            'title'     => 'required|string|max:255',
            'status'    => 'required|in:active,inactive',
            'publisher' => 'required|string|max:255',
            'url'       => 'nullable|string|max:255|unique:posts,url',
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // Max 2MB
            'content'   => 'required|string', // TinyMCE sends HTML here
        ]);

        // 2. Prepare data
        $data = $request->only(['title', 'status', 'publisher', 'content']);

        // 3. Auto-generate URL (slug) from title if not provided
        $data['url'] = $request->filled('url') ? Str::slug($request->url) : Str::slug($request->title);

        // 4. Handle Image Upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        // 5. Save to database
        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function show(Post $post)
    {
        return view('backend.pages.posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('backend.pages.posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        // 1. Validate (ignore current post's URL for unique check)
        $request->validate([
            'title'     => 'required|string|max:255',
            'status'    => 'required|in:active,inactive',
            'publisher' => 'required|string|max:255',
            'url'       => 'nullable|string|max:255|unique:posts,url,' . $post->id,
            'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'content'   => 'required|string',
        ]);

        // 2. Prepare data
        $data = $request->only(['title', 'status', 'publisher', 'content']);
        $data['url'] = $request->filled('url') ? Str::slug($request->url) : Str::slug($request->title);

        // 3. Handle Image Update
        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        // 4. Update database
        $post->update($data);

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        // Delete image from storage when post is deleted
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}