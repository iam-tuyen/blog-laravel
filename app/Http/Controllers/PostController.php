<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['keyword', 'category_id', 'status']);

        $posts = Post::query()
            ->with(['author', 'category'])
            ->filter($filters)
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('posts.index', [
            'posts' => $posts,
            'categories' => Category::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('posts.create', [
            'post' => new Post(['status' => 'draft']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);
        $data['user_id'] = Auth::id();
        $data['slug'] = $this->makeUniqueSlug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        Post::create($data);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Đã thêm bài viết mới.');
    }

    public function show(Post $post): View
    {
        return view('posts.show', [
            'post' => $post->load(['author', 'category']),
        ]);
    }

    public function edit(Post $post): View
    {
        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validatePost($request);
        $data['slug'] = $post->title === $data['title']
            ? $post->slug
            : $this->makeUniqueSlug($data['title'], $post->id);
        $data['published_at'] = $data['status'] === 'published'
            ? ($post->published_at ?? now())
            : null;

        $post->update($data);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Đã cập nhật bài viết.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Đã xóa bài viết.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);
    }

    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $count = 2;

        while (
            Post::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$count}";
            $count++;
        }

        return $slug;
    }
}
