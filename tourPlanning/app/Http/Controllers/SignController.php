<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SignController extends Controller {

    public function singin(Request $request) {
        //$jData = json_decode($request->getContent())
        
        session(['umail' => 'it works']);
        
        
        return Redirect::to('https://test.etriplay.com/etriplay/public/');

    }

}
