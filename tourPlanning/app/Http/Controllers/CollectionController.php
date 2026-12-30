<?php

namespace App\Http\Controllers;

use App\City;
use App\Plan;
use App\Collection;
use App\Stop;
use Illuminate\Http\Request;

class CollectionController extends Controller {

    public function __construct() {
        $this->middleware('etriAuth');
    }

    /*
    This private method is for saveing a plan
    */
    private function allColl() {
        $collections = Collection::where('member_id', session('uid'))->get();
        $collGroup = array();
        $flag = true;
        foreach ($collections as $coll) {
            foreach ($collGroup as &$group) {
                if ($group['city_id'] == $coll->city_id) {
                    $group['count'] = $group['count'] + 1;
                    $flag = false;
                    break;
                }
            }
            if ($flag) {
                $city = City::find($coll->city_id);
                $newColl = array("name" => $city->name, "city_id" => $city->id, "img_url" => $city->image_url, "count" => 1);
                array_push($collGroup, $newColl);
            }
            $flag = true;
        }
        return $collGroup;
    }
    
     /*
    This controller method create url "collect/indexr" for
    returning index.blade view and pass down all collections
    */
    public function getIndexr($pid, $tid) {
        $collGroup = $this->allColl();
        return view('collection.index', compact('collGroup', 'pid', 'tid'));
    }

     /*
    This controller method create url "collect/index" for
    returning index.blade view and pass down all collections
    */
    public function getIndex() {
        $collGroup = $this->allColl();
        return view('collection.index', compact('collGroup'));
    }

     /*
    This controller method create url "collect/detail" for
    returning detail.blade view and pass user collection and all his plans
    */
    public function getDetail($id) {
        $coll = Collection::find($id);
        $plans = Plan::where('member_id', session('uid'))->get();
        return view('collection.detail', compact('coll', 'plans'));
    }

     /*
    This controller method create url "collect/details" for
    returning details.blade view and pass down all user collections
    */
    public function getDetails($id) {
        $collections = Collection::where(['member_id' => session('uid'), 'city_id' => $id])->get();
        $city = City::find($id);
        return view('collection.details', compact('collections', 'city'));
    }

     /*
    This controller method create url "collect/detailr" for
    returning detail.blade view and pass down user collection
    */
    public function getDetailr($id, $pid, $tid) {
        $coll = Collection::find($id);
        $plans = [];
        return view('collection.detail', compact('coll', 'plans', 'pid', 'tid'));
    }

     /*
    This controller method create url "collect/detailsr" for
    returning collection.blade view and pass down all collections
    */
    public function getDetailsr($id, $pid, $tid) {
        $collections = Collection::where(['member_id' => session('uid'), 'city_id' => $id])->get();
        $city = City::find($id);
        return view('collection.details', compact('collections', 'city', 'pid', 'tid'));
    }
    
     /*
    post method for adding a collection as a stop
    */
    public function postAdd(Request $request){
        $jsonData = json_decode($request->jsonData);
        Stop::create(['trip_id' => $jsonData->trip_id, 'pid' => $jsonData->pid, 'time' => 60, 'gid' => $jsonData->gid, 'name' => $jsonData->name, 'lat' => $jsonData->lat, 'lng' => $jsonData->lng]);
return redirect('/plan/route/' . $jsonData->plan_id);
    }

    /*
    remove collection by id
    */
    public function getRemove($id) {
        $collection = Collection::find($id);
        if ($collection == NULL) {
            return abort(404);
        } else {
            $collection->delete();
            return redirect('/collect');
        }
    }

}
