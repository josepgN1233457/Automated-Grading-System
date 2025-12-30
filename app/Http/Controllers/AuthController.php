<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Auth;
use App\Models\User;
use App\Mail\ForgotPasswordMail;
use Mail;
use Str;
class AuthController extends Controller
{
    public function login ()
    {
        //dd(Hash::make(123456)); ->maek the key of the passwowrd
        if(!empty(Auth::check()))
        {
            if(Auth::user()->user_type ==1 )
            {
                return redirect('admin/dashboard');
            }
            else if(Auth::user()->user_type ==2 )
            {
                return redirect('teacher/dashboard');
            }
            else if(Auth::user()->user_type ==3 )
            {
                return redirect('student/dashboard');
            }
            else if(Auth::user()->user_type ==4 )
            {
                return redirect('parent/dashboard');
            }
        }
        return view('auth.login');
    }
    public function AuthLogin(Request $request)
    {
        $remember = !empty($requestr->remember) ? true : false;

        if(Auth::attempt(['email' => $request->email,'password'=> $request->password],$remember))
        {
            if(Auth::user()->user_type ==1 )
            {
                return redirect('admin/dashboard');
            }
            else if(Auth::user()->user_type ==2 )
            {
                return redirect('teacher/dashboard');
            }
            else if(Auth::user()->user_type ==3 )
            {
                return redirect('student/dashboard');
            }
            else if(Auth::user()->user_type ==4 )
            {
                return redirect('parent/dashboard');
            }
            
        }
        else{
            return redirect()->back()->with('error','Please enter correct email and password');
        }
    }

    public function forgotpassword()
        {            
            return view('auth.forgot');
        }

        public function PostForgotPassword(Request $request)
        {
            $user = User::where('email', $request->email)->first();
            if (!empty($user)) {
                $user->remember_token = Str::random(30);
                $user->save();
        
                Mail::to($user->email)->send(new ForgotPasswordMail($user));
        
                return redirect()->back()->with('success', 'Please check your email and reset your password');
            } 
            else {
                return redirect()->back()->with('error', 'Email not found in the system.');
            }
        }
        public function reset($remember_token)
        {
            // Retrieve the user using the provided token
            $user = User::getTokenSingle($remember_token);
        
            // Check if the user exists
            if (!empty($user)) {
                // Prepare data for the view
                $data['user'] = $user;
        
                // Return the reset view with user data
                return view('auth.reset', $data);
            } else {
                // If no user found, return a 404 error
                abort(404);
            }
    }

    public function PostReset($token, Request $request)
    {
        if ($request->password == $request->cpassword) {
        // Retrieve the user using the token
        $user = User::getTokenSingle($token);

        // Hash the new password and assign it to the user
        $user->password = Hash::make($request->password);

        // Generate a new remember token
        $user->remember_token = Str::random(30);

        // Save the updated user details
        $user->save();

        // Redirect with a success message
        return redirect(url(''))->with('success', 'Password successfully reset');
    } 
    else
    {
        // Redirect back with an error message
        return redirect()->back()->with('error', 'Password and confirm password do not match');
    }
}

    public function logout()
        {
            Auth::logout();
            return redirect(url(''));
        }

        
    
    }

