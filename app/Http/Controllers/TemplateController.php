<?php

namespace App\Http\Controllers;

use App\Actions\Template\BlogPageAction;
use App\Actions\Template\CategoryPageAction;
use App\Actions\Template\CreateCommentAction;
use App\Actions\Template\HomePageAction;
use App\Actions\Template\SearchPageAction;
use App\Actions\Template\SinglePageAction;
use App\Http\Requests\Template\StoreCommentRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\PostCollection;
use App\Http\Resources\PostResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;

class TemplateController extends Controller
{
    public function home(HomePageAction $action)
    {
        $result = $action->handle();

        return View::make('templates.home', $result);
    }

    public function blog(BlogPageAction $action, Request $request)
    {
        $result = $action->handle($request);
        
        return View::make('templates.blog', [
            'posts' => $result['posts'],
        ]);
    }

    public function category(Category $category, CategoryPageAction $action, Request $request)
    {
        $result = $action->handle($category, $request);

        return View::make('templates.category', [
            'category' => CategoryResource::make($category),
            'posts' => PostCollection::make($result['posts']),
        ]);
    }

    public function search(SearchPageAction $action, Request $request)
    {
        if (!$request->filled('word'))
            return Redirect::route('home');

        $result = $action->handle($request);

        return View::make('templates.search', [
            'posts' => PostCollection::make($result['posts'])
        ]);
    }

    public function single(SinglePageAction $action, string $slug)
    {
        $result = $action->handle($slug);

        return View::make('templates.single', [
            'post' => PostResource::make($result['post'])
        ]);
    }

    public function comment(string $slug, CreateCommentAction $action, StoreCommentRequest $request)
    {
        $data = $request->validated();
        $throttleKey = $request->ip();

        $result = $action->handle($slug, $data, $throttleKey);

        return Redirect::back()->with($result['message'])->withFragment('comment');
    }
}
