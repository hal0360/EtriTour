var cityList = cityListt;
var plan = plann;
var storeUrl = storeUrll;
var carImgUrl = carImgUrll;
var cancelImgUrl = cancelImgUrll;
var starImgUrl = starImgUrll;
var crossImgUrl = crossImgUrll;
var places;
var placeType = '景點';
var currentCity;
var plcIndex = -1;
var curTrip = null;
var submitGuard = true;
var curPlcImgUrl = 'blah';
var curSelectedTripIndex = 0;
var cityNames = [];
var curCollId = -1;
var isMapMode = false;
var allDiabled = false;
var map;
var notEadyForNext = false;
var pagination = null;
var pageNum = 1;
var progation = false;

var wantToGo = ["臺南", "臺北", "臺中", "高雄", "嘉義"];

for (var i = 0; i < cityList.length; i++) {
    cityNames.push(cityList[i].name);
}

function searchCityList(name) {
    for (var i = 0; i < cityList.length; i++) {
        if (cityList[i].name === name) {
            curTrip.regions.push({"name": cityList[i].name, "city_id": cityList[i].id});
            addBoxSetUp();
            addCitySelect();
            return;
        }
    }
    alert("region not found");
}

function suubmitt() {
    if (submitGuard) {
        submitGuard = false;
        $('#jsonInput').val(JSON.stringify(plan));
        $('#jsonForm').submit();
    }
}

function showDetail() {
    if (allDiabled) {
        return;
    }
    $('#photoCard').hide();
    $('#detailCard').show();
}

function showPhoto() {
    $("#bigJoinButt").show();
    $('#photoCard').show();
    $('#detailCard').hide();
}

function bigJoin() {
    showPhoto();
    join();
}

function searchBox(type) {
    placeType = type;
    getAllPlcs();
}

function selectedCity(CName) {
    currentCity = CName;
    $("#CitySelectButton").html(CName + '  <span style="color: grey; border-width: 8px;" class="caret"></span>');
    getAllPlcs();
}

function join() {
    if (notEadyForNext || allDiabled) {
        return;
    }
    if (curTrip.stops.length > 24) {
        alert("too many stops");
        return;
    }

    var stp = {"name": places[plcIndex].name, "time": places[plcIndex].rec_time, "gid": places[plcIndex].google_id, "lat": places[plcIndex].lat, "lng": places[plcIndex].lng, "pid": places[plcIndex].id};
    curTrip.stops.push(stp);
    addBoxSetUp();
    plan.blacklists.push({"plan_id": plan.id, "place_id": places[plcIndex].id, "google_id": places[plcIndex].google_id});
    plcIndex = plcIndex + 1;
    //places.splice(plcIndex, 1);
    setPage();
}

function previous() {
    if (notEadyForNext || allDiabled) {
        return;
    }
    plcIndex = plcIndex - 1;
    setPage();
}

function noJoin() {
    if (notEadyForNext || allDiabled) {
        return;
    }
    plan.blacklists.push({"plan_id": plan.id, "place_id": places[plcIndex].id, "google_id": places[plcIndex].google_id});
    plcIndex = plcIndex + 1;
    setPage();
}

function collect() {
    
     if(uRole === 0){
         alert("please login");
         return;
     }

    if (notEadyForNext || allDiabled) {
        return;
    }
    if (curPlcImgUrl === 'blah') {
        return;
    }

    if ($("#collectTxt").html() === '已收藏') {
        $.get("https://test.etriplay.com/tourPlanning/public/json/uncollect/" + curCollId, function (result) {
            if (result === "yes") {
                $("#collectTxt").html('收藏');
                $('#collectImg').attr('src', storeUrl + 'public/img/collection_icon.png');
            } else {
                alert("failed to uncollect. Try again!");
            }
        });
        return;
    } else {
        var coll = {"name": places[plcIndex].name, "lat": places[plcIndex].lat, "lng": places[plcIndex].lng, "google_id": places[plcIndex].google_id, "place_id": places[plcIndex].id, "city": currentCity, "img_url": curPlcImgUrl};
        $.post("https://test.etriplay.com/tourPlanning/public/json/collect", coll, function (result) {
            if (result !== "no") {
                curCollId = parseInt(result);
                $("#collectTxt").html('已收藏');
                $('#collectImg').attr('src', storeUrl + 'public/img/collect_added.png');
            } else {
                alert("failed to collect. Try again!");
            }
        });
    }
}

function toggleDetail() {
    mapMode();
    showDetail();
}

function setPage() {

    if (plcIndex < 0) {
        plcIndex = plcIndex + 1;
        alert("Start of results");
        return;
    }
    if (plcIndex >= places.length) {
        plcIndex = plcIndex - 1;
        getNextPage();
        return;
    }

    showPhoto();
    $("#collectTxt").html('收藏');

    if(uRole !== 0){
        $.get("https://test.etriplay.com/tourPlanning/public/json/collected/" + places[plcIndex].id + "/" + places[plcIndex].google_id, function (result) {
            if (result !== "no") {
                curCollId = parseInt(result);
                $("#collectTxt").html('已收藏');
                $('#collectImg').attr('src', storeUrl + 'public/img/collect_added.png');
            }
        });  
    }


    map = new google.maps.Map(document.getElementById('map'), {
        zoom: 16,
        center: {lat: places[plcIndex].lat, lng: places[plcIndex].lng}
    });
    var marker = new google.maps.Marker({
        position: {lat: places[plcIndex].lat, lng: places[plcIndex].lng},
        map: map
    });
    marker.addListener('click', toggleDetail);
    var infowindow = new google.maps.InfoWindow({
        content: '<button id="infoButton" onclick="toggleDetail()">' + places[plcIndex].name + '</button>'
    });
    infowindow.open(map, marker);

    $('#collectImg').attr('src', storeUrl + 'public/img/collection_icon.png');
    $('#placePhoto').attr('src', storeUrl + 'public/img/loading.gif');
    $("#placeName").html(places[plcIndex].name);
    $("#placeTime").html('建議停留時間: ' + places[plcIndex].rec_time + ' 分鐘');
    $("#placeAddress").html('地址: ' + places[plcIndex].address);
    var roundedRating = Math.round(places[plcIndex].rating);
    $("#ratingBox").html("");
    for (var j = 0; j < roundedRating; j++) {
        $("#ratingBox").append('<img src="' + starImgUrl + '" width="25" height="25"/>');
    }
    $("#placeRating").html('' + places[plcIndex].rating);
    $("#intro").html(places[plcIndex].intro);
    $("#plcPhotoTile").html(places[plcIndex].name);
    $("#cityPhotoTile").html(currentCity);

    if (places[plcIndex].id < 0) {
        notEadyForNext = true;
        $("#intro").html("");
        placeDetail(places[plcIndex].google_id, (place) => {

            var phoUrl = place.photos;
            if (phoUrl === undefined) {
                $('#placePhoto').attr('src', globalImg + 'notAval.png');
                curPlcImgUrl = globalImg + 'notAval.png';
                $('#introImg').attr('src', globalImg + 'notAval.png');
            } else {
                $('#placePhoto').attr('src', phoUrl[0].getUrl({'maxWidth': 600, 'maxHeight': 500}));
                $('#introImg').attr('src', phoUrl[0].getUrl({'maxWidth': 600, 'maxHeight': 500}));
                curPlcImgUrl = phoUrl[0].getUrl({'maxWidth': 600, 'maxHeight': 500});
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
            notEadyForNext = false;
        });

    } else {
        $('#placePhoto').attr('src', places[plcIndex].image_url);
        $('#introImg').attr('src', places[plcIndex].image_url);
        curPlcImgUrl = places[plcIndex].image_url;
        if (places[plcIndex] !== "none") {
            placeDetail(places[plcIndex].google_id, (place) => {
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
        }
        $("#reviewSection").html("<h2>Reviews not available</h2>");
    }
}

function mapMode() {
    isMapMode = true;
    $('#leftMapMode').css("background", "#f7f7f7");
    $('#standardText').css("color", "#50e3c2");
    $('#standardIcon').attr("src", globalImg + "standardGreen.png");
    $('#rightMapMode').css("background", "#50e3c2");
    $('#mapText').css("color", "black");
    $('#mapIcon').attr("src", globalImg + "mapBlack.png");
    $('#map').css("left", "0%");
    $('#map').css("top", "0%");
    showPhoto();
}

function standardMode() {
    isMapMode = false;
    $('#rightMapMode').css("background", "#f7f7f7");
    $('#standardText').css("color", "black");
    $('#standardIcon').attr("src", globalImg + "standardBlack.png");
    $('#leftMapMode').css("background", "#50e3c2");
    $('#mapText').css("color", "#50e3c2");
    $('#mapIcon').attr("src", globalImg + "mapGreen.png");
    $('#map').css("left", "-100%");
    $('#map').css("top", "-100%");
}

function init() {
    addBoxSetUp();
    switchDays(0);
    addCitySelect();
}

function addCitySelect() {
    var tolCitis = [];
    var uniqueCities = [];
    for (var i = 0; i < plan.trips.length; i++) {
        for (var j = 0; j < plan.trips[i].regions.length; j++) {
            tolCitis.push(plan.trips[i].regions[j].name);
        }
    }
    $.each(tolCitis, function (i, el) {
        if ($.inArray(el, uniqueCities) === -1)
            uniqueCities.push(el);
    });

    var ciLiStr = "";

    for (var j = 0; j < uniqueCities.length; j++) {
        ciLiStr = ciLiStr + '<li><a href="#" onclick="selectedCity(\'' + uniqueCities[j] + '\')">' + uniqueCities[j] + '</a></li>';
    }
    //ciLiStr = ciLiStr + '<li><div style="width: 100%;" align="center"><br><input id="searchCityInput" placeholder="直接輸入城市名稱" /></div></li>';
    $("#tripCityList").html(ciLiStr);
    $("#searchCityInput").autocomplete({
        source: cityNames
    });
    $("#searchCityInput").keyup(function (event) {
        if (event.keyCode === 13) {
            //   searchCityList(this.value);
        }
    });
}

function removeRegion(i) {
    if (plan.trips.length <= 1 && curTrip.regions.length <= 1) {
        return;
    }
    curTrip.regions.splice(i, 1);
    if (curTrip.regions.length === 0) {
        plan.trips.splice(curSelectedTripIndex, 1);
    }
    addBoxSetUp();
}

function putToInpu(i) {
    $("#" + curSelectedTripIndex + "adCiInput").val("");
    $("#" + curSelectedTripIndex + "adCiInput").focus();
    searchCityList(wantToGo[i]);
    progation = true;
}

function addBoxSetUp() {

    $("#tripBox").html("");

    var tripdate = new Date(plan.start_date);

    for (var i = 0; i < plan.trips.length; i++) {

        var tripName = "";
        var addInpHtml = "";
        for (var v = 0; v < plan.trips[i].regions.length; v++) {
            tripName = tripName + '<div class="regionBox" data-value="' + i + '"><h3>' + plan.trips[i].regions[v].name + '</h3>';
            tripName = tripName + '<img onclick="removeRegion(' + v + ')" class="regionCross ' + i + 'rCross" src="' + crossImgUrl + '"/></div><span class="regionArrow">-></span>';
        }

        tripName = tripName.substring(0, tripName.length - 35);
        tripName = tripName + '<span style="color: rgba(255, 255, 255, 0.0);">SS</span>';

        addInpHtml = addInpHtml + '<div class="addCiInCon"><input id="' + i + 'adCiInput" class="addCiInput" placeholder="+輸入城市" /><div id="' + i + 'myDrop" class="dropdown myDrop"><button id="' + i + 'myDropTog" class="dropdown-toggle myDropTog" style="display: none;" type="button" data-toggle="dropdown"></button>';
        addInpHtml = addInpHtml + '<div id="' + i + 'myDropMenu" class="dropdown-menu myDropMenu"><li class="disabled"><a class="disabledA"><font color="#A9A9A9">你可能想去__</font></a></li><li class="divider"></li><li onclick="putToInpu(0)"><a>臺南</a></li><li class="divider"></li><li onclick="putToInpu(1)"><a>臺北</a></li><li class="divider"></li><li onclick="putToInpu(2)"><a>臺中</a></li><li class="divider"></li>';
        addInpHtml = addInpHtml + '<li onclick="putToInpu(3)"><a>高雄</a></li><li class="divider"></li><li onclick="putToInpu(4)"><a>嘉義</a></li></div></div></div>';

        $("#tripBox").append('<div class="tripTagHover" onclick="switchDays(' + i + ')" data-value="' + i + '"><div id="' + i + 'trTag" class="tripTag unSelectableTxt row"><div class="col-xs-3"><div data-value="' + i + '" class="greenBallCon"><img onclick="delDay(' + i + ')" id="' + i + 'dayDelCross" class="dayDelCross" src="' + crossImgUrl + '"/><button id="' + i + 'greenBal" class="greenBall">第' + (i + 1) + '天</button></div></div><div class="col-xs-9" align="left"><div style="width: 100%;">' + tripName + addInpHtml + '</div><div><p style="vertical-align:middle; display:inline;">' + moment(tripdate.toString()).format("YYYY/MM/DD") + '</p></div></div></div></div><br>');
        $("#tripBox").append('<div class="addTripBox" id="' + i + 'addBox" align="left" style="padding-left: 20px;"></div><br>');

        for (var j = 0; j < plan.trips[i].stops.length; j++) {
            if (j > 3) {
                $("#" + i + "addBox").css("height", "185px");
            }
            $("#" + i + "addBox").append('<div id="' + i + j + 'addDiv"><img onclick="remove(' + i + ',' + j + ')" src="' + cancelImgUrl + '" width="20" height="20" class="imgButton"/><h4 onclick="addPlcDetail(\'' + plan.trips[i].stops[j].pid + '\',\'' + plan.trips[i].stops[j].gid + '\')" class="addLabel">' + plan.trips[i].stops[j].name + '</h4><br><br></div>');
        }

        tripdate.setDate(tripdate.getDate() + 1);

        $("#" + i + "adCiInput").bind('click', {id: i}, function (e) {
            e.stopPropagation();
            var k = e.data.id;
            if (this.value !== "") {
                return;
            }
            if ($("#" + k + "myDrop").find("#" + k + "myDropMenu").is(":hidden")) {
                $("#" + k + "myDropTog").dropdown('toggle');
            }
        });
    }

    switchBall(curSelectedTripIndex);

    $(".tripTagHover").draggable({
        helper: "clone",
        drag: function (event, ui) {
            if ($("#" + curSelectedTripIndex + "myDrop").find("#" + curSelectedTripIndex + "myDropMenu").is(":visible")) {
                $("#" + curSelectedTripIndex + "myDropTog").dropdown('toggle');
            }
        }
    });
    $(".tripTagHover").droppable({
        drop: function (event, ui) {
            var dragIndex = parseInt(ui.draggable.data("value"));
            var dropIndex = parseInt($(this).data("value"));
            var tTemp = plan.trips[dragIndex];
            plan.trips[dragIndex] = plan.trips[dropIndex];
            plan.trips[dropIndex] = tTemp;
            addBoxSetUp();
            switchDays(curSelectedTripIndex);
        }
    });

    $(".addCiInput").keyup(function (event) {
        if (event.keyCode === 13) {
            searchCityList(this.value);
        }
        if ($("#" + curSelectedTripIndex + "myDrop").find("#" + curSelectedTripIndex + "myDropMenu").is(":visible")) {
            $("#" + curSelectedTripIndex + "myDropTog").dropdown('toggle');
        } else {
            if (this.value === "") {
                $("#" + curSelectedTripIndex + "myDropTog").dropdown('toggle');
            }
        }
    });

    $(".addCiInput").autocomplete({
        source: cityNames
    });

    $(".addCiInput").focus(function () {
        $(this).attr("placeholder", "請輸入城市");
    });

    $(".addCiInput").focusout(function () {
        $(this).attr("placeholder", "+增加城市");
        $(this).val("");
    });

    $(".regionBox").mousemove(function () {
        var dVal = parseInt($(this).data("value"));
        if (dVal !== curSelectedTripIndex) {
            return;
        }
        $(this).find("img").show();
    });

    $(".greenBallCon").mousemove(function () {
        var dVal = parseInt($(this).data("value"));
        if (dVal !== curSelectedTripIndex) {
            return;
        }
        $(this).find("img").show();
    });

    $(".regionBox").mouseleave(function () {
        var dVal = parseInt($(this).data("value"));
        if (dVal !== curSelectedTripIndex) {
            return;
        }
        $(this).find("img").hide();
    });

    $(".greenBallCon").mouseleave(function () {
        var dVal = parseInt($(this).data("value"));
        if (dVal !== curSelectedTripIndex) {
            return;
        }
        $(this).find("img").hide();
    });
}

function switchDays(jj) {
    if (progation) {
        progation = false;
        return;
    }
    if (jj >= plan.trips.length) {
        jj = 0;
    }
    curTrip = plan.trips[jj];
    switchBall(jj);
    addCitySelect();
    selectedCity(curTrip.regions[0].name);
    curSelectedTripIndex = jj;
}

function delDay(d) {
    if (plan.trips.length <= 1) {
        return;
    }
    plan.trips.splice(d, 1);
    addBoxSetUp();
}

function switchBall(jj) {
    $(".greenBall").css("box-shadow", "0px 0px 0px 0px #ffffff");
    $(".greenBall").css("border", "solid 0px #ffffff");
    $(".tripTag").css("background", "rgba(255, 255, 255, 0.0)");
    $(".addCiInput").hide();
    $(".regionCross").hide();
    $(".dayDelCross").hide();
    $("#" + jj + "trTag").css("background", "#eaeaea");
    $("#" + jj + "adCiInput").show();
    $("#" + jj + "greenBal").css("box-shadow", "2px 4px 8px 0px #7a7171");
    $("#" + jj + "greenBal").css("border", "solid 1.5px #cccccc");
}

function getNextPage() {
    if (pagination.hasNextPage) {
        pageNum = pageNum + 1;
        allDiabled = true;
        pagination.nextPage();
    } else {
        alert("End of results");
    }
}

function getAllPlcs() {
    allDiabled = true;
    plcIndex = -1;
    $("#plcPhotoTile").html("");
    $("#cityPhotoTile").html("");
    $('#placePhoto').attr('src', storeUrl + 'public/img/loading.gif');
    $.get("https://test.etriplay.com/tourPlanning/public/jsonSecu/place/" + currentCity + "/" + placeType, function (data) {
        places = JSON.parse(data);
        textSearch(currentCity + ' ' + placeType, (res, pagee) => {

            pagination = pagee;

            for (var i = 0; i < res.length; i++) {
                places.push({"name": res[i].name, "google_id": res[i].place_id, "id": -1, "lat": res[i].geometry.location.lat(), "lng": res[i].geometry.location.lng(), "rating": res[i].rating, "address": res[i].formatted_address, "rec_time": 60, "intro": "No intro!"});
            }

            /*
             for (var i = 0; i < plan.blacklists.length; i++) {
             for (var j = 0; j < places.length; j++) {
             if (plan.blacklists[i].place_id === places[j].id || plan.blacklists[i].google_id === places[j].google_id) {
             places.splice(j, 1);
             break;
             }
             }
             }*/

            if (places.length > 0) {
                plcIndex = plcIndex + 1;
                setPage();
                allDiabled = false;
            } else {
                disableAll();
            }

        });
    });
}

function disableAll() {
    allDiabled = true;
    $('#placePhoto').attr('src', storeUrl + 'public/img/no_result.png');
}

function remove(i, j) {
    plan.trips[i].stops.splice(j, 1);
    addBoxSetUp();
}

function addDay() {
    var reg = [];
    for (var i = 0; i < plan.trips[plan.trips.length - 1].regions.length; i++) {
        reg.push(plan.trips[plan.trips.length - 1].regions[i]);
    }
    var newTrip = {"name": plan.trips[plan.trips.length - 1].name, "start_time": "09:00", "id": -1, "plan_id": plan.id, "stops": [], "regions": reg};
    plan.trips.push(newTrip);
    addBoxSetUp();
}

function addPlcDetail(pid, gid) {

    $("#bigJoinButt").hide();
    if (pid > 0) {

        $.get("https://test.etriplay.com/tourPlanning/public/jsonSecu/singleplace/" + pid, function (data) {
            var place = JSON.parse(data);

            $("#placeName").html(place.name);
            $("#placeTime").html('建議停留時間: ' + place.rec_time + ' 分鐘');
            $("#placeAddress").html('地址: ' + place.address);
            var roundedRating = Math.round(place.rating);
            $("#ratingBox").html("");
            for (var j = 0; j < roundedRating; j++) {
                $("#ratingBox").append('<img src="' + starImgUrl + '" width="25" height="25"/>');
            }
            $("#placeRating").html('' + place.rating);
            $("#intro").html(place.intro);
             $('#introImg').attr('src', place.image_url);
             showDetail();     
        });

    } else {
        placeDetail(gid, (place) => {

            $("#placeName").html(place.name);
            $("#placeTime").html('建議停留時間: 60 分鐘');
            $("#placeAddress").html('地址: ' + place.formatted_address);
            var roundedRating = Math.round(place.rating);
            $("#ratingBox").html("");
            for (var j = 0; j < roundedRating; j++) {
                $("#ratingBox").append('<img src="' + starImgUrl + '" width="25" height="25"/>');
            }
            $("#placeRating").html('' + place.rating);
            $("#intro").html('');

            var phoUrl = place.photos;
            if (phoUrl === undefined) {
                $('#introImg').attr('src', globalImg + 'notAval.png');
            } else {
                $('#introImg').attr('src', phoUrl[0].getUrl({'maxWidth': 600, 'maxHeight': 500}));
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
            showDetail();
        });
    }

}