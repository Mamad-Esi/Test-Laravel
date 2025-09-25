<?php

namespace App\Actions\Panel\Post;

use App\Models\Post;

class RestorePostAction
{
    public function handle(Post $post): array
    {
        $post->restore();

        return [
            'post' => $post
        ];
    }
}