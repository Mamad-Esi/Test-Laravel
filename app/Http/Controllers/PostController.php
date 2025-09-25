<?php

namespace App\Http\Controllers;

use App\Actions\Panel\Post\ChangePostAction;
use App\Actions\Panel\Post\DeletePostAction;
use App\Actions\Panel\Post\ForceDeletePostAction;
use App\Actions\Panel\Post\IndexPostAction;
use App\Actions\Panel\Post\RestorePostAction;
use App\Actions\Panel\Post\StorePostAction;
use App\Actions\Panel\Post\UpdatePostAction;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostCollection;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(IndexPostAction $action, Request $request)
    {
        Gate::authorize('viewAny', Post::class);

        $result = $action->handel($request);

        return View::make('admins.post.index', [
            'posts' => PostCollection::make($result['posts'])
        ]);
    }

    public function create()
    {
        Gate::authorize('create', Post::class);

        $categories = Category::all(['id', 'name']);

        return View::make('admins.post.create', [
            'categories' => $categories
        ]);
    }

    public function store(StorePostAction $action, StorePostRequest $request)
    {
        $data = $request->validated();
        $result = $action->handle($data);

        return redirect()->route('post.index')
            ->with('message', "post `{$result['post']->title}` has been created.");
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        $post->load('categories');

        $categories = Category::all(['id', 'name']);

        return View::make('admins.post.edit', [
            'post' => $post,
            'categories' => $categories
        ]);
    }

    public function update(Post $post, UpdatePostAction $action, UpdatePostRequest $request)
    {
        $data = $request->validated();

        $result = $action->handle($data, $post);

        return redirect()->route('post.index')
            ->with('message', "post `{$result['post']->title}` has been updated.");
    }

    public function destroy(Post $post, DeletePostAction $action)
    {
        Gate::authorize('delete', $post);

        $action->handle($post);

        return redirect()->back()->with('message', "post `{$post->title}` has been deleted.");
    }

    public function change(Post $post, ChangePostAction $action)
    {
        Gate::authorize('change', $post);

        $action->handle($post);

        return redirect()->back()->with('message', "post `{$post->title}` has been changed.");
    }

    public function restore(int $id, RestorePostAction $action)
    {
        $post = Post::onlyTrashed()->where('id', $id)
            ->firstOrFail();

        Gate::authorize('restore', $post);

        $action->handle($post);

        return redirect()->back()->with('message', "post `{$post->title}` has been restored.");
    }

    public function forceDelete(int $id, ForceDeletePostAction $action)
    {
        $post = Post::onlyTrashed()->where('id', $id)
            ->firstOrFail();

        Gate::authorize('forceDelete', $post);

        $action->handle($post);

        return redirect()->back()->with('message', "post `{$post->title}` has been force deleted.");
    }
}
