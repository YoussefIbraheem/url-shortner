<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function __construct(
        protected Request $request
    ) {}

    public function getUser()
    {
        return response()->json(new UserResource($this->request->user()));
    }

    public function register(RegisterUserRequest $request)
    {
        $data = (new \App\Services\RegisterUser)->execute($request->validated());

        return response()->json([
            'user' => new UserResource($data['user']),
            'token' => $data['token'],
        ]);
    }

    public function login(LoginUserRequest $request)
    {
        $credentials = $request->validated();

        $data = (new \App\Services\LoginUser)->execute($credentials['email'], $credentials['password']);

        return response()->json([
            'user' => new UserResource($data['user']),
            'token' => $data['token'],
        ]);
    }

    public function logout()
    {
        $this->request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }
}
