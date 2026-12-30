<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Plan;
use App\Stop;
use App\Trip;
use App\Country;
use App\City;
use App\Region;

class PlanController extends Controller {

    public function __construct() {
        $this->middleware('etriAuth', ['except' => ['getDisplay', 'postDemocreate', 'getDemoreselect', 'postDemonext', 'postDemosave']]);
        $this->middleware('etriSecu', ['only' => ['getDisplay', 'postDemocreate', 'getDemoreselect', 'postDemonext', 'postDemosave']]);
    }

    /*
    This controller method create url "plan" for
    returning myPlans.blade view and pass down all plan models from the database
    */
    public function getIndex() {
        $countries = Country::all();
        $plans = Plan::where('member_id', session('uid'))->get();
        return view('plan.myPlans', compact('plans', 'countries'));
    }

    /*
    This controller method create url "plan/display" for
    returning myPlan.blade view and pass down a plan model from the database
    */
    public function getDisplay($pid) {
        $plan = Plan::find($pid);
        $block = 'yes';
        if ($plan == NULL) {
            return abort(404);
        } else {
            //return $plan->toJson();
            return view('plan.myPlan', compact('plan', 'block'));
        }
    }

    /*
    This controller method create url "plan/route" for
    returning myPlan.blade view and pass down a plan model from the database
    */
    public function getRoute($pid) {
        $plan = Plan::find($pid);
        $block = 'no';
        if ($plan == NULL) {
            return abort(404);
        } else {
            //return $plan->toJson();
            return view('plan.myPlan', compact('plan', 'block'));
        }
    }

    /*
    This controller method create url "plan/reselect" for
    returning place.blade view and pass down a plan model and all cities from the database
    */
    public function getReselect($id) {
        $plan = Plan::find($id);
        if ($plan == NULL) {
            return abort(404);
        }
        $cities = City::all();
        return view('plan.places', compact('plan', 'cities'));
    }

    /*
    This private method is for saveing a plan
    */
    private function save($jsonData) {
        $plan = Plan::find($jsonData->id);
        if ($plan == NULL) {
            return abort(404);
        }
        foreach ($plan->trips as $trip) {
            $trip->delete();
        }
        $plan->name = $jsonData->name;
        $plan->start_date = $jsonData->start_date;
         $lastR = null;
        foreach ($jsonData->trips as $trip) {
            $nTrip = Trip::create(['plan_id' => $plan->id, 'start_time' => $trip->start_time, 'name' => $trip->name]);

            foreach ($trip->regions as $region) {
               $lastR = Region::create(['trip_id' => $nTrip->id, 'city_id' => $region->city_id, 'name' => $region->name]);
            }

            foreach ($trip->stops as $stop) {
                Stop::create(['trip_id' => $nTrip->id, 'pid' => $stop->pid, 'time' => $stop->time, 'gid' => $stop->gid, 'name' => $stop->name, 'lat' => $stop->lat, 'lng' => $stop->lng]);
            }
        }

        $findCity = City::find($lastR->city_id);
        $plan->img_url = $findCity->image_url;
        $plan->save();

        return $plan->id;
    }

    /*
    This controller method create POST api "plan/save" for
    saving a plan and redirect to plan
    */
    public function postSave(Request $request) {
        $this->save(json_decode($request->jsonData));
        return redirect('/plan');
    }

    /*
    This controller method create POST api "plan/next" for
    saving a plan and redirect to route
    */
    public function postNext(Request $request) {
        $idd = $this->save(json_decode($request->jsonData));
        return redirect('/plan/route/' . $idd);
    }

    /*
    This controller method create POST api "plan/clone" for
    cloning a new plan and redirect to plan
    */
    public function postClone(Request $request) {
        $plan = Plan::find($request->newId);
        if ($plan == NULL) {
            return abort(404);
        }
        $newPlan = Plan::create(['member_id' => session('uid'), 'start_date' => $plan->start_date, 'name' => $request->newName, 'show' => 0, 'img_url' => 'na']);
        $lastR = null;
        foreach ($plan->trips as $trip) {
            $nTrip = Trip::create(['plan_id' => $newPlan->id, 'start_time' => $trip->start_time, 'name' => $trip->name]);
            foreach ($trip->stops as $stop) {
                Stop::create(['trip_id' => $nTrip->id, 'pid' => $stop->pid, 'time' => $stop->time, 'gid' => $stop->gid, 'name' => $stop->name, 'lat' => $stop->lat, 'lng' => $stop->lng]);
            }
            foreach ($trip->regions as $region) {
                $lastR = Region::create(['trip_id' => $nTrip->id, 'city_id' => $region->city_id, 'name' => $region->name]);
            }
        }

        $findCity = City::find($lastR->city_id);
        $plan->img_url = $findCity->image_url;
        $plan->save();

        return redirect('/plan');
    }

    /*
    This controller method create POST api "plan/create" for
    creating a new plan and redirect to reselect
    */
    public function postCreate(Request $request) {
        if (isset($request->startDate)) {
            $startDate = $request->startDate;
        } else {
            $startDate = date('Y-m-d');
        }
        $jsonData = json_decode($request->jsonData);
        $plan = Plan::create(['member_id' => session('uid'), 'start_date' => $startDate, 'name' => session('uname') . '的超好玩行程', 'show' => 0, 'img_url' => 'na']);
        $lastR = null;
        foreach ($jsonData as $regions) {
            $trip = Trip::create(['plan_id' => $plan->id, 'start_time' => '09:00', 'name' => 'blahh']);
            foreach ($regions as $region) {
                $lastR = Region::create(['trip_id' => $trip->id, 'city_id' => $region->id, 'name' => $region->city]);
            }
        }
        $findCity = City::find($lastR->city_id);
        $plan->img_url = $findCity->image_url;
        $plan->save();
        return redirect('/plan/reselect/' . $plan->id);
    }

    /*
    This controller method create GET api "plan/delete" for
    deleting a plan
    */
    public function getDelete($pid) {
        $plan = Plan::find($pid);
        if ($plan == NULL) {
            return abort(404);
        } else {
            $plan->delete();
            return redirect('/plan');
        }
    }
    
    /*
    This controller method create POST api "plan/democreate" for
    creating a new plan and redirect to demoreselect
    */
    public function postDemocreate(Request $request) {
        if (isset($request->startDate)) {
            $startDate = $request->startDate;
        } else {
            $startDate = date('Y-m-d');
        }
        $jsonData = json_decode($request->jsonData);
        $plan = json_decode('{}');
        $plan->name = 'guest的超好玩行程';
        $plan->start_date = $startDate;
        $plan->trips = array();
        $plan->blacklists = array();
        foreach ($jsonData as $regions) {   
            $trip = json_decode('{}');
            $trip->name = 'blah';
            $trip->start_time = '09:00';
            $trip->stops = array();
            $trip->regions = array();
            array_push($plan->trips, $trip);
            foreach ($regions as $reg) {
                $region = json_decode('{}');
                $region->name = $reg->city;
                $region->city_id = $reg->id;
                array_push($trip->regions, $region);
            }
        }
        session(['tempPlan' => json_encode($plan)]);
        return redirect('/plan/demoreselect');
    }
    
    /*
    This controller method create url "plan/demoreselect" for
    returning plan.blade view and pass down a plan model from the session
    */
    public function getDemoreselect(){
        $cities = City::all();
        $plan = json_decode(session('tempPlan'));
         return view('plan.places', compact('plan', 'cities'));
    }
    
    /*
    This controller method create url "plan/demonext" for
    returning myPlan.blade view and pass down all plan models from the database
    */
    public function postDemonext(Request $request) {     
        session(['tempPlan' => $request->jsonData]);
        $plan = json_decode($request->jsonData);
        $block = 'no';
        return view('plan.myPlan', compact('plan', 'block'));
    }
    
    public function postDemosave(Request $request) {
        session(['tempPlan' => $request->jsonData]);
        $_SESSION["tour_redirect"] = 'https://test.etriplay.com/tourPlanning/public/plan/comfirmsave';
        return redirect()->to('https://test.etriplay.com/etriplay/public/login');
    }

    public function getComfirmsave(){
        $jsonData = json_decode(session('tempPlan'));
        $plan = Plan::create(['member_id' => session('uid'), 'start_date' => $jsonData->start_date, 'name' => session('uname') . '的超好玩行程', 'show' => 0, 'img_url' => 'na']);
        $lastR = null;
        foreach ($jsonData->trips as $trip) {
            $nTrip = Trip::create(['plan_id' => $plan->id, 'start_time' => $trip->start_time, 'name' => $trip->name]);
            foreach ($trip->regions as $region) {
                $lastR = Region::create(['trip_id' => $nTrip->id, 'city_id' => $region->city_id, 'name' => $region->name]);
            }

            foreach ($trip->stops as $stop) {
                Stop::create(['trip_id' => $nTrip->id, 'pid' => $stop->pid, 'time' => $stop->time, 'gid' => $stop->gid, 'name' => $stop->name, 'lat' => $stop->lat, 'lng' => $stop->lng]);
            }
        }   
        $findCity = City::find($lastR->city_id);
        $plan->img_url = $findCity->image_url;
        $plan->save();
        return redirect('/plan');
    }
}
