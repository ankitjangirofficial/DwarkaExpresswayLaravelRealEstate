<?php
namespace App\Http\Middleware;
use App\Property;
use App\Models\User;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
class StudentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
		
        if (Auth::guard($guard)->guest()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response('Unauthorized.', 401);
            } else {
                return redirect()->guest('student/login');
            }
        }
		else 
		{
			$data = Auth::guard($guard)->user();
            $userData = User::where('email',$data->email)->first();
            if(!is_null($userData)){
				if($userData->banned == 1)
				{
					//Auth::guard($guard)->logout();
					Session::flash('error_message', 'Your account has been suspended');
					return redirect('/');
				}
				elseif($userData->email_verified_at == null)
				{
					return redirect('student/verify-email');
				}
				elseif($userData->status == 0)
				{
					return redirect('student/student-verify');
				}else{
				    return $next($request);
				}
            }else{
                return redirect('student/logout');
            }
		}
    }
}
