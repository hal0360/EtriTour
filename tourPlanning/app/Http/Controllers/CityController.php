<?php

namespace App\Http\Controllers;

use App\City;
use App\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CityController extends Controller {

    public function __construct() {
        $this->middleware('etriAuth');
    }

    public function getNew($country_Id) {

        $country = Country::find($country_Id);
        if ($country == NULL) {
            return abort(404);
        } else {
            return view('city.create', compact('country'));
        }
    }
    
    public function getEdit($id) {
        $city = City::find($id);
        return view('city.edit', compact('city'));
    }
    
    public function getShow($id) {
        $city = City::find($id);
        return view('city.show', compact('city'));
    }
    
    public function postUpdate(Request $request, $city_Id) {

        $request->validate([
            'name' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        
        $city = City::find($city_Id);

        $imgFile = $request->file('photo');
        $path = '';

        if ($request->photo_url != NULL && $request->photo_url != '') {
            $path = $request->photo_url;
        } else {
            if ($imgFile == NULL) {
                $path = 'https://test.etriplay.com/tourPlanning/storage/app/public/img/No_Image_Available.png';
            } else {
                $path = $imgFile->store('public/city_img');
                $path = 'https://test.etriplay.com/tourPlanning/storage/app/' . $path;
            }
        }
        
        $city->name = $request->name;
        $city->image_url = $path;
        $city->save();

        return redirect('/country/' . $city->country_id);
    }

    public function postMake(Request $request, $country_Id) {

        $request->validate([
            'name' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $imgFile = $request->file('photo');
        $path = '';

        if ($request->photo_url != NULL && $request->photo_url != '') {
            $path = $request->photo_url;
        } else {
            if ($imgFile == NULL) {
                $path = 'https://test.etriplay.com/tourPlanning/storage/app/public/img/No_Image_Available.png';
            } else {
                $path = $imgFile->store('public/city_img');
                $path = 'https://test.etriplay.com/tourPlanning/storage/app/' . $path;
            }
        }

        City::create(['name' => $request->name, 'image_url' => $path, 'country_id' => $country_Id]);
        return redirect('/country/' . $country_Id);
    }

    public function getDelete($id){
        $city = City::find($id);
        $city->delete();
    }

}
