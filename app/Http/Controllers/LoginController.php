<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function index(){
        if (auth::check()){
            return redirect()->route('admin.home');
        }else{
            return view('admin.projects.login');
        }
    }

    public function actionLogin(Request $request){
        $credentials = [
            'email' => $request->input('email'),
            'password' => $request->input('password')
        ];

        if (Auth::attempt($credentials)) {
    $request->session()->regenerate();

    return redirect()->route('admin.home');
}else{
            Session::flash('error', 'Invalid Email or Password');

            return redirect('/login');
        }
    }

    public function logout(Request $request)
{
    Auth::guard('web')->logout();

    $request->session()->flush();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}
}