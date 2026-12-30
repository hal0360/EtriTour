<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Country;
use App\Plan;

class HomeController extends Controller {

    public function __construct() {
        //$this->middleware('etriSecu');
       $this->middleware('etriAuth', ['except' => ['getIndex', 'getSelect']]);
       $this->middleware('etriSecu', ['only' => ['getIndex', 'getSelect']]);
    }

    /*
    This controller method create url "/" for
    returning a home page as well as data of all countries
     */
    public function getIndex() {
        $countries = Country::all();
        $plans = Plan::where('show', 1)->get();
        return view('home.main', compact('countries','plans'));
    }
    
     /*
    This controller method create url "/admin" for
    returning a administrator page as well as all plans
     */
    public function getAdmin() {
        $plans = Plan::whereIn('member_id', [2,19,23,25])->get();
        return view('home.adminPanel', compact('plans'));
    }
    
     /*
    This controller method create POST api "/front" for
    admin to save all plans to display to the front page
     */
    public function postFront(Request $request) {
        $plans = Plan::whereIn('member_id', [2,19,23,25])->get();
        foreach ($plans as $pp) {
              $pp->show = 0;
              $pp->save();
        }
        foreach ($request->ids as $id) {
              $plan = Plan::find($id);
              $plan->show = 1;
              $plan->save();
        }
         return redirect('/');
    }

     /*
    This controller method create url "/profile" for
    returning a user profle page
     */
    public function getProfile() {
        $userr = DB::connection("mysql2")->table("users")->where('id', session('uid'))->get();
        $user = $userr[0];
        return view('home.profile', compact('user'));
    }

      /*
    This controller method create url "/select" for
    returning the select cities page as well as all countries
     */
    public function getSelect($country_Id) {
        $country = Country::find($country_Id);
        if ($country == NULL) {
            return abort(404);
        } else {
            return view('home.selectCity', compact('country'));
        }
    }
    
}
