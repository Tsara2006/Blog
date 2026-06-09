<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    Public function show(){
        return view('login');
    }
    public function login(request $request){
        $credentials = $request->validate([
            'nom_utilisateur' => 'required',
            'password' => 'required',
        ]);
        if (Auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }
        return back()->withErrors([
            'nom_utilisateur' => 'Nom d\'utilisateur ou mot de passe incorrect.',
        ]);
    }
}
