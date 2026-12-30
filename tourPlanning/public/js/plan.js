var plan = plann;
var locImgUrl = locImgUrll;
var carImgUrl = carImgUrll;
var addImgUrl = addImgUrll;
var whiteImgUrl = whiteImgUrll;
var noImgAvailImgUrl = noImgAvailImgUrll;
var map;
var pageIndex = 0;
var stops;
var directionsService;
var directionsDisplay;
var sTime;
var submitGuard = true;
var wayStops = [];
var optimal = false;
var totalLeg = 0;
var searchPlcAdded = [];
var searchPlcs = [];
var markers = [];
var starImgUrl = globalImg + 'star.png';
var progation = false;
var searchMode = false;
var backStops = [];

$("#startDate").datepicker({
    onSelect: function (date) {
        var newDate = new Date(date);
        newDate.setDate(newDate.getDate() - pageIndex);
        plan.start_date = formatDate(newDate);
        posty("saveplan", plan);
    },
    dateFormat: 'yy-mm-dd'
});

function gotoColl() {
    window.location.href = 'https://test.etriplay.com/tourPlanning/public/collect/indexr/' + plan.id + '/' + plan.trips[pageIndex].id;
}

function pageSelect(index) {
    if (searchMode) {
        return;
    }
    pageIndex = index;
    resetting();
}

var input = $('#startTimeInput').clockpicker({
    placement: 'bottom',
    align: 'left',
    autoclose: true,
    afterDone: function () {
        plan.trips[pageIndex].start_time = $('#startTimeInput').val() + '';
        posty("savetrip",plan.trips[pageIndex]);
        resetting();
    }
});

function markClicked(event) {
    event.data.mark.big();
}

function init() {

    MyMarker.prototype = new google.maps.OverlayView();
    MyMarker.prototype.onAdd = function () {
        var dv = document.createElement("div");
        dv.style.position = 'absolute';
        var img = document.createElement("img");
        img.className = 'markerImg';
        img.src = globalImg + this.num_ + '.png';
        dv.appendChild(img);
        var infoBox = document.createElement("div");
        infoBox.className = 'infoBox';
        infoBox.align = 'left';
        dv.appendChild(infoBox);
        this.infoBox_ = infoBox;
        this.div_ = dv;
        this.img_ = img;
        $(this.img_).data("foo", this.num_ - 1);
        var panes = this.getPanes();
        panes.floatPane.appendChild(dv);
        $(this.infoBox_).click(function () {
            $('#map').hide();
            $('#detailCard').show();
        });
        $(this.img_).click(function () {
            markerUp($(this).data("foo"));
        });
    };

    MyMarker.prototype.draw = function () {
        var overlayProjection = this.getProjection();
        var div = this.div_;
        var point = overlayProjection.fromLatLngToDivPixel(this.latlng_);
        if (point) {
            div.style.left = point.x - 12.5 + 'px';
            div.style.top = point.y - 38 + 'px';
        }
    };

    MyMarker.prototype.onRemove = function () {
        this.div_.parentNode.removeChild(this.div_);
        this.div_ = null;
    };

    MyMarker.prototype.big = function () {
        $(this.img_).animate({
            top: '-38px',
            left: '-12.5px',
            height: '76px',
            width: '50px'
        }, 200);
        $(this.infoBox_).show();
    };

    MyMarker.prototype.small = function () {
        $(this.img_).animate({
            top: '0px',
            left: '0px',
            height: '38px',
            width: '25px'
        }, 200);
        $(this.infoBox_).hide();
    };

    directionsService = new google.maps.DirectionsService;
    directionsDisplay = new google.maps.DirectionsRenderer(
            {
                suppressMarkers: true
            });
    map = new google.maps.Map(document.getElementById('map'), {
        zoom: 12,
        center: {lat: 23.697810, lng: 120.960515},
        clickableIcons: false
    });
    directionsDisplay.setMap(map);
    resetting();
}

function resetting() {
    for (var m = 0; m < markers.length; m++) {
        markers[m].setMap(null);
    }
    markers = [];
    $("#searchBox").hide();
    $("#normalBox").show();
    $(".pageBall").css("background", "#1fd6a1");
    $("#" + pageIndex + "pageButton").css("background", "#f83f3f");

    var curDate = new Date(plan.start_date);
    curDate.setDate(curDate.getDate() + pageIndex);
    $("#startDate").datepicker('setDate', curDate);

    sTime = plan.trips[pageIndex].start_time;
    $('#startTimeInput').val(sTime);
    $("#placeBlock").html("");
    if (plan.trips[pageIndex].stops.length !== 0) {
        stops = plan.trips[pageIndex].stops;
        calculateAndDisplayRoute();
    } else {
        map.panTo(new google.maps.LatLng(23.697810, 120.960515));
    }
}

function showMap() {
    $('#map').show();
    $('#detailCard').hide();
}

function deleteStop(i) {
    progation = true;
    gety("delstop/" + stops[i].id);
    stops.splice(i, 1);
    resetting();  
}

function cloneStop(s) {
    progation = true;
    stops.splice(s, 0, JSON.parse(JSON.stringify(stops[s])));
    posty("savestops",toStr(plan.trips[pageIndex]));
    resetting();
}

function saveSubmit() {
    if (submitGuard) {
        submitGuard = false;
        $('#jsonInput').val(JSON.stringify(plan));
        $('#jsonForm').submit();
    }
}

function optimise() {
    if (stops.length < 4) {
        return;
    }
    optimal = true;
    resetting();
}


function cancelOptimize(){
    plan.trips[pageIndex].stops = backStops;
    optimal = false;
    resetting();
}


function calculateAndDisplayRoute() {

    var waypts = [];
    wayStops = [];
    for (var i = 1; i < stops.length - 1; i++) {
        wayStops.push(stops[i]);
        waypts.push({
            location: {lat: stops[i].lat, lng: stops[i].lng},
            stopover: true
        });
    }

    directionsService.route({
        origin: {lat: stops[0].lat, lng: stops[0].lng},
        destination: {lat: stops[stops.length - 1].lat, lng: stops[stops.length - 1].lng},
        waypoints: waypts,
        optimizeWaypoints: optimal,
        travelMode: 'DRIVING'
    }, function (response, status) {
        if (status === 'OK') {
            directionsDisplay.setDirections(response);
            var route = response.routes[0];

            if (optimal) {
                
              //  for (var c = 0; c < stops.length; c++) {
                //    backStops.push(stops[c]);
             //   }
                backStops = stops;
  
                var newWayStops = [];
                for (var i = 0; i < route.waypoint_order.length; i++) {
                    newWayStops.push(wayStops[route.waypoint_order[i]]);
                }
                newWayStops.splice(0, 0, stops[0]);
                newWayStops.push(stops[stops.length - 1]);
                stops = newWayStops;
            }
            var beforeAllLegs = totalLeg;
            totalLeg = 0;

            $("#placeBlock").html("");
            for (var i = 0; i < stops.length; i++) {

                if (i > 0) {
                    $("#placeBlock").append('<div id="' + i + 'inBetween" style="position: relative;"><div class="inBetween" data-value="' + i + '" style="position: absolute; top:-30px; width: 100%; height: 100px;"></div></div>');
                    $("#" + i + "inBetween").append('<img style="display:inline-block; margin-right:10px;" src="' + carImgUrl + '" width="30" height="26"/>');
                    $("#" + i + "inBetween").append('<h4 style="display:inline-block; vertical-align: middle;">' + route.legs[i - 1].duration.text + '</h4><br>');
                    sTime = addMinutes(sTime, Math.round(route.legs[i - 1].duration.value / 60));
                    totalLeg = totalLeg + route.legs[i - 1].duration.value;
                } else {
                    $("#placeBlock").append('<div style="position: relative;"><div class="inBetween" id="' + i + 'inBetween" data-value="' + i + '" style="position: absolute; top:-20px; width: 100%; height: 50px;"></div></div>');
                }

                var selHtml = '<select onchange="timeChanged(' + i + ')" id="' + i + 'selTime" style="background:none; border:none; -webkit-appearance:none;"><option value="30">0.5小時</option><option value="60">1小時</option><option value="90">1.5小時</option><option value="120">2小時</option><option value="150">2.5小時</option>';
                selHtml = selHtml + '<option value="180">3小時</option><option value="210">3.5小時</option><option value="240">4小時</option><option value="270">4.5小時</option><option value="300">5小時</option></select>';

                if (i === 0) {
                    $("#placeBlock").append('<div style="display:inline-block; vertical-align: middle;"><h5>' + sTime + '</h5><img class="locationIcon" src="' + globalImg + (i + 1) + '.png" /><h5>' + sTime + '</h5></div>');
                } else {
                    $("#placeBlock").append('<div style="display:inline-block; vertical-align: middle;"><h5>' + sTime + '</h5><img class="locationIcon" src="' + globalImg + (i + 1) + '.png" /><h5>' + addMinutes(sTime, stops[i].time) + '</h5></div>');
                }
                $("#placeBlock").append('<div onclick="markerUp(' + i + ')" class="placeTag" id="' + i + 'pTag" data-value="' + i + '"></div>');
                $("#" + i + "pTag").append('<div id="' + i + 'pDrop" class="col-xs-1 dropdown" style="padding-top: 13px;" ></div>');
                $("#" + i + "pDrop").append('<a href="#" class="dropdown-toggle" style="padding-top: 10px;" data-toggle="dropdown"><span class="glyphicon glyphicon-option-vertical"></span></a>');
                $("#" + i + "pDrop").append('<ul id="' + i + 'pMenu" class="dropdown-menu" role="menu" aria-labelledby="menu1"></ul>');
                $("#" + i + "pMenu").append('<li onclick="cloneStop(' + i + ')"><a>複製</a></li><li onclick="deleteStop(' + i + ')"><a>刪除</a></li>');
                $("#" + i + "pTag").append('<div align="left" style="padding-top: 13px; white-space: nowrap; overflow: hidden;text-overflow: ellipsis;" class="col-xs-6">' + stops[i].name + '</div>');
                var expp = "this.value=this.value.replace(/[^0-9]/g,'');";
                $("#" + i + "pTag").append('<div style="padding-top: 13px;" id="' + i + 'colX4" class="col-xs-4" >' + selHtml + '</div>');
                if (i !== 0) {
                    sTime = addMinutes(sTime, stops[i].time);
                }

                switch (stops[i].time) {
                    case 30:
                        $("#" + i + "selTime").val("30");
                        break;
                    case 60:
                        $("#" + i + "selTime").val("60");
                        break;
                    case 90:
                        $("#" + i + "selTime").val("90");
                        break;
                    case 120:
                        $("#" + i + "selTime").val("120");
                        break;
                    case 150:
                        $("#" + i + "selTime").val("150");
                        break;
                    case 180:
                        $("#" + i + "selTime").val("180");
                        break;
                    case 210:
                        $("#" + i + "selTime").val("210");
                        break;
                    case 240:
                        $("#" + i + "selTime").val("240");
                        break;
                    case 270:
                        $("#" + i + "selTime").val("270");
                        break;
                    case 300:
                        $("#" + i + "selTime").val("300");
                }
            }
            $("#placeBlock").append('<div style="position: relative;"><div class="inBetween" id="' + stops.length + 'inBetween" data-value="' + stops.length + '" style="position: absolute; top:-33px; width: 100%; height: 60px;"></div></div>');

            plan.trips[pageIndex].stops = stops;
            $(".placeTag").draggable({helper: "clone"});
            $(".placeTag").droppable({
                hoverClass: "dropHover",
                drop: function (event, ui) {
                    var dragIndex = parseInt(ui.draggable.data("value"));
                    var dropIndex = parseInt($(this).data("value"));
                    var pTemp = plan.trips[pageIndex].stops[dragIndex];
                    plan.trips[pageIndex].stops[dragIndex] = plan.trips[pageIndex].stops[dropIndex];
                    plan.trips[pageIndex].stops[dropIndex] = pTemp;
                    resetting();
                    posty("savestops",toStr(plan.trips[pageIndex]));
                }
            });
            $(".inBetween").droppable({
                drop: function (event, ui) {
                    var dragIndex = parseInt(ui.draggable.data("value"));
                    var dropIndex = parseInt($(this).data("value"));
                    var pTemp = plan.trips[pageIndex].stops[dragIndex];
                    plan.trips[pageIndex].stops.splice(dragIndex, 1);
                    if (dragIndex < dropIndex) {
                        plan.trips[pageIndex].stops.splice(dropIndex - 1, 0, pTemp);
                    } else {
                        plan.trips[pageIndex].stops.splice(dropIndex, 0, pTemp);
                    }
                    resetting();
                    posty("savestops",toStr(plan.trips[pageIndex]));
                }
            });

            if (optimal) {
                $('#optTime').html(Math.round((beforeAllLegs - totalLeg) / 60) + '分鐘');
                //alert(beforeAllLegs + ' sss ' + totalLeg);
                var routeStr = '';
                for (var i = 0; i < stops.length; i++) {
                    routeStr = routeStr + stops[i].name + '>';
                }
                routeStr = routeStr.slice(0, -1);
                $('#optRoute').html(routeStr);
                $('#optModel').modal('show');
            }
            optimal = false;

            for (var m = 0; m < stops.length; m++) {
                markers.push(new MyMarker(stops[m], m + 1, map));
            }

            $("#0colX4").html("<p>" + plan.trips[pageIndex].start_time + "</p>");

        } else {
            window.alert('Directions request failed due to ' + status);
        }
    });
}

function markerUp(i) {
    if (progation) {
        progation = false;
        return;
    }
    $("#intro").html("");
    $("#reviewSection").html("");
    $("#placeName").html(stops[i].name);
    $("#placeTime").html('建議停留時間: ' + stops[i].time + ' 分鐘');
    $('#introImg').attr('src', globalImg + 'loading.gif.png');
    markers[i].infoBox_.innerHTML = '<h5>' + stops[i].name + '</h5><p style="vertical-align:middle; display: inline-block; font-size: 200%;">wait....</p>';
    var place = null;
    if (stops[i].pid < 0) {
        placeDetail(stops[i].gid, (plc) => {
            place = plc;
            if (place.photos === undefined) {
                $('#introImg').attr('src', globalImg + 'No_Image_Available.png');
            } else {
                $('#introImg').attr('src', place.photos[0].getUrl({'maxWidth': 600, 'maxHeight': 500}));
            }
            var htmlReview = '';
            if (place.reviews !== undefined) {
                for (var m = 0; m < place.reviews.length; m++) {
                    htmlReview = htmlReview + '<h4>By: ' + place.reviews[m].author_name + '</h4>';
                    htmlReview = htmlReview + '<p>' + place.reviews[m].text + '</p><br>';
                }
                $("#reviewSection").html(htmlReview);
            }
            $("#placeAddress").html('地址: ' + place.formatted_address);

            var roundedRating = Math.round(place.rating);
            $("#ratingBox").html("");
            var starsHTML = "";
            for (var j = 0; j < roundedRating; j++) {
                $("#ratingBox").append('<img src="' + starImgUrl + '" width="25" height="25"/>');
                starsHTML = starsHTML + '<img src="' + starImgUrl + '" width="15" height="15"/>';
            }
            $("#placeRating").html('' + place.rating);
            markers[i].infoBox_.innerHTML = '<h5>' + stops[i].name + '</h5><div><p style="vertical-align:middle; display: inline-block; font-size: 200%;">' + place.rating + '</p><div style="vertical-align:middle; display: inline-block; padding-bottom: 6px; padding-left: 3px;">' + starsHTML + '</div></div>';
        });
    } else {
        $.get("https://test.etriplay.com/tourPlanning/public/jsonSecu/singleplace/" + stops[i].pid, function (data) {
            place = JSON.parse(data);
            $("#intro").html(place.intro);
            $('#introImg').attr('src', place.image_url);
            $("#placeAddress").html('地址: ' + place.address);
            var roundedRating = Math.round(place.rating);
            $("#ratingBox").html("");
            var starsHTML = "";
            for (var j = 0; j < roundedRating; j++) {
                $("#ratingBox").append('<img src="' + starImgUrl + '" width="25" height="25"/>');
                starsHTML = starsHTML + '<img src="' + starImgUrl + '" width="15" height="15"/>';
            }
            $("#placeRating").html('' + place.rating);
            markers[i].infoBox_.innerHTML = '<h5>' + stops[i].name + '</h5><div><p style="vertical-align:middle; display: inline-block; font-size: 200%;">' + place.rating + '</p><div style="vertical-align:middle; display: inline-block; padding-bottom: 6px; padding-left: 3px;">' + starsHTML + '</div></div>';
        });
    }
    map.panTo(markers[i].latlng_);
    for (var m = 0; m < markers.length; m++) {
        markers[m].small();
    }
    markers[i].big();
}

function timeChanged(i) {
    var t = document.getElementById(i + "selTime").value;
    stops[i].time = parseInt(t);
    posty("savestop", stops[i]);
    resetting();
}

function triggerSearch() {
    $("#searchBox").show();
    $("#normalBox").hide();
    $('#addModal').modal('hide');
    searchMode = true;
}

var Sinput = document.getElementById("searchInput");
Sinput.addEventListener("keyup", function (event) {

    event.preventDefault();
    if (event.keyCode === 13) {

        textSearch(Sinput.value, (results, pagi) => {

            searchPlcs = results;
            $("#placeBoxx").html("");

            for (var i = 0; i < searchPlcs.length; i++) {
                var imguurl = "";
                if (searchPlcs[i].photos !== undefined) {
                    imguurl = searchPlcs[i].photos[0].getUrl({'maxWidth': 235, 'maxHeight': 200});
                } else {
                    imguurl = noImgAvailImgUrl;
                }

                $("#placeBoxx").append('<div class="plcBlock" id="' + i + 'sm6"><div class="plcImg" onclick="showSearchDetail(' + i + ')" style="background-image: url(' + imguurl + ');" ><img onclick="addThisPlc(' + i + ')" id="' + i + 'pmg" class="tickButton"></div></div>');
                $("#" + i + "sm6").append('<h5 class="plcName">' + searchPlcs[i].name + '</h5>');
                $("#" + i + "sm6").append('<h4>Rating: ' + searchPlcs[i].rating + '</h4>');
            }

            if (searchPlcs.length === 0) {
                $("#placeBoxx").html("<h3>No results!</h3>");
            }

            /*
             if (searchPlcs.length < 6 && searchPlcs.length > 0) {
             nearSearch("restaurant", searchPlcs[0].geometry.location.lat(), searchPlcs[0].geometry.location.lng(), (results) => {
             $.merge(searchPlcs, results);
             
             for (var i = 0; i < searchPlcs.length; i++) {
             $("#placeBoxx").append('<div class="plcBlock" id="' + i + 'sm6"><div class="plcImg" onclick="addThisPlc(' + i + ')" style="background-image: url(' + searchPlcs[i].photos[0].getUrl({'maxWidth': 235, 'maxHeight': 200}) + ');" ><img id="' + i + 'pmg" class="tickButton"></div></div>');
             $("#" + i + "sm6").append('<h5 class="plcName">' + searchPlcs[i].name + '</h5>');
             $("#" + i + "sm6").append('<h4>Rating: ' + searchPlcs[i].rating + '</h4>');
             }
             
             });
             } else {
             for (var i = 0; i < searchPlcs.length; i++) {
             $("#placeBoxx").append('<div class="plcBlock" id="' + i + 'sm6"><div class="plcImg" onclick="addThisPlc(' + i + ')" style="background-image: url(' + searchPlcs[i].photos[0].getUrl({'maxWidth': 235, 'maxHeight': 200}) + ');" ><img id="' + i + 'pmg" class="tickButton"></div></div>');
             $("#" + i + "sm6").append('<h5 class="plcName">' + searchPlcs[i].name + '</h5>');
             $("#" + i + "sm6").append('<h4>Rating: ' + searchPlcs[i].rating + '</h4>');
             }
             }*/

            //var plc = {"name": results[0].name, "time": 60, "gid": results[0].place_id, "lat": results[0].geometry.location.lat(), "lng": results[0].geometry.location.lng(), "pid": -1};
            // planJson.routes[0].places.push(plc);
            //  $("#0addBox").append('<div id="' + addIndex + 'addDiv"><img onclick="removeAdd(' + addIndex + ')" src="' + cancelImgUrl + '" width="20" height="20" class="imgButton"/><h4 class="addLabel">' + results[0].name + '</h4><br><br></div>');
            // addIndex = addIndex + 1;
        });
    }

});

function showSearchDetail(i) {
    $("#intro").html("");
    $("#reviewSection").html("");
    $("#placeName").html(searchPlcs[i].name);
    $("#placeTime").html('建議停留時間: 60 分鐘');

    if (searchPlcs[i].photos !== undefined) {
        $('#introImg').attr('src', searchPlcs[i].photos[0].getUrl({'maxWidth': 600, 'maxHeight': 500}));
    } else {
        $('#introImg').attr('src', noImgAvailImgUrl);
    }

    $("#placeAddress").html('地址: ' + searchPlcs[i].formatted_address);
    var roundedRating = Math.round(searchPlcs[i].rating);
    $("#ratingBox").html("");
    var starsHTML = "";
    for (var j = 0; j < roundedRating; j++) {
        $("#ratingBox").append('<img src="' + starImgUrl + '" width="25" height="25"/>');
        starsHTML = starsHTML + '<img src="' + starImgUrl + '" width="15" height="15"/>';
    }
    $("#placeRating").html('' + searchPlcs[i].rating);

    placeDetail(searchPlcs[i].place_id, (plc) => {
        var place = plc;
        var htmlReview = '';
        if (place.reviews !== undefined) {
            for (var m = 0; m < place.reviews.length; m++) {
                htmlReview = htmlReview + '<h4>By: ' + place.reviews[m].author_name + '</h4>';
                htmlReview = htmlReview + '<p>' + place.reviews[m].text + '</p><br>';
            }
            $("#reviewSection").html(htmlReview);
        }
    });

    $('#map').hide();
    $('#detailCard').show();
}

function addThisPlc(x) {
    var added = false;
    for (var i = 0; i < searchPlcAdded.length; i++) {
        if (searchPlcs[x].place_id === searchPlcAdded[i].place_id) {
            added = true;
            $('#' + x + 'pmg').attr('src', whiteImgUrl);
            searchPlcAdded.splice(i, 1);
            return;
        }
    }

    searchPlcAdded.push(searchPlcs[x]);
    $('#' + x + 'pmg').attr('src', addImgUrl);
}

function confirmSearchAdd() {
    for (var i = 0; i < searchPlcAdded.length; i++) {
        plan.trips[pageIndex].stops.push({"name": searchPlcAdded[i].name, "pid": -1, "time": 60, "trip_id": plan.trips[pageIndex].id, "gid": searchPlcAdded[i].place_id, "lat": searchPlcAdded[i].geometry.location.lat(), "lng": searchPlcAdded[i].geometry.location.lng()});
    }
    $("#placeBoxx").html("");
    Sinput.value = "";
    searchPlcs = [];
    searchPlcAdded = [];
    searchMode = false;
    showMap();
    resetting();
    posty("savestops",toStr(plan.trips[pageIndex]));
}

function renamePlanTitle() {
    $('#newPlanNameInput').val($('#planHeader').html());
    $('#renameModal').modal('show');
}

function confirmNameChange() {
    var newName = $('#newPlanNameInput').val();
    if (newName !== "") {
        $('#planHeader').html(newName);
        plan.name = newName;
    }
    $('#renameModal').modal('hide');
    posty("saveplan",plan);
}

function MyMarker(stop, num, map) {
    this.stop_ = stop;
    this.latlng_ = new google.maps.LatLng(stop.lat, stop.lng);
    this.map_ = map;
    this.setMap(map);
    this.div_ = null;
    this.img_ = null;
    this.infoBox_ = null;
    this.num_ = num;
}
