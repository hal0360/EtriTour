<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Region extends Model {

    protected $guarded = ['id'];

    public function trip() {
        return $this->belongsTo(Trip::class);
    }

}
