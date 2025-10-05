<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Models\Rubric;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        $rubrics = Rubric::select('name')->pluck('name');
        return view('auth.register', compact('rubrics'));
    }

    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Auth::login($user);
        return redirect()->route('mainpage');
    }

    public function showLogin()
    {
        $rubrics = Rubric::select('name')->pluck('name');
        return view('auth.login', compact('rubrics'));
    }

    public function login(LoginRequest $request)
    {
        $userdata = $request->only('email', 'password');

        if (Auth::attempt($userdata)) {
            return redirect()->route('mainpage');
        }

        return back()->withErrors(['email' => 'Введены неверные данные']);
    }

    public function logout()
    {
        Auth::logout();
        return back();
    }
}
