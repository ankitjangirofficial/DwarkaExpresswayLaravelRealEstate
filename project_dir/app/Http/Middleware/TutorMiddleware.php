<?php
namespace App\Http\Middleware;
use App\Property;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
class TutorMiddleware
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
                return redirect()->guest('tutor/login');
            }
        }
		else 
		{
			$data = Auth::guard($guard)->user();
				if($data->banned == 1)
				{
					Auth::guard($guard)->logout();
					Session::flash('error_message', 'Your account has been suspended');
					return redirect('tutor/login');
				}
				elseif($data->email_verified_at == null)
				{
					return redirect('tutor/verify-email');
				}
				elseif($data->is_profile_complete != 1)
				{
					return redirect('tutor/complete-profile');
				}
				elseif($data->status == 0)
				{
					return redirect('tutor/tutor-verify');
				}else{
				    return $next($request);
				}
		}
    }
}
