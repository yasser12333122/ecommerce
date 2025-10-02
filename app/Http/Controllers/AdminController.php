<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminController extends Controller


{
    function HomeAdminPage(){
        return view('admin.home');
    }
    function adminuserspage(){
    $users = User::where('is_admin', '!=', 1)->get();
        return view('admin.users',compact('users'));
    }
    function deleteuser(User $user){
        $user->delete();
        return redirect()->route('users');
    }
    function makeauseradmin(User $user){
        if(!$user->is_admin){
            $user->is_admin=1;
            $user->save();
        return redirect()->route('users')->with('success', $user->name . ' is now an admin!');
        }
    }
   

}
