<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Stop extends Model {

    protected $guarded = ['id'];
    protected $casts = ['lat' => 'float', 'lng' => 'float'];

    public function trip() {
        return $this->belongsTo(Trip::class);
    }

}
