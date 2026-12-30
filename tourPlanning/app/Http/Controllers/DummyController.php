<?php

namespace App\Http\Controllers;

use App\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DummyController extends Controller
{
    public function getIndex()
    {
        return 'fgsfsfsfsfsf';
    }
    
    public function getPig($id)
    {
        return 'There are ' . $id . 'pigs';
    }
    
    public function getMakecity()
    {
        return view('city.create');
    }

    
    public function postSavecity(Request $request, $ConId)
    {
        $request->validate([
            'name' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
        $imgFile = $request->file('photo');
        $path = '';
        if($imgFile == NULL){
            $path = 'missing_link';
        } else{
            $path = $imgFile->store('public/city_img');
        }
         
        $city = City::create(['name' => $request->name, 'image_url' => $path, 'country_id' => $ConId]);
        return redirect('/dumb');
    }
    
}
