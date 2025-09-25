<?php

namespace App\Actions\Panel\Post;

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StorePostAction
{
    public function handle(array $data)
    {
        $slug = Str::slug($data['title']);
        if (Post::where('slug', $slug)->count())
            $slug = $slug . "-" . uniqid();

        /** @var User  */
        $user = Auth::user();

        $thumbnail = $data['thumbnail']->store();

        $post = $user->posts()->create([
            'title' => $data['title'],
            'slug' => $slug,
            'content' => $data['content'],
            'status' => $data['status'] == 'active' ? true : false,
            'thumbnail' => "storage/{$thumbnail}"
        ]);

        $post->categories()->attach($data['categories']);

        return [
            'post' => $post,
        ];
    }
}