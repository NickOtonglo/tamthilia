<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\Requests\SaveUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(SaveUserRequest $request): \Illuminate\Http\JsonResponse
    {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->username = $request->username;
        $user->password = bcrypt($request->password);
        $user->role = 'user';
        $user->locale = $request->locale;
        $user->timezone = $request->timezone;
        // $user->avatar = $request->file('avatar') ? $request->file('avatar')->store('avatars', 'public') : null;
        $user->save();

        $response = [
            'message' => 'User '.$user->username.' registered successfully.',
        ];

        return response()->json($response, 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        if (!auth()->attempt($credentials, $request->remember)) {
            return response()->json([
                'message' => 'The data given is invalid. Please check your credentials and try again.',
                'errors' => [
                    'credentials' => [
                        'Invalid credentials',
                    ]
                ],
            ], 422);
        }

        $user = User::where('email', $request->email)->first();
        $token = $user->createToken('auth_token')->plainTextToken;

        $response = [
            'message' => 'Login successful.',
        ];

        if ($request->wantsJson()) {
            return response()->json($response, 200);
        }

        return redirect('/')->withCookie(cookie('auth_token', $token, 60 * 24 * 7)); // 7 days
    }

    public function logout(Request $request)
    {
        // For Sanctum: delete all tokens for the user
        $request->user()->tokens()->delete();

        // For session-based auth, you can use:
        // auth()->logout();
        // If you are using web guard, you can also do:
        auth()->guard('web')->logout();
        
        // Invalidate the session
        $request->session()->invalidate();
                
        // Regenerate the CSRF token (useful for web apps or web auth cookie-based sessions to prevent CSRF attacks)
        $request->session()->regenerateToken();

        $response = [
            'message' => 'Logout successful.',
        ];

        if ($request->wantsJson()) {
            return response()->json($response, 200);
        }

        return redirect('/');
    }
}
