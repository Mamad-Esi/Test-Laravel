<?php

namespace App\Http\Controllers;

use App\Actions\Panel\User\ChangeUserAction;
use App\Actions\Panel\User\DeleteUserAction;
use App\Actions\Panel\User\IndexUserAction;
use App\Actions\Panel\User\ResetUserAction;
use App\Actions\Panel\User\StoreUserAction;
use App\Actions\Panel\User\UpdateUserAction;
use App\Enums\UserRoleEnum;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Mail\SendPasswordMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function __construct()
    {
        Gate::authorize('admin');
    }

    public function index(IndexUserAction $action, Request $request)
    {
        $result = $action->handle($request);

        return View::make('admins.user.index', [
            'users' => $result['users']
        ]);
    }

    public function create()
    {
        return View::make('admins.user.create');
    }

    public function store(StoreUserAction $action, StoreUserRequest $request)
    {
        $data = $request->validated();
        $result = $action->handle($data);
        
        return redirect()->route('user.index')
            ->with('message', "user `{$result['user']->fullname}` has been created.");
    }

    public function destroy(User $user, DeleteUserAction $action)
    {
        $result = $action->handle($user);

        if (!$result['status'])
            return redirect()->back()
                ->with('message', "User `{$user->fullname}` has many posts. and you are not allowed to delete.");

        return redirect()->back()
            ->with('message', "User `{$user->fullname}` has been deleted.");
    }

    public function edit(User $user)
    {
        return View::make('admins.user.edit', [
            'user' => $user
        ]);
    }

    public function update(User $user, UpdateUserAction $action, UpdateUserRequest $request) 
    {
        $data = $request->validated();
        $result = $action->handle($data, $user);

        return redirect()->route('user.index')
            ->with('message', "User `{$result['user']->fullname}` has been updated.");
    }

    public function change(User $user, ChangeUserAction $action) 
    {
        $action->handle($user);

        return redirect()->back()->with('message', "User `{$user->fullname}` has been changed.");
    }

    public function reset(User $user, ResetUserAction $action)
    {
        $action->handle($user);

        return redirect()->back()->with('message', "Password for `{$user->fullname}` has been reseted.");
    }
}
