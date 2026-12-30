var starImgUrl = globalImg + 'star.png';
var submitGuard = true;
var plc;

function submitColl() {
    if (submitGuard) {
plc = {"name": coll.name, "gid": coll.google_id, "lat": coll.lat, "lng": coll.lng, "pid": coll.place_id, "plan_id": plan_id, "trip_id": trip_id};
        submitGuard = false;
        $('#jsonInput').val(JSON.stringify(plc));
        $('#jsonForm').submit();
    }
}

function init() {

    if (coll.place_id < 0) {
        placeDetail(coll.google_id, (place) => {

            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 16,
                center: place.geometry.location
            });

            var marker = new google.maps.Marker({
                map: map,
                position: place.geometry.location
            });

            $("#placeAddress").html('地址: ' + place.formatted_address);
            $("#placeRating").html('' + place.rating);
            $('#placePhoto').attr('src', place.photos[0].getUrl({'maxWidth': 600, 'maxHeight': 500}));

            var roundedRating = Math.round(place.rating);
            $("#ratingBox").html("");
            var starsHTML = "";
            for (var j = 0; j < roundedRating; j++) {
                $("#ratingBox").append('<img src="' + starImgUrl + '" width="25" height="25"/>');
            }

        });
    } else {

        $.get("https://test.etriplay.com/tourPlanning/public/json/singleplace/" + coll.place_id, function (data) {
            place = JSON.parse(data);

            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 16,
                center: {lat: place.lat, lng: place.lng}
            });
            var marker = new google.maps.Marker({
                map: map,
                position: {lat: place.lat, lng: place.lng}
            });

            $('#placePhoto').attr('src', place.image_url);
            $("#placeTime").html('建議停留時間: ' + place.rec_time + ' 分鐘');
            $("#placeAddress").html('地址: ' + place.address);
            $("#placeRating").html('' + place.rating);
            $("#intro").html(place.intro);
            
             var roundedRating = Math.round(place.rating);
            $("#ratingBox").html("");
            var starsHTML = "";
            for (var j = 0; j < roundedRating; j++) {
                $("#ratingBox").append('<img src="' + starImgUrl + '" width="25" height="25"/>');
            }

        });

    }
}
