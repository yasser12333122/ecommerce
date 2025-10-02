<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
   
    function loginpage(){
        return view('auth.login');
    }
    function registerpage(){
        return view('auth.register');
    }
    function register(Request $request){
      $fields= $request->validate([
        'name'=>['required','string','max:255'],
        'email'=>['required','string','email','max:255','unique:users'],
        'password'=>['required','string','min:8','max:255']
       ]);
      $user = User::create($fields);
      Auth::login($user); //deghre 3melnelo log in lal user
      return redirect()->route('homepage');
    }
    function logout(){
      Auth::logout();
      return redirect()->route('homepage');
    }
    function login(Request $request){
      $fields= $request->validate([
        'email'=>['required','string','email','max:255'],
        'password'=>['required','string','min:8','max:255']
       ]);
       if(Auth::attempt($fields)){
        return redirect()->route('homepage');
       }
      return redirect()->back()->with('error','Invalid credentials');
    }
}
