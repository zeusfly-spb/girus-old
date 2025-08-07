// http://jsfiddle.net/2x0cuksw/!!!

ymaps.ready(['projection.LambertConformalConic']).then(function init() {
	try{

	// Создаем проекцию Ламберта.
	var LAMBERT_PROJECTION = new ymaps.projection.LambertConformalConic();

	// Создаем карту.
	var map = new ymaps.Map('sightmap', {
		center: [65, 90],
		zoom: 3,
		type: null,
		controls: ['zoomControl']
	}, {
		minZoom: 2,
		
		

		//restrictMapArea: [[80, 20], [40, -168]],
		projection: LAMBERT_PROJECTION,
		//restrictMapArea: [[0, 90], [90, 180]]
		// -170
		//restrictMapArea: [[0, 0], [180,90]]
		/*
		restrictMapArea:[
			[10, 20],
			[80,90]
		]
		*/
	});
	map.controls.get('zoomControl').options.set({size: 'small'});


	var pane = new ymaps.pane.StaticPane(map, {
		zIndex: 100, css: {
			width: '100%', height: '100%', backgroundColor: '#fff'
			//, backgroundColor: '#aaa'
		}
	});
	map.panes.append('greyBackground', pane);

	var regions;
	
	ymaps.borders.load('RU', {lang: 'ru', quality: 1}).then(function (result) {
		try{
		regions = new ymaps.GeoObjectCollection(null, {
			fillColor: '#ECECEC',
			strokeColor: '#DCDCDC',
			hasHint: false,
			cursor: 'default'
		});
		for (var i = 0; i < result.features.length; i++){
			//var coords = result.features[i].geometry.coordinates;
			//if(coords.length > 1) coords.length = 1;
			//console.log(coords.length)
			//if(coords.length > 1)
			//	console.log(coords)
			

			//console.log(result.features[i].geometry.fillRule)

			result.features[i].geometry.fillRule = 'nonZero';
			//console.log(result.features[i])
			regions.add(new ymaps.GeoObject(result.features[i]));

			//fillRule:'nonZero'.

		}

		console.log("regions1 ", JSON.stringify(regions.getBounds()))
		map.geoObjects.add(regions);
		//map.setBounds(regions.getBounds());
		
		console.log("map ", JSON.stringify(map.getBounds()))
	    regions.events.add('click', function (e) {
	        console.log('click', map.getCenter());
	        console.log("map ", JSON.stringify(map.getBounds()))
	    });
	    }catch(e){
				console.log(e)
			}

				/*()
					// Создаем прямоугольник с помощью вспомогательного класса.
				myRectangle = new ymaps.Rectangle([
				    // Задаем координаты диагональных углов прямоугольника.
				    [30, 30], [20, 20]
				    //54.812154, 135.300185
				], {
				    //Свойства
				    hintContent: 'Меня перетаскивать нельзя!',
				    balloonContent: 'Прямоугольник 1'
				}, {
				    // Опции.
				    // Цвет и прозрачность заливки.
				    fillColor: '#7df9ff33',
				    // Дополнительная прозрачность заливки..
				    // Итоговая прозрачность будет не #33(0.2), а 0.1(0.2*0.5).
				    fillOpacity: 0.5,
				    // Цвет обводки.
				    strokeColor: '#0000FF',
				    // Прозрачность обводки.
				    strokeOpacity: 0.5,
				    // Ширина линии.
				    strokeWidth: 2,
				    // Радиус скругления углов.
				    // Данная опция принимается только прямоугольником.
				    borderRadius: 6
				});

				map.geoObjects
				    .add(myRectangle)
				  */


	}).catch(console.error);

	
	
	map.events.add('actionend', function (e) {
		
		console.log('actionend', map.getBounds())
		//map.geoObjects.add(regions);
		var color = regions.options.get('fillColor')
		console.log(color)
		color = (color == '#ECECEC') ? '#ECECEE' : '#ECECEC'

		regions.options.set('fillColor', color)


	});
	// geometrychange


	



}catch(e){
	console.log(e)
}

	
});
