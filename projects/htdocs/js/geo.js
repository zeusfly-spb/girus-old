
// ввод координат
$(function(){
	var ID = 1; 

	$('[data-map]').each(function(){
		init(this)
	})

	function init(elem) {
		elem = $(elem)
		elem.attr('autocomplete', 'off')
		// интерфейс
		elem.wrap('<div>')
		var wrapper = elem.parent().css('position', 'relative');
		var control = $('<div class="map-control">').hide().insertAfter(wrapper)
		// кнопки очистки поля и разворачивания карты
		var css = {position:'absolute', cursor:'pointer', top: '10px'}
		$('<span class="glyphicon glyphicon-remove" title="Удалить"></span>')
			.css(css).css('right','30px')
			.insertAfter(elem)
			.click(function(){
				elem.val('').trigger('change')
			})
		var toggler = $('<span class="glyphicon glyphicon-chevron-down" title="Показать карту"></span>')
			.css(css).css('right','10px')
			.insertAfter(elem)
			.click(function() {
				control.toggle().trigger('change');
			})
		control.change(function(){
			var up = 'glyphicon-chevron-up';
			var down = 'glyphicon-chevron-down';
			if(control.is(':visible'))
				toggler.removeClass(down).addClass(up)
			else
				toggler.removeClass(up).addClass(down)
		})
		elem.focus(function(argument) {
			control.show().trigger('change')
		})

		elem.keydown(function(e){
			if(e.keyCode == 13) {
				elem.trigger('change');
				e.preventDefault();
				return false;
			}
		});

		
		// содержимое контрола карты
		$('<div class="help-block">').appendTo(control)
			.text('Установите координаты двойным кликом по карте или перетаскиванием метки')
		var id = 'map_'+(ID++);
		var mapdiv = $('<div id="'+id+'" class="map-element">').appendTo(control)
		mapdiv.css({width:'100%', 'height': '300px'})

		
		var map = null;
		initYandexMap({
			elementId: id,
			mapReady: function(mapopbj){
				map = mapopbj;
				updatePlacemark();
			},
			placemarkMoved: function(coords){
				setInputCoords(coords);
			}
		})
		

		// переместить маркер в координаты, указанные в поле ввода
		function updatePlacemark(){
			map.movePlacemark(getInputCoords())
		}

		// установить координаты в поле ввода и переместить маркер
		function setCoordinates(coords){
			setInputCoords(coords)
			updatePlacemark()
		}


	
		// установить координаты в поле ввода
		function setInputCoords(coords){
			elem.val(formatCoords(coords))
		}
		// получить координаты из поля ввода
		function getInputCoords(){
			var str = elem.val().trim();
			if(str == '')
				return null;
			str = str.split(/ *, */);
			return [
				parseFloat(str[0]), 
				parseFloat(str[1])
			];
		}
		// обработка изменения координат в поле 
		elem.change(function(){
			checkCoordinates(elem.val())
		})

		function formatCoords(coords) {
			if(coords)
				return coords[0].toFixed(5)+', '+coords[1].toFixed(5)
			else
				return '';
		}


		/*
		Форматы координат:
		[dir]  =  N, E, W, S или С, В, З, Ю, либо "с.ш.", "в.д.", "з.д." и "ю.ш.".
		Знаки: +N +E -S -W
		Форматы 
			+-float, +-float (знак "+" необязательный)
			float [direction] * , float [direction] (в любом порядке)
			[direction]float  , [direction]float  (в любом порядке)
			+-deg°mm'ss", +-deg°mm'ss"
			deg°mm'ss" [direction], deg°mm'ss" [direction]
			ss - может быть дробным числом
		*/
		
	

		function checkCoordinates(val){
			val = val.trim();
			if(val == ''){
				 setCoordinates(null);
				 return;
			}
			var match;
			if(match = val.match(/^([\-\+]?\d+|[\-\+]?\d+\.\d+)[ ,]+([\-\+]?\d+|[\-\+]?\d+\.\d+)$/)){
				var point = [
					parseFloat(match[1]), 
					parseFloat(match[2])
				]
				//console.log(match, point);
				if(checkLat(point[0]) && checkLon(point[1])){
					setCoordinates(point)
					
				}else if(checkLat(point[1]) && checkLon(point[0])){
					point = [point[1], point[0]]
					var str = formatCoords(point)
					var msg = 'Координаты указаны неверно.\n';
					msg += 'Сначала указывается широта, затем долгота.\n';
					msg += 'Исправить на ' + str + '?'
					if(confirm(msg))
						setCoordinates(point)
				}else{
					alert('Координаты указаны неверно!')
				}
				
			}else{
				//console.log('no matches')
			}
		}
		function checkLat(val){
			return (-90 < val && val < 90)
		}
		function checkLon(val){
			return (-180 < val && val < 180)
		}
	}

	// инициализация карты
	function initYandexMap(options){
		options = $.extend({
			mapReady:function(map){},
			placemarkMoved:function(coords){},
		}, options);
		
		ymaps.ready(function(){
			// координаты по умолчанию
			var coords = [55.751574, 37.573856];
			var conf = {
				center: coords,
				zoom: 7,
				controls: ["zoomControl", "typeSelector", "fullscreenControl"] 
			};
			var map = new ymaps.Map(options.elementId, conf);
			// текущая точка и результат поиска 
			var placemark = new ymaps.Placemark(coords, {
				name:'name',
				description:'description',
			}, {
				preset: "islands#redDotIcon",
				openBalloonOnClick:false,
				draggable: true,
				visible: false
			});
			map.geoObjects.add(placemark);

			placemark.events.add('dragend', function(){
				options.placemarkMoved(placemark.geometry.getCoordinates());
			});
			map.events.add('dblclick', function(e){
				e.preventDefault()
				var coords = e.get('coords');
				setPlacemarkCoords(coords)
			})

			function setPlacemarkCoords(coords){
				options.placemarkMoved(coords);
				placemark.geometry.setCoordinates(coords)
				if(placemark.options.get('visible')){
					map.panTo(coords)
				}else{
					placemark.options.set('visible', true)
					map.setCenter(coords)
				}
			}


			options.mapReady({
				movePlacemark: function (coords){
					if(coords != null){
						map.setCenter(coords, map.getZoom(), {checkZoomRange:true})
						placemark.geometry.setCoordinates(coords)
						placemark.options.set('visible', true)
					}else{
						placemark.options.set('visible', false)
					}
				}
			});

			//  поиск на карте
			var provider = 'yandex#search'
			search = new ymaps.control.SearchControl({options: {provider: provider}});
			map.controls.add(search);


			var html = '<div class="bl-header" style="font-weight:bold">$[properties.name]</div>';
			html += '<div class="bl-category">$[properties.categoriesText]</div>';
			html += '<div>$[properties.description]</div>';
			html += '<div class="bl-buttons" style="text-align:right"><span class="select-point btn btn-primary" data-coords="$[properties.coords]">Выбрать эту точку</span></div>';
			var balloonLayout = ymaps.templateLayoutFactory.createClass(html);


			search.events.add('load', function (e) {
				console.log('search.load'); 
				var list = search.getResultsArray();
				for(var i = 0; i < list.length; i++){
					var r = list[i]
					var coords = r.geometry.getCoordinates();
					r.properties.set('coords', coords);
					r.options.set('balloonContentLayout', balloonLayout)
					r.options.set('balloonPanelMaxMapArea', 0)
					
				}
			})
			$(document).on('click', '.select-point',  function(e){
				var coords = $(this).data('coords')
				coords = coords.split(',')
				coords = [
					parseFloat(coords[0]), 
					parseFloat(coords[1])
				]
				console.log('point selected', coords)
				setPlacemarkCoords(coords)
				search.options.set('noSuggestPanel', true)
				search.clear();
				search.options.set('noSuggestPanel', false)
				//search.hideResult();
			})


		});
	}

})
