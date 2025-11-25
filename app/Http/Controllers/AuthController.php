<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function indexLogin(){
        return view('auth.login');
    }

    public function indexRegister(){
        return view('auth.register');
    }


    // ⭐ REGISTER + AUTO LOGIN
    public function authRegister(Request $request){

        $request->validate([
            'name'     => 'required|string|max:50',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|max:12'
        ]);

        // Create user with HASHED password
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
        ]);

        // ⭐ AUTO LOGIN
        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Welcome '.$user->name.' 🎉');
    }


    // ⭐ LOGIN
    public function authLogin(Request $request){

        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6|max:12',
        ]);

        $credentials = $request->only('email', 'password');

        // Try login
        if (Auth::attempt($credentials)) {

            $request->session()->regenerate(); // security

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'Invalid email or password']);
    }
// ⭐ LOGOUT
    public function authLogout(Request $request){
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
}
}


