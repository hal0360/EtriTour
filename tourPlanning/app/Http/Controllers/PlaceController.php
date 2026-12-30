<?php

namespace App\Http\Controllers;

use App\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller {

    public function __construct() {
        $this->middleware('etriAuth');
    }

    public function index() {
        $places = Place::all();
        return view('place.index', compact('places'));
    }

    public function create() {
        return view('place.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'rating' => 'required',
            'rec_time' => 'required',
            'type_keywords' => 'required',
            'area_keywords' => 'required',
            'intro' => 'required',
            'lat' => 'required',
            'lng' => 'required',
            'address' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if (isset($request->google_id)) {
            $gid = $request->google_id;
        } else {
            $gid = 'none';
        }

        $imgFile = $request->file('photo');
        $path = '';

        if ($request->photo_url != NULL && $request->photo_url != '') {
            $path = $request->photo_url;
        } else {
            if ($imgFile == NULL) {
                $path = 'public/img/No_Image_Available.png';
            } else {
                $path = $imgFile->store('public/place_img');
            }
        }

        Place::create(['name' => $request->name, 'rating' => $request->rating, 'google_id' => $gid, 'rec_time' => $request->rec_time, 'type_keywords' => $request->type_keywords, 'area_keywords' => $request->area_keywords, 'intro' => $request->intro, 'lat' => $request->lat, 'lng' => $request->lng, 'address' => $request->address, 'image_url' => $path]);
        return redirect('/place');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id) {
        //
    }

    public function edit(Place $place) {

        return view('place.edit', compact('place', $place));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Place $place) {
        $request->validate([
            'name' => 'required',
            'rating' => 'required',
            'rec_time' => 'required',
            'type_keywords' => 'required',
            'area_keywords' => 'required',
            'intro' => 'required',
            'lat' => 'required',
            'lng' => 'required',
            'address' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        if (isset($request->google_id)) {
            $place->google_id = $request->google_id;
        }

        $imgFile = $request->file('photo');
        $path = '';
        if ($request->photo_url != NULL && $request->photo_url != '') {
            $path = $request->photo_url;
        } else {
            if ($imgFile == NULL) {
                $path = 'public/img/No_Image_Available.png';
            } else {
                $path = $imgFile->store('public/place_img');
            }
        }

        $place->name = $request->name;
        $place->intro = $request->intro;
        $place->rating = $request->rating;
        $place->address = $request->address;
        $place->lat = $request->lat;
        $place->lng = $request->lng;
        $place->type_keywords = $request->type_keywords;
        $place->area_keywords = $request->area_keywords;
        $place->rec_time = $request->rec_time;
        $place->image_url = $path;
        $place->save();
        return redirect('/place');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Place $place) {
        Storage::delete($place->image_url);
        $place->delete();
        $request->session()->flash('message', 'Successfully deleted the country!');
        return redirect('place');
    }

}
