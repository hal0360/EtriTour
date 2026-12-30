<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Place;
use App\Plan;

class JsonSecuController extends Controller {

    public function __construct() {
        $this->middleware('etriJsonSecu');
    }

     /*
    This controller method create GET api endpoint "secuJson/collected/{area}/{type}" for
    returning all places that matches the given area and type
    */
    public function getPlace($areas, $types) {
        $places = Place::all();
        $temp_places = array();
        $final_places = array();
        foreach ($places as $place) {
            $a_keywords = explode(" ", $place->area_keywords);
            foreach ($a_keywords as $a_word) {
                if ($a_word === $areas) {
                    array_push($temp_places, $place);
                    break;
                }
            }
        }

        foreach ($temp_places as $place) {
            $t_keywords = explode(" ", $place->type_keywords);
            foreach ($t_keywords as $t_word) {
                if ($t_word === $types) {
                    array_push($final_places, $place);
                    break;
                }
            }
        }
        return json_encode($final_places);
    }

     /*
    This controller method create GET api endpoint "secuJson/singleplace/{id}/{" for
    returning a single place of given id
    */
    public function getSingleplace($id) {
        $place = Place::find($id);
        return json_encode($place);
    }
    
     /*
    This controller method create GET api endpoint "secuJson/planjson/{id}/" for
    returning a single plan of given id
    */
    public function getPlanjson($id) {
        $plan = Plan::find($id);
        return $plan->jsonStr();
    }
    
}
