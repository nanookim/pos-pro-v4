<?php
// app/Http/Controllers/PostController.php

namespace App\Http\Controllers;

use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function __construct(
        private readonly PostService $postService
    ) {}

    public function index(): Response
    {
        $posts = Post::query()
            ->with(['author', 'tags'])           // eager load
            ->withCount('comments')
            ->filter(request()->only(['search', 'status', 'tag']))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Posts/Index', [
            'posts' => PostResource::collection($posts),
            'filters' => request()->only(['search', 'status', 'tag']),
        ]);
    }

    public function show(Post $post): Response
    {
        // Authorize via Policy
        $this->authorize('view', $post);

        $post->load(['author', 'tags', 'comments.user']);

        return Inertia::render('Posts/Show', [
            'post' => new PostResource($post),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Posts/Create');
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $post = $this->postService->create($request->validated());

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Post berhasil dibuat!');
    }

    public function edit(Post $post): Response
    {
        $this->authorize('update', $post);

        return Inertia::render('Posts/Edit', [
            'post' => new PostResource($post),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);
        $this->postService->update($post, $request->validated());

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Post berhasil diupdate!');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);
        $this->postService->delete($post);

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post berhasil dihapus!');
    }
}