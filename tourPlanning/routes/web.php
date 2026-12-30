<?php

AdvancedRoute::controller('/city', 'CityController');
AdvancedRoute::controller('/plan', 'PlanController');
AdvancedRoute::controller('/', 'HomeController');
AdvancedRoute::controller('/json', 'JsonController');
AdvancedRoute::controller('/jsonSecu', 'JsonSecuController');
AdvancedRoute::controller('/collect', 'CollectionController');

Route::get('test', function () {
    $users = DB::connection("mysql2")->table("member_list")->get();
    return $users->toJson();
});

Route::get('/denied', function () {
    return 'permission denied!!';
});

Route::resource('country', 'CountryController');
Route::resource('place', 'PlaceController');
Route::post('signin', 'SignController@singin');
//Auth::routes();

