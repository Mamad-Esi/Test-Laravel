<?php

namespace App\Actions\Panel\Post;

use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UpdatePostAction
{
    public function handle(array $data, Post $post): array
    {
        $thumbnail = $post->thumbnail;
        if ($data['thumbnail']) {
            $thumbnail = 'storage/' . $data['thumbnail']->store();
            Storage::disk('public')->delete( Str::of($post->thumbnail)->replace('storage/', ''));
        }

        $slug = Str::slug($data['title']);
        if (Post::where('slug', $slug)->where('id', '<>', $post->id)->count())
            $slug = $slug . "-" . uniqid();

        $post->update([
            'title' => $data['title'],
            'slug' => $slug,
            'content' => $data['content'],
            'status' => $data['status'] == 'active' ? true : false,
            'thumbnail' => $thumbnail
        ]);

        $post->categories()->sync($data['categories']);

        $post->refresh();

        return [
            'post' => $post
        ];
    }
}