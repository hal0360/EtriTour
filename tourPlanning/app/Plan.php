<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model {

    protected $guarded = ['id'];

    public function trips() {
        return $this->hasMany(Trip::class);
    }
    
    public function blacklists() {
        return $this->hasMany(Trip::class);
    }

    public function delete() {
        foreach ($this->trips as $trip) {
            $trip->delete();
        }
        return parent::delete();
    }

    public function jsonStr() {
        $planArr = $this->toArray();
        $planArr["trips"] = array();
        foreach ($this->trips as $trip) {
            $tripArr = $trip->toArray();
            $tripArr["stops"] = array();
            foreach ($trip->stops as $stop) {
                $stopArr = $stop->toArray();
                array_push($tripArr["stops"], $stopArr);
            }
            array_push($planArr["trips"], $tripArr);
        }
        return json_encode($planArr, JSON_UNESCAPED_UNICODE) ;
    }

}
