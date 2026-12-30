<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCollectionsTable extends Migration {

    public function up() {
        Schema::create('collections', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('place_id');
            $table->string('google_id');
            $table->integer('member_id');
            $table->text('img_url');
            $table->integer('city_id');
            $table->decimal('lat', 11, 8);
            $table->decimal('lng', 11, 8);
            $table->string('name');
            $table->timestamps();
        });
    }
    
    public function down() {
        Schema::dropIfExists('collections');
    }

}
