<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function loginpage()
    {
        return view();
    }
    public function login(Request $request)
    {
        $request->validate(['passphrase'=>'required']);

        if($request->passphrase === 'admin')
            {
                session(['is_admin'=>true]);
                return redirect();
            }
        return back()->withErrors('you are not admin');
    }
    public function dashboard()
    {
        return view();
    }
    public function logout(Request $request)
    {
       session()->forget('is_admin');
       return back()->with('Logout success');
    }
}
