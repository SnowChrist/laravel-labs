<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.signin');
    }

    public function registration(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:100',
            'email'=>'required|email|max:255',
            'password'=>'required|string|min:8',
        ]);

        $user = new User();

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
	$role = Role::where('name', 'reader')->firstOrFail();
	$user->role_id = $role->id;
        $user->save();

        return redirect('/login');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if (!Auth::attempt ($data)) {
            return back()
                ->withErrors([
                    'email' => 'Неверный email или пароль.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = User::findOrFail(Auth::id());
        $token = $user->createToken('web-login')->plainTextToken;

        $request->session()->put('sanctum-token', $token);

        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        $tokenId = $request->session()->get('sanctum_token_id');

        if ($tokenId && Auth::check()) {
            $user = User::findOrFail(Auth::id());

            $user->tokens()->whereKey($tokenId)->delete();
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
