// карта на главной

	
	
function initMap() {
	console.log('init map')
	var map = new google.maps.Map(document.getElementById('sight-map'), {
		center: {lat: 62.972831 , lng: 85.703142},
		zoom: 3,
		//zoom: 5,
		styles: getMapStyles()
	});
	function getMapStyles(){
		return [
			{
				"featureType": "administrative",
				"elementType": "all",
				"stylers": [{"saturation": "-100"}]
			},{
				"featureType": "administrative.province",
				"elementType": "all",
				"stylers": [{"visibility": "off"}]
			},{
				"featureType": "landscape",
				"elementType": "all",
				"stylers": [
					{"saturation": -100},
					{"lightness": 30},
					{"visibility": "on"}
				]
			},{
				"featureType": "poi",
				"elementType": "all",
				"stylers": [
					{"saturation": -100},
					{"lightness": "50"},
					{"visibility": "simplified"}
				]
			},{
				"featureType": "road",
				"elementType": "all",
				"stylers": [{"saturation": "-100"}]
			},{
				"featureType": "road.highway",
				"elementType": "all",
				"stylers": [{"visibility": "simplified"}]
			},{
				"featureType": "road.arterial",
				"elementType": "all",
				"stylers": [{"lightness": "30"}]
			},{
				"featureType": "road.local",
				"elementType": "all",
				"stylers": [{"lightness": "40"}]
			},{
				"featureType": "transit",
				"elementType": "all",
				"stylers": [
					{"saturation": -100},
					{"visibility": "simplified"}
				]
			},{
				"featureType": "water",
				"elementType": "geometry",
				"stylers": [
					{"lightness": -5},
					{"saturation": -97}
				]
			},{
				"featureType": "water",
				"elementType": "labels",
				"stylers": [
					{"lightness": -35},
					{"saturation": -100}
				]
			}
		];
	}

}