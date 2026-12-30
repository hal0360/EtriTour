<?php

namespace App\Http\Controllers;

use App\Country;
use App\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CountryController extends Controller
{
    public function __construct(){
       $this->middleware('etriAuth');
    }
    
    public function index()
    {
        $countries = Country::all();
        return view('country.index', compact('countries'));
    }

    public function create()
    {
        return view('country.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);
        
        $imgFile = $request->file('photo');
        $path = '';
        if($imgFile == NULL){
            $path = 'public/img/No_Image_Available.png';
        } else{
            $path = $imgFile->store('public/country_img');
        }
         
        $country = Country::create(['name' => $request->name, 'image_url' => $path]);
        return redirect('/country/'.$country->id);
    }

    public function show(Country $country)
    {
        $cities = City::where('country_id', $country->id)->get();
        return view('country.show', compact('country', 'cities'));
    }

    public function edit(Country $country)
    {
        return view('country.edit', compact('country',$country));
    }

    public function update(Request $request, Country $country)
    {
        //
    }

    public function destroy(Request $request, Country $country)
    {
        Storage::delete($country->image_url);
        $country->delete();
        $request->session()->flash('message', 'Successfully deleted the country!');
        return redirect('country');
    }
}
