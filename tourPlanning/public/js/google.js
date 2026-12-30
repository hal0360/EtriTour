/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var mapService;
var geocoder;
var globalImg = 'https://test.etriplay.com/tourPlanning/storage/app/public/img/';

function posty(url,data){
    $.post("https://test.etriplay.com/tourPlanning/public/json/" + url, data, function (result) {});
}

function gety(url){
    $.get("https://test.etriplay.com/tourPlanning/public/json/" + url, function (result) {});
}

function initMap() {
    geocoder = new google.maps.Geocoder();
    mapService = new google.maps.places.PlacesService(document.createElement('div'));

    if (typeof init === 'function') {
        init();
    } 
}

function toStr(obj){
    return JSON.stringify(obj);
}

function addMinutes(time, minsToAdd) {
    function D(J) {
        return (J < 10 ? '0' : '') + J;
    }
    ;
    var piece = time.split(':');
    var mins = piece[0] * 60 + +piece[1] + +minsToAdd;

    return D(mins % (24 * 60) / 60 | 0) + ':' + D(mins % 60);
}

function currentLocation(map) {

    infoWindow = new google.maps.InfoWindow;

    // Try HTML5 geolocation.
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (position) {
            var pos = {
                lat: position.coords.latitude,
                lng: position.coords.longitude
            };

            infoWindow.setPosition(pos);
            infoWindow.setContent('You are here!!');
            infoWindow.open(map);
            map.setCenter(pos);
        }, function () {
            handleLocationError(true, infoWindow, map.getCenter());
        });
    } else {
        // Browser doesn't support Geolocation
        handleLocationError(false, infoWindow, map.getCenter(), map);
    }
}

function handleLocationError(browserHasGeolocation, infoWindow, pos, map) {
    infoWindow.setPosition(pos);
    infoWindow.setContent(browserHasGeolocation ?
            'Error: The Geolocation service failed.' :
            'Error: Your browser doesn\'t support geolocation.');
    infoWindow.open(map);
}

function nearSearch(type, lat, lng, callback) {
    if (type === "" || type === undefined) {
        callback("N?A");
        return;
    }

    var request = {
        location: {"lat": lat, "lng": lng},
        radius: '5000',
        type: [type]
    };

    mapService.nearbySearch(request, function (results, status) {
        if (status === google.maps.places.PlacesServiceStatus.OK) {
            callback(results);
        } else {
            callback("N?A");
        }
    });
}

function textSearch(txt, callback) {
    if (txt === "" || txt === undefined) {
        callback([], null);
        return;
    }
    var request = {
        query: txt
    };
    mapService.textSearch(request, function (results, status, pagination) {
        if (status === google.maps.places.PlacesServiceStatus.OK) {
            callback(results, pagination);
        } else {
            callback([], null);
        }
    });
}

function textSearch2(txt, callback) {
    var request = {
        query: txt
    };
    mapService.textSearch(request, function (results, status) {
        callback(results, status);
    });
}

function placeDetail(id, callback) {
    mapService.getDetails({
        placeId: id
    }, function (place, status) {
        if (status === google.maps.places.PlacesServiceStatus.OK) {
            callback(place);
        } else {
            alert('Place detail was not successful for the following reason: ' + status);
        }
    });
}

function getPlacesByIds(ids, callback) {
    var places = [];
    recurIds(ids, 0, places, callback);
}

function recurIds(ids, i, places, callback) {
    if (i === ids.length) {
        callback(places);
    } else {
        placeDetail(ids[i], (place) => {
            i = i + 1;
            recurIds(ids, i, places);
        });
    }
}

function createMarker(lat, lng, map) {

    var marker = new google.maps.Marker({
        map: map,
        position: {"lat": lat, "lng": lng}
    });

    /*
     marker.addListener('click', function () {
     var infowindow = new google.maps.InfoWindow({
     content: place.name
     });
     infowindow.open(map, marker);
     });*/
}

function formatDate(d) {

    month = '' + (d.getMonth() + 1);
    day = '' + d.getDate();
    year = d.getFullYear();

    if (month.length < 2)
        month = '0' + month;
    if (day.length < 2)
        day = '0' + day;

    return [year, month, day].join('-');
}

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

window.onerror = function () {
    alert("an error");
};
