<?php
// app/Http/Resources/PostResource.php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'slug'          => $this->slug,
            'excerpt'       => $this->excerpt,
            'content'       => $this->when(
                $request->routeIs('posts.show'),
                $this->content       // Kirim content hanya di halaman detail
            ),
            'status'        => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
                'color' => $this->status->color(),
            ],
            'read_time'     => $this->read_time,
            'featured_image'=> $this->featured_image
                ? asset('storage/' . $this->featured_image)
                : null,
            'published_at'  => $this->published_at?->toISOString(),
            'created_at'    => $this->created_at->toISOString(),

            // Relasi — hanya dimuat jika sudah di-eager load
            'author'        => new UserResource($this->whenLoaded('author')),
            'tags'          => TagResource::collection($this->whenLoaded('tags')),
            'comments_count'=> $this->whenCounted('comments'),

            // Permissions untuk frontend
            'can' => [
                'edit'   => $request->user()?->can('update', $this->resource),
                'delete' => $request->user()?->can('delete', $this->resource),
            ],
        ];
    }
}