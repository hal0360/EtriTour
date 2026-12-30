<?php

namespace App\Http\Middleware;

use Closure;

class EtrAuth {

    public function handle($request, Closure $next) {
        session_start();
        $uid = -99;
        session(['role' => 0]);
        if (isset($_SESSION["userid"])) {
            $uid = $_SESSION["userid"];
            session(['uid' => $_SESSION["userid"]]);
            session(['uname' => $_SESSION["username"]]);
        } else {
            $_SESSION["tour_redirect"] = 'https://test.etriplay.com/tourPlanning/public';
            return redirect()->to('https://test.etriplay.com/etriplay/public/login');
        }

        if ($uid == 19 || $uid == 23 || $uid == 2 || $uid == 25) {
            session(['role' => 2]);
        }else{
            session(['role' => 1]);
        }
        
        if (!$request->secure()) {
            return redirect()->secure($request->getRequestUri());
        }
        return $next($request);
    }

}
