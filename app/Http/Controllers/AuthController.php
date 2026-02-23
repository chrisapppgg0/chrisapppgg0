<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login() {

        return view('auth.login_frm');
    }

    public function loginSubmit(Request $request) {

        // 1. form validation
        $request->validate(
            [
                'username' => 'required|email',
                'password' => 'required|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{6,16}$/',
            ],
            [
                'username.required' => 'O usuário é obrigatório.',
                'username.email' => 'O usuário deve ser um e-mail válido.',
                'password.required' => 'A senha é obrigatória.',
                'password.regex' => 'A senha deve conter entre 6 e 16 caracteres, ter uma maiúscula, uma minúscula e um algarismo.'
            ]
        );

        // 2. user authentication
        $user = User::where('email', $request->username)
            ->where('status', true)
            ->where('deleted_at', null)
            ->first();

        // 3. check if the user exists and the password matches
        if($user && Hash::check($request->password, $user->password)) {
            $this->loginUser($user);
            return redirect()->route('vendor.home');

        } else {
            return redirect()->back()->withInput()->with('server_error', 'Login inválido');
        }
    }

    private function loginUser($user) {

        // 1. update lastlogin and reset other fields
        $user->last_login = now();
        $user->blocked_until = null;
        $user->save();

        // 2. place user in session
        auth()->login($user);
    }

    public function logout(){
        // logout
        auth()->logout();

        // invalidate session - clear all session data
        session()->invalidate();

        // regenerate session token
        session()->regenerateToken();

        return redirect()->route('login');
    }



}
