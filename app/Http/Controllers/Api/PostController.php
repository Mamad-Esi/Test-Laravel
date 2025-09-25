<?php

namespace App\Http\Controllers\Api;

use App\Actions\Panel\Post\ChangePostAction;
use App\Actions\Panel\Post\DeletePostAction;
use App\Actions\Panel\Post\ForceDeletePostAction;
use App\Actions\Panel\Post\IndexPostAction;
use App\Actions\Panel\Post\RestorePostAction;
use App\Actions\Panel\Post\StorePostAction;
use App\Actions\Panel\Post\UpdatePostAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostCollection;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Response;

class PostController extends Controller
{
    public function index(IndexPostAction $action, Request $request)
    {
        Gate::authorize('viewAny', Post::class);

        $result = $action->handel($request);

        return Response::make([
            'posts' => PostCollection::make($result['posts'])
        ]);
    }

    public function store(StorePostAction $action, StorePostRequest $request)
    {
        $data = $request->validated();
        $result = $action->handle($data);

        return Response::json([
            "post" => PostResource::make($result['post']),
            'message' => "post `{$result['post']->title}` has been created."
        ]);
    }

    public function update(Post $post, UpdatePostAction $action, UpdatePostRequest $request)
    {
        $data = $request->validated();

        $result = $action->handle($data, $post);

        return Response::json([
            "post" => $result['post'],
            'message' => "post `{$result['post']->title}` has been updated."
        ]);
    }

    public function destroy(Post $post, DeletePostAction $action)
    {
        Gate::authorize('delete', $post);

        $action->handle($post);

        return Response::json([
            'message' => "post `{$post->title}` has been deleted."
        ]);
    }

    public function change(Post $post, ChangePostAction $action)
    {
        Gate::authorize('change', $post);

        $action->handle($post);

        return Response::json([
            'message' => "post `{$post->title}` has been changed."
        ]);
    }

    public function forceDelete(int $id, ForceDeletePostAction $action)
    {
        $post = Post::onlyTrashed()->where('id', $id)
            ->firstOrFail();

        Gate::authorize('forceDelete', $post);

        $action->handle($post);

        return Response::json([
            'message' => "post `{$post->title}` has been force deleted."
        ]);
    }

    public function restore(int $id, RestorePostAction $action)
    {
        $post = Post::onlyTrashed()->where('id', $id)
            ->firstOrFail();

        Gate::authorize('restore', $post);

        $action->handle($post);
        
        return Response::json([
            'message' => "post `{$post->title}` has been force restored."
        ]);
    }


}
