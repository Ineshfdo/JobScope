<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    //Show the Register Form
    public function create(){
        return view('users.register');
    }

    //Create And Store The Register Form User's Data
    public function store(Request $request){
        $formFields = $request->validate([
            'name' => ['required','min:3'],
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'password' => 'required|confirmed|min:6'
        ]);

        //Hash Password
        $formFields['password'] = bcrypt($formFields['password']);

        //Create The User
        $user = User::create($formFields);

        //Login
        auth()->login($user);

        return redirect('/')->with('message','User Created and Logged In!!');
    }



    //Regenerate The Tokens
    public function logout(Request $request){
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('message','You have been logged out!! ');
    }

    //Show Login Form
    public function login(){
        return view('users.login');
    }

    //Get the Login In User
    public function authenticate(Request $request){
        $formFields = $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required'
        ]);

        if(auth()->attempt($formFields)){
            $request->session()->regenerate();

            return redirect('/')->with('message', 'You are now logged in');
        }
        return back()->withErrors(['email' => 'Invaild Credentials'])->onlyInput('email');
    }
}
