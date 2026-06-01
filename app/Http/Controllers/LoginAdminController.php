<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginAdminController extends Controller
{
    public function index()
    {
        return view('pages.admin.loginadmin');
    }
    // Authentication
    public function authadmin(Request $request)
    {
        $dataValidasi = $request->validate([
            'Email' => 'required',
            'Password' => 'required',
        ]);
        if(Auth::attempt(['Email'->$request=>email, 'Password'->$request=>password])){
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }else{
            return redirect('/loginadmin');
        }
    }
    public function signoutadmin(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect('/loginadmin');
    }
}
