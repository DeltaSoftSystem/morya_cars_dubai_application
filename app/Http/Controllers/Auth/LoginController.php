<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Auth;
use Session;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    /*protected $redirectTo = RouteServiceProvider::HOME;*/

    public function authenticated()
    {
    
        if(Auth::user()->role=='1' || Auth::user()->role=='2') //1- admin
        {
            return redirect('admin/dashboard');
        }
        
        else if(Auth::user()->role=='3') //3- sales
        {
            return redirect('home');   
        }
        else
        {
            return redirect('/');
        }
           
    }


    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // dd("hi");
        // $this->middleware('guest')->except('logout');
        $this->middleware('guest',['except'=>['logout','userLogout']]);
    }

    public function userLogout()
    {
        Auth::logout(); 
        Session::flush();
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }
}
