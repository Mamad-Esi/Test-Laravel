<?php

namespace App\Actions\Template;

use App\Enums\CommentStatuEnum;
use App\Models\Post;

class SinglePageAction
{
    public function handle(string $slug): array
    {
        return [
            'post' => $this->getPost($slug)
        ];
    }

    private function getPost(string $slug)
    {
        return Post::where('slug', $slug)
            ->where('status', true)
            ->with([
                'user', 
                'categories', 
                'comments' => fn($query) => $query->where('status', CommentStatuEnum::ACCEPT)
            ])->firstOrFail();
    }
}