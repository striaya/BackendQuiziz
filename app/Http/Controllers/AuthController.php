<?php

namespace App\Http\Controllers;

use App\Models\Administrator;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * A1: Register
     * POST /api/register
     */
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'full_name' => 'required|string',
                'username' => ['required', 'min:3', 'unique:wtid_academy_users,username', 'regex:/^[a-zA-Z0-9._]+$/'],
                'password' => 'required|min:6',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid field(s) in request',
                'errors' => $e->errors(),
            ], 400);
        }

        $user = User::create([
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'message' => 'User registration successful',
            'data' => [
                'full_name' => $user->full_name,
                'username' => $user->username,
                'updated_at' => $user->updated_at,
                'created_at' => $user->created_at,
                'id' => $user->id,
                'token' => $token,
                'role' => 'user',
            ],
        ], 201);
    }

    /**
     * A2: Login
     * POST /api/login
     */
    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        // Try admin first
        $admin = Administrator::where('username', $credentials['username'])->first();
        if ($admin && Hash::check($credentials['password'], $admin->password)) {
            $token = $admin->createToken('auth_token')->plainTextToken;
            return response()->json([
                'status' => 'success',
                'message' => 'Login successful',
                'data' => [
                    'id' => $admin->id,
                    'username' => $admin->username,
                    'created_at' => $admin->created_at,
                    'updated_at' => $admin->updated_at,
                    'token' => $token,
                    'role' => 'admin',
                ],
            ], 200);
        }

        // Try user
        $user = User::where('username', $credentials['username'])->first();
        if ($user && Hash::check($credentials['password'], $user->password)) {
            $token = $user->createToken('auth_token')->plainTextToken;
            return response()->json([
                'status' => 'success',
                'message' => 'Login successful',
                'data' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'created_at' => $user->created_at,
                    'updated_at' => $user->updated_at,
                    'token' => $token,
                    'role' => 'user',
                ],
            ], 200);
        }

        return response()->json([
            'status' => 'authentication_failed',
            'message' => 'The username or password you entered is incorrect',
        ], 400);
    }

    /**
     * A3: Logout
     * POST /api/logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logout successful',
        ], 200);
    }
}
