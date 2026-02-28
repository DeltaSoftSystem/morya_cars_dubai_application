<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class workshopuserController extends Controller
{
    public function authenticate(Request $request)
    {
        // dd("i");
        $this->validate($request,[
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if(Auth::guard('workshop')->attempt(['email'=>$request->email,'password'=>$request->password], $request->get('remember')))
        {
            return redirect()->route('workshop.dashboard');
        }
        else{
            session()->flash('error','Either Email/Password is incorrect');
            return back()->withInput($request->only('email'));
        }
    }

    public function logout()
    {
        Auth::guard('workshop')->logout();
        return redirect()->route('workshop.login');
    }

}
