<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'slug' => $this->slug,
            'status' => $this->status? 'active' : 'inactive',
            'thumbnail' => asset($this->thumbnail),
            'created_at' => $this->created_at->format('d M Y - l'),
            'user' => $this->whenLoaded('user', $this->user->fullname),
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
