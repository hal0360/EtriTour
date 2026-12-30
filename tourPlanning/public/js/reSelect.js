var cityIndex = 0;
var places;
var placeType = 'store';
var addIndex = 0;
var currentCity = plan.trips[0].name;
var plcIndex = -1;
var submitGuard = true;
var curPlcImgUrl = 'blah';

function suubmitt() {
    if (submitGuard) {
        submitGuard = false;
        $('#jsonInput').val(JSON.stringify(planJson));
        $('#jsonForm').submit();
    }
}

function showDetail() {
    $('#photoCard').css('display', 'none');
    $('#detailCard').css('display', 'inline-block');
}

function showPhoto() {
    $('#photoCard').css('display', 'inline-block');
    $('#detailCard').css('display', 'none');
}

function bigJoin() {
    showPhoto();
    join();
}

function searchBox(type) {
    placeType = type;
    getAllPlcs();
}

function selectedCity(index) {
    cityIndex = index;
    currentCity = cities[index].name;
    $("#CitySelectButton").html(cities[index].name);
    getAllPlcs();
}

function join() {

    var plc = {"name": places[plcIndex].name, "time": places[plcIndex].rec_time, "gid": places[plcIndex].google_id, "lat": places[plcIndex].lat, "lng": places[plcIndex].lng, "pid": places[plcIndex].id};
    planJson.routes[cityIndex].places.push(plc);
    $("#" + cityIndex + "addBox").append('<div id="' + addIndex + 'addDiv"><img onclick="removeAdd(' + addIndex + ')" src="' + cancelImgUrl + '" width="20" height="20" class="imgButton"/><h4 class="addLabel">' + places[plcIndex].name + '</h4><br><br></div>');
    addIndex = addIndex + 1;
    plcIndex = plcIndex + 1;
    setPage();

}

function previous() {
    plcIndex = plcIndex - 1;
    setPage();
}

function noJoin() {
    plcIndex = plcIndex + 1;
    setPage();
}

function collect() {

    if (curPlcImgUrl === 'blah') {
        return;
    }

    var coll = {"name": places[plcIndex].name, "google_id": places[plcIndex].google_id, "place_id": places[plcIndex].id, "city_id": cities[cityIndex].id, "img_url": curPlcImgUrl};
    $.post("https://test.etriplay.com/tourPlanning/public/collect/json", coll, function (result) {
        if (result === "OK") {
            $("#collectTxt").html('已收藏');
            $('#collectImg').attr('src', storeUrl + 'public/img/collect_added.png');
        } else {
            alert("failed to collect. Try again!");
        }
    });
}

function setPage() {
    $("#collectTxt").html('收藏');
    $('#collectImg').attr('src', storeUrl + 'public/img/collection_icon.png');

    $('#placePhoto').attr('src', storeUrl + 'public/img/loading.gif');
    if (plcIndex < 0 || plcIndex >= places.length) {
        return;
    }
    $("#placeName").html(places[plcIndex].name);
    $("#placeTime").html('建議停留時間: ' + places[plcIndex].rec_time + ' 分鐘');
    $("#placeAddress").html('地址: ' + places[plcIndex].address);
    $("#placeRating").html('Rating: ' + places[plcIndex].rating);
    $("#intro").html(places[plcIndex].intro);

    if (places[plcIndex].id < 0) {

        placeDetail(places[plcIndex].google_id, (place) => {
            if (place.photos === undefined) {
                $('#placePhoto').attr('src', storeUrl + 'public/img/No_Image_Available.png');
                curPlcImgUrl = storeUrl + 'public/img/No_Image_Available.png';
            } else {
                $('#placePhoto').attr('src', place.photos[0].getUrl({'maxWidth': 600, 'maxHeight': 500}));
                curPlcImgUrl = place.photos[0].getUrl({'maxWidth': 600, 'maxHeight': 500});
            }
            var htmlReview = '';
            if (place.reviews === undefined) {
                $("#reviewSection").html("<h2>Reviews not available</h2>");
            } else {
                for (var i = 0; i < place.reviews.length; i++) {
                    htmlReview = htmlReview + '<h4>By: ' + place.reviews[i].author_name + '</h4>';
                    htmlReview = htmlReview + '<p>' + place.reviews[i].text + '</p><br>';
                }
                $("#reviewSection").html(htmlReview);
            }
        });

    } else {
        $('#placePhoto').attr('src', storeUrl + places[plcIndex].image_url);
        curPlcImgUrl = storeUrl + places[plcIndex].image_url;
        $("#reviewSection").html("<h2>Reviews not available</h2>");
    }
}

function init() {
    for (var i = 0; i < cities.length; i++) {
        planJson.routes.push({"name": cities[i].name, "places": []});
    }
    getAllPlcs();
}

function getAllPlcs() {
    $('#placePhoto').attr('src', storeUrl + 'public/img/loading.gif');
    $.get("https://test.etriplay.com/tourPlanning/public/json/place/" + currentCity + "/" + placeType, function (data) {
        places = JSON.parse(data);
        textSearch(currentCity + ' ' + placeType, (res) => {
            for (var i = 0; i < res.length; i++) {
                places.push({"name": res[i].name, "google_id": res[i].place_id, "id": -1, "lat": res[i].geometry.location.lat(), "lng": res[i].geometry.location.lng(), "rating": res[i].rating, "address": res[i].formatted_address, "rec_time": 60, "intro": "No intro!"});
            }
            if (places.length > 0) {
                plcIndex = 0;
                setPage();
            }
        });
    });
}

function removeAdd(id) {
    // $("#" + id + "addDiv").remove();
}
    

