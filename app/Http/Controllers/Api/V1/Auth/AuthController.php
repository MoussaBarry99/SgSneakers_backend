<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class AuthController extends Controller
{
    public function ShowSignUp()
    {
        if(Auth::check())
            {
                return redirect()->route('dashboard');
            }
        return view('auth.register');
    }

    public function ShowFormLogin()
    {
        if(Auth::check())
            {
                return redirect()->route('dashboard');
            }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'=>['required','email'],
            'password'=>['required']
        ]);

        if(Auth::attempt($request->only('email','password')))
            {   $request->session()->regenerate();
                return redirect()->route('dashboard');
            }
            return back()->withErrors(['email'=>'email or password is wrong'])->onlyInput('email');
    }


    public function SignUp(Request $request)
    {
        $request->validate([
            'email'=>['required','email','unique:users,email'],
            'password'=>['required','min:8','confirmed']
        ]);

        User::create([
            'name'=>$request['name'],
            'email'=>$request['email'],
            'role'=>'client',
            'password'=>Hash::make($request['password'])
        ]);

        Mail::to($request->email)->send(new WelcomeEmail($request->name));

        return back()->with('success','you have signed up successfully');
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
 
        $request->session()->regenerateToken();
        return  redirect()->route('login');
    }
}
