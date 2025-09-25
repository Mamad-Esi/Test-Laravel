<?php

namespace App\Http\Controllers;

use App\Actions\Panel\Comment\DeleteCommentAction;
use App\Actions\Panel\Comment\IndexCommentAction;
use App\Actions\Panel\Comment\UpdateCommentAction;
use App\Enums\CommentStatuEnum;
use App\Http\Requests\UpdateCommentRequest;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{
    public function __construct()
    {
        Gate::authorize('admin');
    }

    public function index(IndexCommentAction $action, Request $request)
    {
        $result = $action->handle($request);

        return View::make('admins.comment.index', [
            'comments' => $result['comments']
        ]);
    }

    public function edit(Comment $comment)
    {
        $comment->load('post');

        return View::make('admins.comment.edit', [
            'comment' => $comment
        ]);
    }

    public function update(Comment $comment, UpdateCommentAction $action, UpdateCommentRequest $request)
    {
        $data = $request->validated();
        $result = $action->handle($data, $comment);

        return redirect()->route('comment.index')
            ->with('message', "Comment `{$result['comment']->name}` has been edited.");
    }

    public function destroy(Comment $comment, DeleteCommentAction $action)
    {
        $action->handle($comment);

        return redirect()->back()->with('message', "Comment `{$comment->name}` has been deleted.");
    }
}
