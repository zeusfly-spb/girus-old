// http://jsfiddle.net/2x0cuksw/!!!

var map, mapSmall, mapBig;
// let width = window.width;
// let zoom = width <= 480 ? 1 : width

ymaps.ready(function(){
	map = new ymaps.Map('sightmap', {
		center: [65, 104],
		zoom: 1,
		type: null,
		controls: ['zoomControl']
	}, {
		minZoom: 1,
		restrictMapArea: true
	});

	mapBig = new ymaps.Map('sightmap-big', {
		center: [65, 104],
		zoom: 3,
		type: null,
		controls: ['zoomControl']
	}, {
		minZoom: 1,
		restrictMapArea: true
	});

	mapSmall = new ymaps.Map('sightmap-small', {
		center: [65, 104],
		zoom: 2,
		type: null,
		controls: ['zoomControl']
	}, {
		minZoom: 1,
		restrictMapArea: true
	});

	map.controls.get('zoomControl').options.set({size: 'small', position:{top:'-61px', right:'20px'}});
	mapBig.controls.get('zoomControl').options.set({size: 'small', position:{top:'-61px', right:'20px'}});
	mapSmall.controls.get('zoomControl').options.set({size: 'small', position:{top:'-61px', right:'20px'}});

	var css = { width: '100%', height: '100%', backgroundColor: '#FDFDFD'};
	var pane = new ymaps.pane.StaticPane(map, {zIndex: 100, css: css});
	var paneBig = new ymaps.pane.StaticPane(mapBig, {zIndex: 100, css: css});
	var paneSmall = new ymaps.pane.StaticPane(mapSmall, {zIndex: 100, css: css});
	map.panes.append('whiteBackground', pane);
	mapBig.panes.append('whiteBackground', paneBig);
	mapSmall.panes.append('whiteBackground', paneSmall);

	var regions, regionsBig, regionsSmall;
	ymaps.borders.load('RU', {lang: 'ru', quality: 1}).then(function (result) {
		regions = new ymaps.GeoObjectCollection(null, {
			fillColor: '#ECECEC',
			strokeColor: '#DCDCDC',
			hasHint: false,
			cursor: 'default'
		});
		regionsBig = new ymaps.GeoObjectCollection(null, {
			fillColor: '#ECECEC',
			strokeColor: '#DCDCDC',
			hasHint: false,
			cursor: 'default'
		});
		regionsSmall = new ymaps.GeoObjectCollection(null, {
			fillColor: '#ECECEC',
			strokeColor: '#DCDCDC',
			hasHint: false,
			cursor: 'default'
		});

		for (var i = 0; i < result.features.length; i++) {
			regions.add(new ymaps.GeoObject(result.features[i]));
			regionsBig.add(new ymaps.GeoObject(result.features[i]));
			regionsSmall.add(new ymaps.GeoObject(result.features[i]));
		}

		map.geoObjects.add(regions);
		mapBig.geoObjects.add(regionsBig);
		mapSmall.geoObjects.add(regionsSmall);
	}).catch(console.error);

	map.events.add('actionend', function (e) {
		var color = regions.options.get('fillColor');
		color = (color === '#ECECEC') ? '#ECECEE' : '#ECECEC';
		regions.options.set('fillColor', color)
	});
	mapBig.events.add('actionend', function (e) {
		var colorBig = regionsBig.options.get('fillColor');
		colorBig = (colorBig === '#ECECEC') ? '#ECECEE' : '#ECECEC';
		regionsBig.options.set('fillColor', colorBig)
	});
	mapSmall.events.add('actionend', function (e) {
		var colorSmall = regionsSmall.options.get('fillColor');
		colorSmall = (colorSmall === '#ECECEC') ? '#ECECEE' : '#ECECEC';
		regionsSmall.options.set('fillColor', colorSmall)
	});
	ymaps_ready = true;
	showSights();
});

var ymaps_ready = false, doc_ready = false;
$(function(){
	doc_ready = true;
	showSights();
});

function showSights(){
	if(! (ymaps_ready && doc_ready)) return;
	console.log('showSights');
	var points = [];
	$('[data-sight]').each(function(){
		var data = $(this).data('sight');
		if(data.geo){
			data.geo = JSON.parse('['+data.geo+']');
			points.push(data)
		}
	});

	var style = 'border:2px solid #E0E0E7;width:50px;height:50px;border-radius:50%;' +
		'background-position:center;background-size:cover;background-image:url($[properties.image])';
	var layout = ymaps.templateLayoutFactory.createClass('<div style="'+style+'"></div>');

	var sights = [];
	for (var i = 0; i < points.length; i++){
		var p = points[i];
		sights[i] = new ymaps.Placemark(p.geo, {
			hintContent: p.name,
			elem: p.elem,
			image: p.img
           },{
            openBalloonOnClick: false,
            iconLayout: 'default#imageWithContent',
            iconImageHref: '/img/transparent.png',
            iconImageSize: [46, 46],
            iconImageOffset: [0, 0],
            iconContentOffset: [0, 0],
            iconContentLayout: layout
        })
	}

	if(sights.length === 1)
		sights[1] = sights[0];

	var clusterNumbers = [5];

	var clusterer = new ymaps.Clusterer({
		clusterNumbers: clusterNumbers,
		clusterIconContentLayout: null,
		clusterIcons: [
			{
				href: '../img/icons/big_cluster.svg',
				size: [28, 28],
				offset: [-14, -14]
			},
			{
				href: '../img/icons/small_cluster.svg',
				size: [44, 44],
				offset: [-22, -22]
			}
		]
	});
	var clustererBig = new ymaps.Clusterer({
		clusterNumbers: clusterNumbers,
		clusterIconContentLayout: null,
		clusterIcons: [
			{
				href: '../img/icons/big_cluster.svg',
				size: [28, 28],
				offset: [-14, -14]
			},
			{
				href: '../img/icons/small_cluster.svg',
				size: [44, 44],
				offset: [-22, -22]
			}
		]
	});
	var clustererSmall = new ymaps.Clusterer({
		clusterNumbers: clusterNumbers,
		clusterIconContentLayout: null,
		clusterIcons: [
			{
				href: '../img/icons/big_cluster.svg',
				size: [28, 28],
				offset: [-14, -14]
			},
			{
				href: '../img/icons/small_cluster.svg',
				size: [44, 44],
				offset: [-22, -22]
			}
		]
	});
	clusterer.add(sights);
	clustererBig.add(sights);
	clustererSmall.add(sights);
	map.geoObjects.add(clusterer);
	mapBig.geoObjects.add(clustererBig);
	mapSmall.geoObjects.add(clustererSmall);
	clusterer.events.add('click', function(e){
		var elem =  e.get('target').properties.get('elem');
		$('#'+elem).click();
	});
	clustererBig.events.add('click', function(e){
		var elem =  e.get('target').properties.get('elem');
		$('#'+elem).click();
	});
	clustererSmall.events.add('click', function(e){
		var elem =  e.get('target').properties.get('elem');
		$('#'+elem).click();
	})
}