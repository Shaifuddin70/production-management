<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * AuthController
 * 
 * This controller handles authentication for the production management API.
 * It's similar to a plain PHP class that would handle login/logout logic,
 * but Laravel provides built-in features like request validation, JSON responses,
 * and token management through Sanctum.
 * 
 * Key Laravel features used:
 * - Request validation with FormRequests
 * - JSON response handling
 * - Sanctum token authentication
 * - Mass assignment protection
 * - Error handling with exceptions
 */
class AuthController extends Controller
{
    /**
     * Register a new user
     * 
     * In vanilla PHP, you'd manually validate input, hash passwords,
     * and handle database operations. Laravel's FormRequest validation
     * and Eloquent ORM handle this automatically.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function register(Request $request): JsonResponse
    {
        // Validate the request data
        // In vanilla PHP, you'd manually check each field and return errors
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:100|unique:users',
            'email' => 'required|string|email|max:150|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'full_name' => 'nullable|string|max:150',
            'company' => 'nullable|string|max:150',
            'job_title' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Create the user
            // In vanilla PHP, you'd manually hash the password and insert into database
            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Laravel automatically hashes passwords
                'full_name' => $request->full_name,
                'company' => $request->company,
                'job_title' => $request->job_title,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
            ]);

            // Create API token
            // In vanilla PHP, you'd manually generate and store tokens
            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'User registered successfully',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Login user
     * 
     * In vanilla PHP, you'd manually check credentials, generate tokens,
     * and handle session management. Laravel's authentication system
     * handles this automatically.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Find user by email
            $user = User::where('email', $request->email)->first();

            // Check password
            // In vanilla PHP, you'd manually verify the password hash
            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ], 401);
            }

            // Create API token
            // In vanilla PHP, you'd manually generate and store tokens
            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'data' => [
                    'user' => $user,
                    'token' => $token,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current user
     * 
     * In vanilla PHP, you'd manually validate the token and fetch user data.
     * Laravel's Sanctum middleware handles token validation automatically.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        try {
            // Get the authenticated user
            // In vanilla PHP, you'd manually validate the token and fetch user
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get user data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout user
     * 
     * In vanilla PHP, you'd manually invalidate tokens and clear sessions.
     * Laravel's Sanctum handles token management automatically.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            // Revoke the current token
            // In vanilla PHP, you'd manually delete the token from database
            $request->user()->currentAccessToken()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logout successful'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Logout from all devices
     * 
     * In vanilla PHP, you'd manually delete all tokens for the user.
     * Laravel's Sanctum provides this functionality automatically.
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function logoutAll(Request $request): JsonResponse
    {
        try {
            // Revoke all tokens for the user
            // In vanilla PHP, you'd manually delete all tokens from database
            $request->user()->tokens()->delete();

            return response()->json([
                'success' => true,
                'message' => 'Logged out from all devices'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Logout failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}