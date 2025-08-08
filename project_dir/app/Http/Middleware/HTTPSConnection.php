<?php

namespace App\Http\Middleware;
use Closure;
use App\Models\Generalsetting;

class HTTPSConnection {

    public function handle($request, Closure $next)

    {
                if (!$request->secure()) {

                    return redirect()->secure($request->getRequestUri());
                }

            return $next($request);

    }

}



?>