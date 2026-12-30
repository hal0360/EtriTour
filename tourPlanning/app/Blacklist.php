<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Blacklist extends Model {

    protected $guarded = ['id'];

    public function plan() {
        return $this->belongsTo(Plan::class);
    }

}
