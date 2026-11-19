<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VisiteurController extends Controller
{
    public function login()
    {
        return view('formLogin');
    }

    public function auth(Request $request)
    {
        $login = $request->input('login');
        $pwd = $request->input('pwd');

        $service = new VisiteurController();
        if ($service->signIn($login, $pwd)) {
            return redirect(url('/'));
        } else {
            $erreur = "Login ou mot de passe incorrect";
            return view('formLogin', compact('erreur'));
        }
    }
}
