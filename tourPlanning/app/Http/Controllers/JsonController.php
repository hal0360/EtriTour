<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Collection;
use App\City;
use App\Stop;
use App\Trip;
use App\Plan;

//Secured JSON api controller
class JsonController extends Controller {

    public function __construct() {
        $this->middleware('etriJson');
    }

    
    /*
    This controller method create GET api endpoint "json/collected/{place_id}/{google_id}" for
    checking whether a collection of given place or google id has been collected or not
    */
    public function getCollected($pid, $gid) {
        if ($pid >= 0) {
            $collection = Collection::where(['member_id' => session('uid'), 'place_id' => $pid])->first();
        } else {
            $collection = Collection::where(['member_id' => session('uid'), 'google_id' => $gid])->first();
        }
        if ($collection == null) {
            return 'no';
        }
        return $collection->id;
    }

    /*
    This controller method create GET api endpoint "json/uncollect/{collection_id}" for
    deleting a collection by its id
    */
    public function getUncollect($id) {
        $collection = Collection::find($id);
        if ($collection == null) {
            return 'no';
        }
        $collection->delete();
        return 'yes';
    }

    /*
    This controller method create POST api endpoint "json/collect" for
    saving a collection
    */
    public function postCollect(Request $requests) {
        $collections = Collection::where('member_id', session('uid'))->get();
        foreach ($collections as $coll) {
            if ($coll->google_id == $requests->google_id) {
                return $coll->id;
            }
            if ($coll->place_id != -1 && $coll->place_id == $requests->place_id) {
                return $coll->id;
            }
        }
        $city = City::where('name', $requests->city)->first();
        if ($city == NULL) {
            return 'no';
        }
        $collec = Collection::create(['member_id' => session('uid'), 'name' => $requests->name, 'google_id' => $requests->google_id, 'place_id' => $requests->place_id, 'city_id' => $city->id, 'img_url' => $requests->img_url, 'lat' => $requests->lat, 'lng' => $requests->lng]);
        return $collec->id;
    }

    /*
    This controller method create POST api saveplan "json/collect" for
    saving a plan
    */
    public function postSaveplan(Request $jsonData) {
        $plan = Plan::find($jsonData->id);
        $plan->name = $jsonData->name;
        $plan->start_date = $jsonData->start_date;
        $plan->save();
        return $plan->id;
    }

    /*
    This controller method create POST api endpoint "json/savetrip" for
    saving a trip
    */
    public function postSavetrip(Request $data) {
        $trip = Trip::find($data->id);
        $trip->start_time = $data->start_time;
        $trip->save();
        return "ok";
    }
    
    /*
    This controller method create POST api endpoint "json/savestops" for
    saving a list of stops
    */
    public function postSavestops(Request $request) {
        $data = json_decode($request->getContent());
        $trip = Trip::find($data->id);
        $trip->clearStop();
        foreach ($data->stops as $stop) {
            Stop::create(['trip_id' => $trip->id, 'pid' => $stop->pid, 'time' => $stop->time, 'gid' => $stop->gid, 'name' => $stop->name, 'lat' => $stop->lat, 'lng' => $stop->lng]);
        }
        return "da";
    }
    
    /*
    This controller method create POST api endpoint "json/savestop" for
    saving a stops
    */
    public function postSavestop(Request $data) {
        $stop = Stop::find($data->id);
        $stop->time = $data->time;
        $stop->save();
        return "sd";
    }
    
    /*
    This controller method create GET api endpoint "json/delstop/{stop_id}" for
    deleting a stop of given id
    */
    public function getDelstop($id) {
        $stop = Stop::find($id);
        $stop->delete();
    }

}
