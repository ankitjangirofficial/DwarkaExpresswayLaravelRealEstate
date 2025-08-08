<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Admin;
use DB;
use URL;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class AdminLoginController extends Controller
{
    use ThrottlesLogins;
    protected $maxAttempts = 3; // Default is 5
    protected $decayMinutes = 10; // Default is 1
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //$this->middleware('auth:admin');
    }
    
    public function username()
    {
        return 'email';
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function login()
    {
        return view('admin.login');
    }

    public function register()
    {
        return view('admin.register');
    }

    protected function create_register(Request $request)
    {
        $data = $request->all();
        $rules = array(
            'name' => 'required|string|max:255|unique:admins|alpha_dash',
            'email' => 'required|string|email|max:255|unique:admins',
            'password' => 'required|string|min:8|confirmed'
        );

        // Create a new validator instance.
        $validator = Validator::make($data, $rules, [
            'password.confirmed' => 'Passwords does not matched.',
        ]);
        if ($validator->fails()) {
            return redirect('admin/register')->withInput()->withErrors($validator);
        } else {
            Admin::create([
                'name' => str_replace(" ", "_", $request['name']),
                'email' => $request['email'],
                'banned' => 0,
                'password' => Hash::make($request['password']),
            ]);
            Session::flash('success_message', 'You Have Successfully Register. Please Login With Your Email and Passwords');
            return redirect('admin/login');
        }
    }

    public function loginAttemp(Request $request)
    {
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }else{
            $email = strtolower($request->input('email'));
            $password = $request->input('password');
            $remember_mark   = $request->get('remember');
            if($request->has('remember')){
                if($remember_mark == 'on'){
                    $remember = true;
                }else{
                    $remember = false;
                }
            }else{
                $remember = false;
            }
            $data = Admin::where('email', $email)->first();
            if (Auth::guard('admin')->attempt(array('email' => $email, 'password' => $password),$remember) && !$this->hasTooManyLoginAttempts($request)) {
                $this->clearLoginAttempts($request);
                return redirect('admin/dashboard');
            }else {
                $this->incrementLoginAttempts($request);
                Session::flash('error_message', 'Invalid email or password. Remaining Attempts: '.(3-($this->limiter()->attempts($this->throttleKey($request)))));
                return $this->sendLockoutResponse($request);
            }
        }
        return redirect('admin/login');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('admin/login');
    }
}