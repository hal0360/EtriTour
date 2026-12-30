<?php

namespace App\Http\Middleware;

use Closure;

class EtriSecu {

    public function handle($request, Closure $next) {
        
        $uid = -3;
        session_start();
        if (isset($_SESSION["userid"])) {
            $uid = $_SESSION["userid"];
        }
        
        if ($uid == 19 || $uid == 23 || $uid == 2 || $uid == 25) {
            session(['role' => 2]);
        }else if($uid == -3){
            session(['role' => 0]);
        }else{
            session(['role' => 1]);
        }
        
        if (!$request->secure()) {
            return redirect()->secure($request->getRequestUri());
        }
        return $next($request);
    }

}
