 function init() {
     
        for (var m = 0; m < colls.length; m++) {
         
         if(colls[m].place_id <= 0){
             
            placeDetail(colls[m].google_id, (place) => {
                var phoUrl = place.photos;
                if (phoUrl === undefined) {
                    $("#" + place.place_id + "cityImg").attr('src', globalImg + 'notAval.png');
                } else {
                    $("#" + place.place_id + "cityImg").attr('src', phoUrl[0].getUrl({'maxWidth': 300, 'maxHeight': 250}));
                }
             });    
          
         }
         
    }
}

