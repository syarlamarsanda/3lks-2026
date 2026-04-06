<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function registerform()
    {
        return view();
    }
    public function register(Request $request)
    {
        $request->validate(['name'=>'required|string','username'=>'required|unique:users,username|min:6','password'=>'required|min:6','avatar'=>'nullable|image']);

        $path = null;
        if($request->hasFile('avatar'))
            {
                $path = $request->file('avatar')->store('avatars','public');
            }
        
        $user = User::create(['name'=>$request->name,'username'=>$request->username,'password'=> Hash::make($request->password),'avatar'=>$path]);
        Auth::login($user);

        return redirect()->with('register success');
    }
    public function loginform()
    {
        return view();
    }
    public function login(Request $request)
    {
        $credentials = $request->validate(['username'=>'required','password'=>'required']);
        if(Auth::attempt($credentials))
            {
                $request->session()->regenerate();
                $request->session()->invalidate();
                return redirect()->intended()->with('login success');
            }
        return back()->withErrors('logout gagal');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->regenerate();
        $request->session()->invalidate();
        return back()->with('logout success');
    }
}
