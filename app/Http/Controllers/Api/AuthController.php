<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\UserResource;
use App\Services\Auth\LoginService;
use App\Services\Auth\RegisterService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, RegisterService $service)
    {
        $result = $service->handle($request->validated());

        return response()->json([
            'message' => 'User successfully registered',
            'user' => new UserResource($result['user']),
        ]);
    }

    public function login(LoginRequest $request, LoginService $service)
    {
        $result = $service->handle($request->validated());

        return response()->json([
            'message' => 'User successfully logged in',
            'data' => [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ]
        ]);
    }

    public function me(Request $request)
    {
        return new UserResource($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'User successfully logged out',
        ]);
    }
}
