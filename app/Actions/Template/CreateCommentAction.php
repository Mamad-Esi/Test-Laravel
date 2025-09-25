<?php

namespace App\Actions\Template;

use App\Enums\CommentStatuEnum;
use App\Models\Post;
use App\Models\User;
use App\Notifications\CommentNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class CreateCommentAction
{
    public function handle(string $slug, array $data, string $throttleKey): array
    {
        if (RateLimiter::tooManyAttempts($throttleKey, 2)) {
            throw ValidationException::withMessages([
                'name' => [__('Too many login attempts. Please try again in :seconds seconds.', [
                    'seconds' => RateLimiter::availableIn($throttleKey)
                ])],
            ]);
        }

        RateLimiter::hit($throttleKey, 60); // count failed attempt

        $post = Post::where('status', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $data['status'] = CommentStatuEnum::PENDING;
        $comment = $post->comments()->create($data);

        $user = User::find(1);
        Notification::send($user, new CommentNotification($comment));

        return [
            'comment' => $comment,
            'message' => "Comment was posted and show after accept by admin."
        ];
    }
}