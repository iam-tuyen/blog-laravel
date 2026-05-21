<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $posts = Post::query()
            ->with(['author:id,name,email', 'category:id,name'])
            ->filter($request->only(['keyword', 'category_id', 'status']))
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Lấy danh sách bài viết thành công.',
            'data' => $posts,
        ]);
    }

    public function show(Post $post): JsonResponse
    {
        return response()->json([
            'message' => 'Lấy chi tiết bài viết thành công.',
            'data' => $post->load(['author:id,name,email', 'category:id,name']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $data['user_id'] = User::where('email', 'admin@example.com')->value('id') ?? User::query()->value('id');
        $data['slug'] = $this->makeUniqueSlug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $post = Post::create($data)->load(['author:id,name,email', 'category:id,name']);

        return response()->json([
            'message' => 'Tạo bài viết bằng API thành công.',
            'data' => $post,
        ], 201);
    }

    public function update(Request $request, Post $post): JsonResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $data['slug'] = $post->title === $data['title']
            ? $post->slug
            : $this->makeUniqueSlug($data['title'], $post->id);
        $data['published_at'] = $data['status'] === 'published'
            ? ($post->published_at ?? now())
            : null;

        $post->update($data);

        return response()->json([
            'message' => 'Cập nhật bài viết bằng API thành công.',
            'data' => $post->fresh()->load(['author:id,name,email', 'category:id,name']),
        ]);
    }

    public function destroy(Post $post): JsonResponse
    {
        $post->delete();

        return response()->json([
            'message' => 'Xóa bài viết bằng API thành công.',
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
