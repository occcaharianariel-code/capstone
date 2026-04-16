<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function add_user(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6', // recommended to use confirmed if you have password_confirmation
            'role' => 'required|string|in:secretary,owner',
            'branch' => 'nullable|string|in:main,lbb,elsal'  
        ]);

        if ($validator->fails()) {
            return response()->json([
            'status' => 'error',  
            'errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'branch' => $request->branch,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'User created successfully',
            'user'    => $user,
            'token'   => $token,
            'status'  => 'success',
            'token_type' => 'Bearer'   
        ], 201);
    }

    public function admin_register(Request $request)
    {
        
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed', // recommended to use confirmed if you have password_confirmation
            'role' => 'admin', // adjust allowed roles
            'branch' => 'main'
        ]);

        if ($validator->fails()) {
            return response()->json([
            'status' => 'error',  
            'errors' => $validator->errors()], 422);
        }

        $admin = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'branch' => 'main',
            'password' => Hash::make($request->password),
            'role' => 'admin'
        ]);

        $token = $admin->createToken('auth_token')->plainTextToken;
        return response()->json([
            'message' => 'Secretary created successfully',
            'user'    => $admin,
            'token'   => $token,
            'status'  => 'success',
            'token_type' => 'Bearer'   
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        

        if (!Auth::attempt($request->only('email', 'password'))) {
           return response()->json([
                'message' => 'Invalid email or password',
                'status' => 'error'
            ], 401);    
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user'    => $user,
            'token'   => $token,
            'status'  => 'success',
            'token_type' => 'Bearer'
        ], 200);
    }

     public function refresh(Request $request)
    {
        $user = $request->user();
        
        // Revoke current token
        $user->currentAccessToken()->delete();
        
        // Create new token
        $newToken = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $newToken,
            'token_type' => 'Bearer'
        ]);
    }

     public function logout(Request $request)
    {
        // Revoke current token
        $request->user()->currentAccessToken()->delete();

        // Or revoke all tokens
        // $request->user()->tokens()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Successfully logged out'
        ]);
    }
}
