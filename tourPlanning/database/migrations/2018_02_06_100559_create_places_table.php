<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePlacesTable extends Migration
{
    public function up()
    {
        Schema::create('places', function (Blueprint $table) {
            $table->increments('id');
            $table->string('google_id');
            $table->string('name');
            $table->text('intro');
            $table->decimal('rating', 6, 2);
            $table->decimal('lat', 11, 8);
            $table->decimal('lng', 11, 8);
            $table->string('image_url');
            $table->integer('rec_time');
            $table->string('type_keywords');
            $table->string('area_keywords');
            $table->string('address');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('places');
    }
}
