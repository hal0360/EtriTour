<?php

namespace App\Http\Middleware;

use Closure;

class EtriJson {

    public function handle($request, Closure $next) {
        
        session_start();
        if (isset($_SESSION["userid"])) {
            session(['uid' => $_SESSION["userid"]]);
            session(['uname' => $_SESSION["username"]]);
        } else {
            return abort(403, 'Unauthorized action.');
        }
        if (!$request->secure()) {
            return redirect()->secure($request->getRequestUri());
        }
        return $next($request);
    }

}
