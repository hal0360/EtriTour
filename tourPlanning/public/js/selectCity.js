
var submitGuard = true;
$('#startButton').css('opacity', '0.0');
$("#datepicker").datepicker({dateFormat: 'yy-mm-dd'});
var cityArray = [];
var submitJson = [];
var cityNames = [];

for (var i = 0; i < cityList.length; i++) {
    cityNames.push(cityList[i].name);
}

$("#searchInput").autocomplete({
    source: cityNames,
    select: function (event, ui) {
        searchClicked(ui.item.value, true);
    }
});

function searchClicked(cityV, putEnd) {
    for (var i = 0; i < cityList.length; i++) {
        if (cityV === cityList[i].name) {
            if (putEnd) {
                addCity(cityV, cityList[i].id, cityList[i].image_url);
            } else {
                pushCity(cityV, cityList[i].id, cityList[i].image_url);
            }
            return;
        }
    }
}

function searchCityByName(name) {
    for (var i = 0; i < cityList.length; i++) {
        if (name === cityList[i].name) {
            return {"id": cityList[i].id, "days": 1, "city": name, "url": cityList[i].image_url};
        }
    }
    return null;
}

function plusTien(id) {
    if (cityArray[id].days < 20) {
        if (cityArray[id].days > 1) {
            cityArray[id].days = cityArray[id].days + 2;
        } else {
            cityArray[id].days = cityArray[id].days + 1;
        }
        setAddCities();
    }
}

function minusTien(id) {
    if (cityArray[id].days > 1) {
        if (cityArray[id].days < 3) {
            cityArray[id].days = cityArray[id ].days - 1;
        } else {
            cityArray[id].days = cityArray[id].days - 2;
        }
        setAddCities();
    }
}

function addCity(name, id, url) {
    $('#selectingSection').show();
    $("#cityBox").css("height", "38vh");
    window.scrollTo(0, 420);
    cityArray.push({"id": id, "days": 1, "city": name, "url": url});
    setAddCities();
}

function pushCity(name, id, url) {
    $('#selectingSection').show();
    $("#cityBox").css("height", "38vh");
    window.scrollTo(0, 420);
    cityArray.splice(0, 0, {"id": id, "days": 1, "city": name, "url": url});
    setAddCities();
}

function setAddCities() {
    clearInputs();
    $("#submitArea").html("");
    $("#submitArea").append('<div class="inBlockBe" ><div data-value="' + 0 + '" class="inBlotween" style="width: 130px; left: -75px;"></div></div>');
    for (i = 0; i < cityArray.length; i++) {
        if (i > 0) {
            $("#submitArea").append('<div class="inBlockBe" ><div data-value="' + i + '" class="inBlotween" ></div></div>');
        }
        $("#submitArea").append('<div id="' + i + 'cittie" class="inputBlock" data-value="' + i + '"><img class="xButton" onclick="delCity(' + i + ')" src="' + xImgUrl + '" ><h3>' + cityArray[i].city + '</h3><img class="img-circle" src="' + cityArray[i].url + '" width="120" height="120"><div><button type="button" class="minusButt" onclick="minusTien(' + i + ')">-</button><button id="' + i + 'tien" class="tienTitle" type="button" disabled>' + (cityArray[i].days * 0.5) + '天</button><button type="button" class="plusButt" onclick="plusTien(' + i + ')">+</button></div></div>');
    }
    $("#submitArea").append('<div class="inBlockBe" ><div data-value="' + cityArray.length + '" class="inBlotween" style="width: 130px; left: -15px;"></div></div>');

    $(".inputBlock").draggable({helper: "clone"});
    $(".inBlotween").droppable({
        drop: function (event, ui) {
            var dragIndex = parseInt(ui.draggable.data("value"));
            var dropIndex = parseInt($(this).data("value"));
            var tTemp = cityArray[dragIndex];
            cityArray.splice(dragIndex, 1);
            if (dragIndex < dropIndex) {
                cityArray.splice(dropIndex - 1, 0, tTemp);
            } else {
                cityArray.splice(dropIndex, 0, tTemp);
            }
            setAddCities();
        }
    });
}

function submitPage() {
    if ($('#submitArea').length === 0) {
        alert("Please select aleast one city");
    } else {
        if (submitGuard) {
            submitGuard = false;
            
            var tempPlc = [];
            for (i = 0; i < cityArray.length; i++) {
                for (j = 0; j < cityArray[i].days; j++) {
                    tempPlc.push(cityArray[i]);
                    if (tempPlc.length === 2) {
                        if (tempPlc[0].city !== tempPlc[1].city) {
                            submitJson.push(tempPlc);
                        } else {
                            submitJson.push([tempPlc[0]]);
                        }
                        tempPlc = [];
                    }
                }
            }
            if (tempPlc.length !== 0) {
                submitJson.push([tempPlc[0]]);
            }        
            $('#jsonInput').val(JSON.stringify(submitJson));
            $('#jsonForm').submit();
        }
    }
}

function delCity(id) {
    cityArray.splice(id, 1);
    $("#" + id + "cittie").remove();
    if (cityArray.length === 0) {
        $('#selectingSection').hide();
        $("#cityBox").css("height", "auto");
        window.scrollTo(0, 0);
    }
    setAddCities();
}

var Sinput = document.getElementById("searchInput");
Sinput.addEventListener("keyup", function (event) {
    event.preventDefault();
    if (event.keyCode === 13) {
        searchClicked(this.value, true);
    }
});
var Stinput = document.getElementById("startPlace");
Stinput.addEventListener("keyup", function (event) {
    event.preventDefault();
    if (event.keyCode === 13) {
        searchClicked(this.value, false);
    }
});
var Edinput = document.getElementById("endPlace");
Edinput.addEventListener("keyup", function (event) {
    event.preventDefault();
    if (event.keyCode === 13) {
        searchClicked(this.value, true);
    }
});

$("#startPlace").autocomplete({
    source: cityNames,
    select: function (event, ui) {
        searchClicked(ui.item.value, false);
    }
});
$("#endPlace").autocomplete({
    source: cityNames,
    select: function (event, ui) {
        searchClicked(ui.item.value, true);
    }
});

function clearInputs(){
    $("#startPlace").val("");
    $("#endPlace").val("");
    $("#searchInput").val("");
}


$('#bannerTitle').html('這次想到哪個城市探索？');
