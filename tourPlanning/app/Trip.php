<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model {
 
    protected $guarded = ['id'];
    
    public function stops() {
        return $this->hasMany(Stop::class);
    }
    
    public function regions() {
        return $this->hasMany(Region::class);
    }
    
    public function plan() {
        return $this->belongsTo(Plan::class);
    }
    
    public function clearStop() {
        $this->stops()->delete();
    }

    public function delete()
    {
        $this->stops()->delete();
        $this->regions()->delete();
        return parent::delete();
    }
}
