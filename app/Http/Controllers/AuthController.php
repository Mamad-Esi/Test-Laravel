<?php

namespace App\Http\Controllers;

use App\Actions\Auth\AuthenticateAction;
use App\Actions\Auth\RegisterUserAction;
use App\Actions\Auth\UpdateProfileAction;
use App\Enums\UserRoleEnum;
use App\Http\Requests\Auth\AuthenticateUserRequest;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Jobs\ResizeAvatarJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Colors\Rgb\Channels\Red;

class AuthController extends Controller
{
    public function login()
    {
        return View::make('authenticates.login');
    }

    public function authenticate(AuthenticateAction $action, AuthenticateUserRequest $request)
    {
        $data = $request->validated();
        $throttleKey = Str::lower($request->input('email')).'|'.$request->ip();

        $action->handle($data, $throttleKey, $request);
    
        return Redirect::route('dashboard');
    }

    public function register()
    {
        return View::make('authenticates.register');
    }

    public function registerUser(RegisterUserAction $action, RegisterUserRequest $request)
    {
        $data = $request->validated();
        $action->handle($data, $request);
        
        return Redirect::route('dashboard');
    }

    public function logout()
    {
        Auth::logout();;
        
        return Redirect::route('login');
    }

    public function profile()
    {
        $user = Auth::user();

        return View::make('admins.profile.edit', [
            'user' => $user
        ]);
    }

    public function updateProfile(UpdateProfileAction $action, UpdateProfileRequest $request)
    {
        $data = $request->validated();
        $action->handle($data);

        return redirect()->back()->with('message', "Your profile has been updated.");
    }
}
