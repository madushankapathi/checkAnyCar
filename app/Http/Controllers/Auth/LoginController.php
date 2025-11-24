<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if(!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['username'=>'Invalid username or password']);
        }

        // Login user
        Auth::login($user);

        // Store session
        session([
            'user_id' => $user->id,
            'username' => $user->username,
            'access_ids' => $user->access_ids, // array of access IDs
        ]);

        return redirect()->route('dashboard');
    }
    public function logout()
    {
        Auth::logout();
        session()->flush();
        return redirect()->route('login.form');
    }

}
