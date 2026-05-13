<?php
// app/Services/PostService.php

namespace App\Services;

use App\Models\Post;
use App\Events\PostPublished;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostService
{
    public function create(array $data): Post
    {
        return DB::transaction(function () use ($data) {
            $data['slug'] = Str::slug($data['title']);
            $data['user_id'] = auth()->id();

            if (isset($data['featured_image'])) {
                $data['featured_image'] = $this->uploadImage($data['featured_image']);
            }

            $post = Post::create($data);

            if (isset($data['tags'])) {
                $post->tags()->sync($data['tags']);
            }

            if ($post->status === 'published') {
                event(new PostPublished($post));
            }

            return $post;
        });
    }

    public function update(Post $post, array $data): Post
    {
        return DB::transaction(function () use ($post, $data) {
            if (isset($data['title'])) {
                $data['slug'] = Str::slug($data['title']);
            }

            if (isset($data['featured_image'])) {
                // Hapus gambar lama
                Storage::disk('public')->delete($post->featured_image);
                $data['featured_image'] = $this->uploadImage($data['featured_image']);
            }

            $post->update($data);

            if (isset($data['tags'])) {
                $post->tags()->sync($data['tags']);
            }

            return $post->fresh(['author', 'tags']);
        });
    }

    public function delete(Post $post): void
    {
        DB::transaction(function () use ($post) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $post->delete(); // Soft delete
        });
    }

    private function uploadImage($file): string
    {
        return $file->store('posts', 'public');
    }
}