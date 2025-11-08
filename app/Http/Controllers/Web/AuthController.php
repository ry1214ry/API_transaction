<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\AuthService;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLoginForm()
    {
        return view('dashboard.auth.login');
    }

    public function showRegisterForm()
    {
        return view('dashboard.auth.register'); // moved inside dashboard/auth for consistency
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|string|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = $this->authService->register($request->all());

        Auth::login($user);

        // ✅ always redirect to dashboard
        return redirect()->route('dashboard')->with('success', 'Welcome, ' . $user->name);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|string',
            'password' => 'required|string',
        ]);

        $user = $this->authService->attemptLogin($request->only('email', 'password'));

        if (!$user) {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Logged in as ' . $user->name);
    }

    public function logout()
    {
        $this->authService->logout(Auth::user());
        return redirect()->route('login.form')->with('success', 'You have been logged out');
    }
}
