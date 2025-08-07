$(function(){
	function api(uri, data){
		return $.post(location.pathname, {uri: uri, data: JSON.stringify(data)})
	}

	var form = $('.etg-form');
	var input = form.find('.target input')
	var checkin = form.find('.checkin input')
	var checkout = form.find('.checkout input')
	var guests = form.find('.guests')

	var item = {
			id: 2395, name: "Москва", type: "City", 
			country_code: "RU", list: "regions"
		}
	//var item = {"id":965845965,"name":"Гагарин","type":"Airport","country_code":"RU","list":"regions"}
	item = null;
	if(Etg.test)
		item = {id: 965824684, name: "Кандалакша", type: "City", country_code: "RU", list: "regions"};

	
	initSearch(item);
	initDates();
	initGuests();
	input.focus();

	function initDates(){
		var locale = 'ru'
		var FMT = 'DD.MM.YYYY', ISO = 'YYYY-MM-DD'
		// сегодня
		var today = moment().startOf('day'); 
		var tomorrow = moment(today).add(1, 'days')
		// ближайшие выходные  - ставим по умолчанию
		var saturday = moment(today).day(6) // суббота
		var sunday = moment(saturday).add(1, 'days') // суббота + день

		checkin.datetimepicker({format: FMT, locale: locale, minDate: today});
		checkout.datetimepicker({format: FMT, locale: locale, minDate: tomorrow});

		setCheckin(saturday); 	
		setCheckout(sunday);


		checkin.on("dp.change", function (e) {
			setCheckin(e.date || e.oldDate); 
		});
		checkout.on("dp.change", function (e) {
			setCheckout(e.date || e.oldDate); 
		});
		checkin.on("blur", function(){
			checkin.val(checkin.data('ui'))
		})
		checkout.on("blur", function(){
			checkout.val(checkout.data('ui'))
		})

		function setCheckin(date) {
			setDate(checkin, date); 	
			var dp  = checkout.data("DateTimePicker")
			dp.maxDate(false);
			dp.minDate(false);
			dp.maxDate(moment(date).add(30, 'days'));
			dp.minDate(moment(date).add(1, 'days'));
		}
		function setCheckout(date) {
			setDate(checkout, date); 	
		}
		function setDate(input, date){
			input.val(date.format(FMT))
			input.data('ui', date.format(FMT));
			input.data('iso', date.format(ISO));
		}
	}
	
	
	function initGuests(){
		gdialog = guests.find('.gdialog')
		
		var rooms = gdialog.find('.rooms');	
		
		var data = [{adults:2,children:[]}];
		rooms.empty()
		for(var i = 0; i < data.length; i++)
			appendRoom(data[i])
		updateRooms();
	

		function appendRoom(g){
			var num = rooms.find('.room').length + 1
			var room = $('<div class="room clearfix">').appendTo(rooms);
			var col = $('<div class="left">').appendTo(room)
			$('<div class="title">').text(num + " номер").appendTo(col)
			if(num > 1) $('<a href="#" class="removeroom">Удалить</a>').appendTo(col);

			col = $('<div class="right clearfix">').appendTo(room)
			$('<div class="c2">').text('Взрослые').appendTo(col)
			$('<div class="c2">').text('Дети').appendTo(col)

			var as = createSpinner(g.adults).addClass('adults').data({min:1, max:6}) 
			var cs = createSpinner(g.children.length).addClass('children').data({min:0, max:4}) 
			$('<div class="c2">').append(as).appendTo(col)
			$('<div class="c2">').append(cs).appendTo(col)

			var ages = $('<div class="ages clearfix">').appendTo(col)
			.toggle(g.children.length > 0)
			$('<div>').text('Возраст ребёнка').appendTo(ages);
			for(var j = 0; j < g.children.length; j++){
				var s = createSpinner(g.children[j]).addClass('age').data({min:0, max:17})
				$('<div class="c2">').append(s).appendTo(ages)
			}
			return room;
		}
		guests.on('click', '.value', function(){
			gdialog.toggle();
		})
		gdialog.on('click', '.addroom', function(e){
			e.preventDefault()
			appendRoom({adults:2,children:[]})
			updateRooms()
		})
		gdialog.on('click', '.removeroom', function(e){
			e.preventDefault()
			$(this).closest('.room').remove()
			rooms.find('.room .title').each(function(i){
				$(this).text((i+1) + " номер")
			})
			updateRooms()

		})
		gdialog.on('click', '.roomsready', function(e){
			e.preventDefault()
			updateRooms()
			gdialog.hide()
		})

		function createSpinner(val){
			var div =  $('<div class="spinner">')
			$('<span class="dec">－</span>').appendTo(div)
			$('<span class="val"></span>').text(val).appendTo(div)
			$('<span class="inc">＋</span>').appendTo(div)
			return div;
		}
		$(document).on('click', '.spinner .inc', function(){
			var spinner = $(this).parent(),
				data = spinner.data(),
				value = spinner.find('.val'),
				val = parseInt(value.text())+1
			if(val > data.max) return
			value.text(val)
			if(spinner.hasClass('children')){
				var ages = spinner.closest('.room').find('.ages').show()
				var s = createSpinner(0).addClass('age').data({min:0, max:17})
				$('<div class="c2">').append(s).appendTo(ages)
			}
			updateRooms()
		})
		$(document).on('click', '.spinner .dec', function(){
			var spinner = $(this).parent(),
				data = spinner.data(),
				value = spinner.find('.val'),
				val = parseInt(value.text()) - 1
			if(val < data.min)
				return;
			value.text(val)
			if(spinner.hasClass('children')){
				var ages = spinner.closest('.room').find('.ages')
				ages.find('.c2').last().remove()
				ages.toggle(ages.find('.c2').length > 0)
			}
			updateRooms()
		})

		function updateRooms(){
			//console.log("updateRooms")
			var list = [], total = 0;
			rooms.find('.room').each(function(){
				var r = $(this)
				var num = r.find('.adults .val').text()
				var adults = parseInt(num)
				var children = [];
				r.find('.age .val').each(function(){
					var age = $(this).text()
					children.push(parseInt(age))
				})
				list.push({
					adults: adults, 
					children: children	
				})
				total += adults + children.length;
			})
			guests.find('.key').text("номеров: "+list.length)
			guests.find('.value').text("гостей: "+total)
			guests.data('guests', list)
		}
	}
	
	function initSearch(item){
		if(item){
			input.val(item.name)
			input.data('target', item)
		}


		var suggests = form.find('.target .suggests')
		input.on('focus', processInput)
		input.on('input', processInput) // keypress ???
		input.on('blur', function(){
			setTimeout(function(){
				suggests.hide();
				var target = input.data('target')
				if(target) input.val(target.name)
			}, 300)
		})
		suggests.on('click', 'li', function(){
			var item = $(this).data('item')
			//console.log("SEARCH SELECT ", item)
			input.val(item.name)
			input.data('target', item)
			updateForm()
		})


		function processInput(){
			var query = input.val().trim()
			if(query.length == 0){
				suggests.hide();
				return;		
			}
			api('autocomplete', {query:query})
			.done(function(res){
				updateSuggests(JSON.parse(res))
			})	
			.fail(function(){
				suggests.hide();
			})
		}	
		function updateSuggests(data){
			var parts = ['regions', 'hotels'];
			var show = false;
			for(var t = 0; t < parts.length; t++){
				var part = parts[t], 
					list = data[part],
					elem = suggests.find('.'+part),
					ul = elem.find('ul')
				if(list && list.length){
					ul.empty()
					for(var i = 0; i < list.length; i++){
						var item = list[i];
						item.list = part
						$('<li>').appendTo(ul)
						 .text(item.name)
						 .data('item', item)
						 show = true;
					}
					elem.show();
				}else{
					elem.hide();
				}
			}
			suggests.toggle(show)
		}
	}

	function updateForm(){
	}

	form.on('click', '.search', function(){
		gdialog.hide();
		var data = {
			target: input.data('target'),
			guests: guests.data('guests'), 
			checkin: checkin.data('iso'),
			checkout: checkout.data('iso'),
		}
		data.guests.sort(function(a, b){
			if(a.adults > b.adults) return -1;
			if(a.adults < b.adults) return +1;
			if(a.children.length > b.children.length) return -1;
			if(a.children.length < b.children.length) return +1;
			return 0;
		})
		//console.log(data.guests)
		if(data.target){
			form.trigger('etg:search', [data])
		}else{
			input.focus();
		}
		
	})

})
