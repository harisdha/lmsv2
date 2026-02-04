<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function login(){
        return view('home/login');
    }

    public function user_auth(Request $request){
        if(true){
            Session::put('USER_ID', $request->email);
            return redirect()->route('rHome');
        }else{
            return redirect()->route('rLogin')->with('error-msg', 'Invalid username and password !');
        }
    }

    public function logout(){
        //clear session here Using the global helper
        session()->flush();
        return redirect()->back();
    }

    public function signup(){
        return view('home/signup');
    }

    public function forgot_pass(){
        return view('home/forgot');
    }
}
