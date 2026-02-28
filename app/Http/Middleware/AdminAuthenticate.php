<?php

namespace App\Http\Middleware;

use Closure;
/*use Illuminate\Auth\Middleware\Authenticate as Middleware;*/
use Illuminate\Http\Request;
use Auth;

class AdminAuthenticate 
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    /*protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            return route('admin.login');
        }
    }

     protected function authenticate($request, array $guards)
    {
       
            if ($this->auth->guard('admin')->check()) {
                return $this->auth->shouldUse('admin');
            }

        $this->unauthenticated($request, ['admin']);
    }*/

    public function handle(Request $request, Closure $next)
    {
        if(Auth::check())
        {
            if(Auth::user()->role == '1' || AUth::user()->role=='2')  //1- admin 2-manager //3-sales
            {
                return $next($request);
            }
            else{
                return redirect('/home')->with('status', 'Access denied! you are not authorised');
            }
        }
        else
        {
            return redirect('/login')->with('status','Please login first');
        }
        
    }
}
