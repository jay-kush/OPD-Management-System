<?php

namespace App\Http\Controllers\Backend;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class BackendLoginController extends Controller
{
    public function login(){
        return view('admin.login.login');
    }


    public function loginPost(Request $request){
        $request->validate([
            'email'=>'required',
            'password'=>'required'
        ]);
        $credentials=$request->only('email','password');
        if(Auth::attempt($credentials)){
            return redirect()->intended(route('dashboard'));
        }
        return redirect(route('login'))->with('error','Login details are not valid');
    }
    public function logout()
    {
        auth()->guard('web')->logout();
        return redirect(route('login'))->with('success','You are logout successfully');
    }

}
