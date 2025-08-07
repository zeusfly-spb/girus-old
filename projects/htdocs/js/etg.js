var Etg  = {};

Etg.test = false;
//Etg.test = (location.host == "girus.localhost");


Etg.api = function(uri, data){
	return $.ajax({
		type: "POST",
		url: location.pathname,
		data: {uri: uri, data: JSON.stringify(data)},
		dataType: "json"
	}).done(function(){
		Etg.showLoading(null);
	})
	.fail(function(){
		Etg.showError()
	})	
}
Etg.init = function(){
	this.bookingData = null

	this.getRoomCount = function(){
		return this.bookingData.guests.length
	}
	this.getCheckin = function(){
		return iso2ui(this.bookingData.checkin)
	}
	this.getCheckout = function(){
		return iso2ui(this.bookingData.checkout)
	}
	function iso2ui(date){
		date = date.split('-')
		return date[2]+'.'+date[1]+'.'+date[0];
	}


	this.showError = function(){
		alert('Извините, сервис временно недоступен')
	}
	this.showLoading = function(text){
		if(text){ 
			$('.message .text').text(text);
			$('.message').show();
		}else{ 
			$('.message').hide();
		}
	}	

	this.switchPage = function(page){
		$('.pages > div').hide();
		$('.pages > '+page).show();

	}
	this.initStatic();
	this.initGallery();
	this.initSlider();
	this.switchPage('.init')
	
}
Etg.initStatic = function(){
	var static = {
		conf: {},
		getString: function(value, list){
			for(var i = 0; i < list.length; i++)
				if(list[i].name == value){
					return list[i].locale.ru
				}
			return value
		},
		getMeal: function(value){
			return this.getString(value, this.conf.data.meals);
		},
		getRoomAmenities: function(value){
			return this.getString(value, this.conf.data.room_amenities);
		},
		getTax: function(value){
			return this.getString(value, this.conf.data.taxes);
		},
		getPaymentType: function(value){
			return value =='now' ? 'Оплата на сайте' : 'Оплата на месте'
		}
	}
	$.get('/js/etg/static.json', function(res){
		static.conf = res;
	})
	this.static = static;


	this.getHotelName = function(hotel){
		var name = hotel._data.name;
		if(hotel._data.star_rating > 0)
			name += " "+hotel._data.star_rating+"*"
		return name;
		
	}

	this.getHotelAddr = function (hotel){
		return  hotel._data.region.name +", " + hotel._data.address;
	}
	this.getRoomName = function(rate){
		var name = rate.room_name;
		var rcount = this.getRoomCount()
		if(rcount > 1) name = rcount +' x ' + name; 
		return name;
	}
}


Etg.initGallery = function(){
	$(document).on('click', '.gallery .controls a', function(e){
		e.preventDefault()
		e.stopPropagation();
		var step = $(this).hasClass('prev') ? -1 : +1,
			gallery = $(this).closest('.gallery'),
			index = gallery.data('index')*1,
			imgs = gallery.find('img'), 
			count = imgs.length
		$(imgs.get(index)).hide()
		index += step;
		if(index < 0) index = count-1
		if(index >= count) index = 0
		$(imgs.get(index)).show()
		gallery.data('index', index)
		gallery.find('.num').text((index+1) +" из "+count)
	})
}


Etg.renderGallery = function(images){
	var div = $('<div class="gallery">').data('index', 0)
	var icount = images.length
	if(icount > 1){ 
		var ctl = $('<div class="controls">').appendTo(div)
		$('<a class="prev" href="#">❮</a>').appendTo(ctl)
		$('<span class="num"></span>').appendTo(ctl).text('1 из '+icount)
		$('<a class="next" href="#">❯</a>').appendTo(ctl)
	}
	var view = $('<div class="view">').appendTo(div)
	for(var i = 0; i < icount; i++){
		var url = images[i]
		url = url.replace('{size}', '240x240')
		var img = new Image();
		img.onload = function(){
			$('<img width="240" height="240">')
				.attr('src', this.src)
				.appendTo(view)	
				.toggle(view.children().length == 1)
		};
		img.src = url;

	}
	return div;
}


Etg.initSlider = function(){
	$(document).on('click', '.slider .controls a', function(e){
		e.preventDefault()
		e.stopPropagation();
		var slider = $(this).closest('.slider')
		var step = $(this).hasClass('prev') ? -240 : +240
		var scroll = slider.find('.scroll')
		var view = slider.find('.view')
		console.log(view.scrollLeft(), scroll.scrollLeft())
		scroll.scrollLeft( scroll.scrollLeft() + step)
		
	})
}



Etg.renderSlider = function(images){
	var div = $('<div class="slider">')
	var icount = images.length
	
	if(icount > 1){ 
		var ctl = $('<div class="controls">').appendTo(div)
		$('<a class="prev" href="#">❮</a>').appendTo(ctl)
		$('<a class="next" href="#">❯</a>').appendTo(ctl)
	}
	var scroll = $('<div class="scroll">').appendTo(div)
	var view = $('<div class="view">').appendTo(scroll)
	//view.css('width', (icount * 240)+'px')
	for(var i = 0; i < icount; i++){
		var url = images[i]
		url = url.replace('{size}', '240x240')
		var img = new Image();
		img.onload = function(){
			$('<img width="240" height="240">').attr('src', this.src).appendTo(view)	
			view.width(view.children().length * 240)
		};
		img.src = url;
		// 7440
		// /img/transparent.png
		
	}

	return div;
}

Etg.renderHotels = function(hotels){
	var out = $('.result .list')
	for(var i = 0; i < hotels.length; i++)
		renderHotel(hotels[i]).appendTo(out)

	function renderHotel(hotel){
		var main = $('<div class="hotel clearfix">').data('hotel', hotel)
		Etg.renderGallery(hotel._data.images).appendTo(main)
		var div = $('<div class="hotel_info">').appendTo(main)

		$('<a class="hotel_name" href="#">').text(Etg.getHotelName(hotel)).appendTo(div)
		$('<div class="hotel_addr">').append(Etg.getHotelAddr(hotel)).appendTo(div)
		
		renderRate(hotel.rates[0]).appendTo(div)
		var button = $('<a  href="#" class="btn btn-primary view-hotel">').text('Пoказать все номера')
		$('<div class="text-right">').append(button).appendTo(div)

		return main;
	}
	function renderRate(rate){
		var div = $('<div class="rate">')
		$('<div class="room_name">').text(Etg.getRoomName(rate)).appendTo(div)

		var options = $('<ul class="options">').appendTo(div)
		$('<li>').text(Etg.static.getMeal(rate.meal)).appendTo(options)// питание
		var list = rate.amenities_data
		for(var i = 0; i < list.length; i++){
			var item = list[i]
			var text = Etg.static.getRoomAmenities(item)
			$('<li>').text(text).appendTo(options)
		}
		
		var list = rate.payment_options.payment_types
		for(var i = 0; i < list.length; i++){
			var p = list[i]
			//$('<div class="payment_type">').appendTo(div)
			//	.text(Etg.static.getPaymentType(p.type))
			$('<div class="price">').appendTo(div)
				.text(p.show_amount +" " + p.show_currency_code)
		}
		return div;
	}
}


Etg.searchRegion = function(region_id, offset){
	offset = offset || 0
	console.log('searchRegion', offset)
	
	if(offset == 0)
		Etg.showLoading('Поиск отелей...');
	var req = {
		region_id: region_id,
		guests: Etg.bookingData.guests, 
		checkin: Etg.bookingData.checkin, 
		checkout: Etg.bookingData.checkout , 
		offset: offset 
	}
	Etg.api('search_region', req).done(function(res){
		if(offset == 0)
			initSearchResults(res.total_hotels)
		showSearchResults(res, region_id, offset)
	})	

	function initSearchResults(count){
		var title = Etg.bookingData.target.name;
		title += ', c ' + Etg.getCheckin()
		title += ' по ' + Etg.getCheckout()
		$('.result .title').text(title)
		$('.result .count').text(count ? 'Найдено отелей: '+count : 'Отели не найдены.');
		$('.result .list').empty()
		$('.result .next').hide()
		Etg.switchPage('.result')
	}

	function showSearchResults(res, region_id, offset){
		var btn = $('.result .next-hotels').off('click').hide()
		if(! res.total_hotels)
			return;
		Etg.renderHotels(res.hotels)
		if(res.next)
			btn.show().click(function(e){
				e.preventDefault();
				Etg.searchRegion(region_id, res.next)
			})
	}	
	
}

Etg.renderHotelPage = function (hotel){

	console.log("renderPage", hotel)
	var page = $('.page').data('hotel', hotel);
	var div = $('.page .content').empty();
	var name = 
	$('<div class="hotel_name">').text(Etg.getHotelName(hotel)).appendTo(div)
	$('<div class="hotel_addr">').append(Etg.getHotelAddr(hotel)).appendTo(div)
	Etg.renderSlider(hotel._data.images).appendTo(div)
	
	var rdiv = $('<div class="rates">').appendTo(div)
	if(hotel.rates && hotel.rates.length){
		for(var i = 0; i < hotel.rates.length; i++)
			renderPageRate(hotel.rates[i]).appendTo(rdiv)
	}else{
		$('<p class="norates">')
		.text('Все номера распроданы')
		.appendTo(rdiv)
	}
	renderDescription(hotel._data.description_struct)
	renderAmenityGroups(hotel._data.amenity_groups);
	renderPolicy(
		hotel._data.policy_struct, 
		hotel._data.check_in_time,
		hotel._data.check_out_time
	)
	Etg.switchPage('.page')

	function renderDescription(desc){
		if(desc.length == 0) return;
		var ddiv = $('<div class="hotel_desc">').appendTo(div);
		$('<div class="title">Описание отеля</div>').appendTo(ddiv);
		for(var i = 0; i < desc.length; i++){
			var d = desc[i]
			$('<div class="subtitle"></div>').text(d.title).appendTo(ddiv);
			for(var j = 0; j < d.paragraphs.length; j++)
				$('<p>').text(d.paragraphs[j]).appendTo(ddiv);

		}
	}

	function renderAmenityGroups(ag){
		if(ag.length == 0) return;
		var ddiv = $('<div class="hotel_amenity">').appendTo(div);
		$('<div class="title">Все услуги и удобства</div>').appendTo(ddiv);
		var cols = $('<div class="columns">').appendTo(ddiv);
		for(var i = 0; i < ag.length; i++){
			var g = ag[i]
			$('<div class="subtitle"></div>').text(g.group_name).appendTo(cols);
			var ul = $('<ul class="options">').appendTo(cols)
			for(var j = 0; j < g.amenities.length; j++)
				$('<li>').text(g.amenities[j]).appendTo(ul);

		}
	}



	function renderPolicy(policy, checkin, checkout){


		if(policy.length == 0 && checkin == '' && checkout == '') return;
		


		var ddiv = $('<div class="hotel_policy">').appendTo(div);
		$('<div class="title">Политики отеля</div>').appendTo(ddiv);
		if(checkin != '' || checkout != ''){
			$('<div class="subtitle">Заселение и выезд</div>').appendTo(ddiv);
			if(checkin != '') $('<p>Время заселения: с </p>').append(checkin).appendTo(ddiv);
			if(checkout != '') $('<p>Время выезда: до  с </p>').append(checkout).appendTo(ddiv);
		}

		for(var i = 0; i < policy.length; i++){
			var p = policy[i]
			$('<div class="subtitle"></div>').text(p.title).appendTo(ddiv);
			for(var j = 0; j < p.paragraphs.length; j++)
				$('<p>').text(p.paragraphs[j]).appendTo(ddiv);
		}
	}


	function renderPageRate(rate){
		var div = $('<div class="rate">').data('rate', rate)

		var name = rate.room_name;
		var rcount = Etg.bookingData.guests.length
		if(rcount > 1) name = rcount +' x ' + name; 
		$('<div class="room_name">').text(name).appendTo(div)
		
		var row = $('<div class="row">').appendTo(div)
		var col1 = $('<div class="col-md-6">').appendTo(row)
		var col2 = $('<div class="col-md-4">').appendTo(row)
		var col3 = $('<div class="col-md-2">').appendTo(row)

		


		var options = $('<ul class="options">').appendTo(col1)
		$('<li>').text(Etg.static.getMeal(rate.meal)).appendTo(options)// питание
		var list = rate.amenities_data
		for(var i = 0; i < list.length; i++){
			var item = list[i]
			var text = Etg.static.getRoomAmenities(item)
			$('<li>').text(text).appendTo(options)
		}
		
		var list = rate.payment_options.payment_types
		for(var i = 0; i < list.length; i++){
			var p = list[i]
			$('<div class="price">').appendTo(col2)
			.text(p.show_amount +" " + p.show_currency_code)
			//$('<div class="payment_type">').appendTo(col2)
			//	.text(Etg.static.getPaymentType(p.type))
			// payment_options


			var cancels = Etg.getCanceStrings(p)
			if(cancels){
				var cdiv = $('<div class="cancel">').appendTo(col2);
				$('<a href="#" class="has-popover">').text('Политика отмены').appendTo(cdiv)
				.click(function(e){
					e.preventDefault()
					lib.showModal({
						header: 'Политика отмены',
						body:  cancels.join('<br>')
					})
				})
			}

			var taxes = Etg.renderTaxes(p);
			if(taxes){
				var tdiv = $('<div class="taxes">').appendTo(col2)
				$('<a href="#" class="has-popover">').appendTo(tdiv)
				.text('Налоги и сборы')
				
				.click(function(e){
					e.preventDefault()
					lib.showModal({
						header: 'Стоимость',
						body: taxes
					})
				})
			}
			//if(p.commission_info && p.commission_info.show )
			//commission_info
			//cancellation_penalties
		}
		var button = $('<a href="#" class="btn btn-primary btn-book">')
			.text('Забронировать')
		$('<div class="text-right">').append(button).appendTo(col3)
		return div;
	}


	
}
Etg.getCanceStrings = function(pay){
	var cp = pay.cancellation_penalties
	if(! cp) return null;
	var total = pay.show_amount
	var curr = pay.show_currency_code
	var strings = []
	//var free = cp.free_cancellation_before;
	//if(free) strings.push("Бесплатная отмена до " + fmtTime(free))
	for(var i = 0; i < cp.policies.length; i++)
		strings.push(getCancelString(cp.policies[i], total, curr))
	return strings;

	function getCancelString(p, total, curr){
		var time;
		if(p.start_at && p.end_at)
			time = " с " + fmtTime(p.start_at) + " по " + fmtTime(p.start_at);
		else if(p.start_at)
			time = " после " + fmtTime(p.start_at);
		else if(p.end_at)
			time = " до " + fmtTime(p.end_at);
		else
			time = ""
		if(p.amount_show == "0.00")
			return "Бесплатная отмена "+ time
		if(p.amount_show == total)
			return "При отмене "+time+" стоимость номера не возвращается."
		return "При отмене "+time+" штраф " + p.amount_show+" " + curr
	}
	function fmtTime(time){
		return time.replace(
			/(\d+)-(\d+)-(\d+)T(\d+:\d+):(\d+)/, 
			"$3.$2.$1 $4"
		);
	}
}

Etg.renderTaxes = function(p){
		/*
		if(p.vat_data){
			var vat = "Стоимость ";
			if(! p.vat_dataюincluded) vat += "не "
			vat += "включает НДС ";
			vat += value + " " + p.show_currency_code;
			$('<div class="vat">').text(vat).appendTo(col2)
		}
		*/
		if(! p.tax_data) return null
		if(! p.tax_data.taxes) return null
		if(! p.tax_data.taxes.length) return null
		var on = [], off = []
		for(var j = 0; j < p.tax_data.taxes.length; j++){
			var t = p.tax_data.taxes[j];
			var r = {
				name: Etg.static.getTax(t.name), 	
				value: t.amount + " " + t.currency_code
			}
			if(t.included_by_supplier)
				on.push(r)
			else
				off.push(r)
		}
		if(on.length+off.length == 0)
			return null;
		var taxes  = [];
		if(on.length) taxes.push({name: "В стоимость включено:",list:on})
		if(off.length) taxes.push({name: "В стоимость не включено:",list:off})
		var div = $('<div class="taxes">')
		for(var j = 0; j < taxes.length; j++){
			var part = taxes[j]
			$('<div class="subtitle">').text(part.name).appendTo(div)
			var table = $('<table style="width:100%">').appendTo(div)
			for(var k = 0; k < part.list.length; k++){
				var t =  part.list[k];
				var tr = $('<tr>').appendTo(table)
				$('<td>').text(t.name).appendTo(tr)
				$('<td class="text-right">').text(t.value).appendTo(tr)
				
			}
		}
		return div;
	}


Etg.searchHotel = function(hotel_id, fromList){
	$('.page .back a').toggle(fromList);

	var bd = Etg.bookingData;
	var data = {
		id: hotel_id, 
		guests: bd.guests,
		checkin: bd.checkin, 
		checkout: bd.checkout
	};
	Etg.showLoading('Загрузка данных...')
	Etg.api('hotel', data).done(function(res){
		Etg.renderHotelPage(res)
	})	
}	


Etg.renderBookingForm = function(hotel, rate, book){
	//$('<pre>').text(JSON.stringify(book, null, ' ')).appendTo(div)
	var div = $('.booking .content').empty()
	$('<h1>Бронирование</h1>').appendTo(div)

	


	var form = $('<div class="etg-booking-form">').appendTo(div);
	addInfoFields(hotel, rate);

	var paytype = book.paytype;
	$('<div clas="cost">').appendTo(form)
		.append('Cтоимость номера: ')
		.append('<b>'+paytype.amount+'</b>')
		.append(' ' + paytype.currency_code)
	addCommonFields();
	addRooms();
	if(paytype.is_need_credit_card_data)
		addCardFields();
	var submit = $('<div class="submit">').appendTo(form)

	$('<a href="#" class="btn btn-primary btn-booking">')
	.appendTo(submit)
	.text('Забронировать')
	.click(function(e){
		e.preventDefault();
		var rooms =  getRooms();
		if(typeof rooms === 'string'){
			alert(rooms)
			return;
		}
		var values = getValues();
		var error = Etg.validateForm(values, paytype);
		if(error){
			alert(error)
			return;
		}
		var data = {
			token: book.token,
			id: book.partner_order_id
		}
		data.book = {
			item_id: book.item_id, 
			order_id: book.order_id, 
			book_hash: rate.book_hash,
			paytype: paytype,
			form: values,
			rooms: rooms 
		};
		data.info = {
			hotel_id: hotel.id, 
			hotel_name:Etg.getHotelName(hotel),
			hotel_addr: Etg.getHotelAddr(hotel),
			room_name: Etg.getRoomName(rate),
			guests: Etg.bookingData.guests,
			checkin: Etg.getCheckin(),
			checkout: Etg.getCheckout(),
			cost: paytype.amount+' '+paytype.currency_code
		}
		//$('.booking').trigger('etg:booking', [data])
		//Etg.showLoading('Бронирование...')
		
		$('<p class="text-center">').text('Бронирование...').insertAfter(form)
		var p = $('<div class="progress">')
		.css({maxWidth: '500px',  margin: '10px auto'})
		.append('<div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: 100%">')
		.insertAfter(form)

		form.hide();
		Etg.api('booking', data).done(function(res){
			location = res.url;
		})	

	})
	$('<br>').appendTo(form)
	//=- оconsole.log(book)
	var pt = rate.payment_options.payment_types[0]
	var cancels = Etg.getCanceStrings(pt)
	if(cancels){
		$('<div class="subtitle">').text("Политика отмены:").appendTo(form)
		for(var i = 0; i < cancels.length; i++)
			$('<div>').text(cancels[i]).appendTo(form)

	}
	var taxes = Etg.renderTaxes(pt);
	if(taxes) taxes.appendTo(form);
	


	Etg.switchPage('.booking')

	function getValues(){
		var values = {}
		values.first_name = getValue('first_name', ' ')
		values.last_name = getValue('last_name', ' ')
		values.email = getValue('email', '')
		values.phone = getValue('phone', '')
		
		if(paytype.is_need_credit_card_data){
			values.holder = getValue('holder', ' ')
			values.number = getValue('number', '')
			values.month = getValue('month', '')
			values.year = getValue('year', '')
			if(paytype.is_need_cvc){
				values.cvc = getValue('cvc', '')
			}
		}
		return values;
	}
	function getValue(name, white){
		return form.find('[name="'+name+'"]').val().trim().replace(/\s+/g, white)
	}

	function addInfoFields(hotel, rate){
		$('<div class="hotel_name">').text(Etg.getHotelName(hotel)).appendTo(form)
		$('<div class="hotel_addr">').append(Etg.getHotelAddr(hotel)).appendTo(form)
		$('<div clas="room_name">').text(Etg.getRoomName(rate)).appendTo(form)
		$('<div clas="dates">').append(
			'c <b>' + Etg.getCheckin() + '</b>' + 
			' по <b>' + Etg.getCheckout() + '</b>'
		).appendTo(form)		
	}

	function addCommonFields(){
		$('<div class="part">').text('Контактные данные').appendTo(form)
		$('<div>').appendTo(form)
			.append(label('Имя'))
			.append(input('first_name', 'Ivan'))
		$('<div>').appendTo(form)
			.append(label('Фамилия'))
			.append(input('last_name', 'Ivanov'))
		$('<div>').appendTo(form)
			.append(label('Электронная почта'))
			.append(input('email', 'example@mail.ru'))
		$('<div>').appendTo(form)
			.append(label('Телефон для связи'))
			.append(input('phone', '+71234567890'))
	}
	// 1 год 234 года
	function talkAge(years){
		if(years == 1) return years + ' год';
		if(1 < years && years < 5) return years + ' года';
		return years + ' лет';
	}
	function talkNumber(n){
		if(n > 10) return n;
		var nums = ['', 'Первый','Второй','Третий','Четвёртый','Пятый','Шестой','Седьмой','Восьмой','Девятый','Десятый']
		return nums[n]

	}

	function getRooms(){
		var fname = [], lname = []
		form.find('[name="guest_first_name"]').each(function(){
			var val = $(this).val().trim();
			fname.push(val)
		})
		form.find('[name="guest_last_name"]').each(function(){
			var val = $(this).val().trim();
			lname.push(val)
		})
		var error;
		error = Etg.validateGuests(fname, 'имя')
		if(error != null) return error;
		error = Etg.validateGuests(lname, 'фамилия')
		if(error != null) return error;


		var result = []
		var rooms = Etg.bookingData.guests 
		for(var i = 0; i < rooms.length; i++){
			var room = rooms[i]
			var res = [];
			for(var j = 0; j < room.adults; j++)
				res.push({
					first_name: fname.shift(),
					last_name: lname.shift()
				})
			for(var j = 0; j < room.children.length; j++)
				res.push({
					first_name: fname.shift(),
					last_name: lname.shift(),
					is_child:true, 
					age: room.children[j]
				})


			result.push({guests:res})
		}
		return result;

	}


	function addRooms(){
		$('<div class="part">').text('Укажите имена гостей').appendTo(form)

		var rooms = Etg.bookingData.guests 

		for(var i = 0; i < rooms.length; i++){
			var room = rooms[i]
			//if(rooms.length > 1)
				$('<div class="guest-room">').text(rate.room_name).appendTo(form)
			for(var j = 0; j < room.adults; j++)
			 	addGuset(room.adults > 1 ? talkNumber(j+1) + ' гость' : 'Гость')
			for(var j = 0; j < room.children.length; j++)
			 	addGuset(
			 		(room.children.length > 1 ? talkNumber(j+1) + ' ребенок': 'Ребенок') +
			 		' ('+talkAge(room.children[j])+')'
			 	)
		}
		function addGuset(name){
			$('<div class="guest-man">').text(name).appendTo(form)
			$('<div>').appendTo(form)
				.append(label('Имя'))
				.append(input('guest_first_name', 'Ivan'))
			$('<div>').appendTo(form)
				.append(label('Фамилия'))
				.append(input('guest_last_name', 'Ivanov'))

		}
	}

	function addCardFields(){
		$('<div class="part">').appendTo(form)
		.text('Оплата кредитной или дебетовой картой')

		$('<div>').appendTo(form)
			.append(label('Номер карты'))
			//.append(input('number', '1234 5678 9123 4567'))
			.append(input('number', '5555555555554477'))

		var row = $('<div class="clearfix">').appendTo(form);
		var col = $('<div class="card-date">').appendTo(row);
		label('Действует до').appendTo(col)

		var nextYear = (new Date()).getFullYear() + 1;
		$('<div class="clearfix">').appendTo(col)
			.append(input('month', '12'))
			.append('<span>/</span>')
			.append(input('year', nextYear % 100))
		if(paytype.is_need_cvc){
			$('<div class="card-cvc" >').appendTo(row)
				.append(label('CVC/CVV'))
				.append(input('cvc', 123))
		}
		$('<div>').appendTo(form)
			.append(label('Имя на карте'))
			.append(input('holder', 'Ivan Ivanov'))
	}
	function label(text) {
		return $('<label class="control-label">').text(text);
	}

	function input(name,  placeholder){
		var input = $('<input type="text" class="form-control">')
			.attr('name', name)
			.attr('placeholder', placeholder)
			if(Etg.test)
				input.attr('value', placeholder)
		return input;
	}	

}
Etg.validateGuests = function(values, field){
	var re = new XRegExp("([\\p{L}\\p{Bengali}\\p{Hebrew}\\p{Devanagari}])+([\\p{L}\\p{Bengali}\\p{Hebrew}\\p{Devanagari}'-,.\\s])*$")
	for(var i = 0; i < values.length; i++){
		var value = values[i]
		if(value == '')
			return 'Необходимо заполнить все поля формы!';
		//if(! re.test(value)) 
		if(! XRegExp.test(value, re))
			return 'Неверно указано '+field+': ' + value;
	}
	return null;
	
}


Etg.validateForm = function(data, paytype){
	for(name in data)
		if(data[name] == '')
			return 'Необходимо заполнить все поля формы!';
	if(! checkEmail(data.email))
		return 'Неверно указан email!';
	if(! checkPhone(data.phone))
		return 'Неверно указан телефон!';

	if(paytype.is_need_credit_card_data){
		if(! checkCard(data.number))
			return 'Неверно указан номер карты!';
		if(! checkMonth(data.month))
			return 'Неверно указан месяц!';
		if(! checkYear(data.year))
			return 'Неверно указан год!';
		if(paytype.is_need_cvc && ! checkCVC(data.cvc))
			return 'Неверно указан cvc!';
	}
	return null;

	function checkEmail(val){
		return  /^\S+@\S+\.\S+$/.test(val)
	}
	function checkPhone(val){
		return /^\+?[0-9]+$/.test(val)
	}
	function checkDigits(val){
		return /^[0-9]+$/.test(val);
	}
	function checkNumberRange(val, min, max){
		if(! checkDigits(val)) return false;
		val = parseInt(val)
		return min <= val && val <= max;
	}
	function checkNumberLen(val, min, max){
		if(! checkDigits(val)) return false;
		var len = val.length
		return min <= len && len <= max;
	}
	function checkMonth(val){
		return checkNumberRange(val, 1, 12);
	}
	function checkYear(val){
		var year = (new Date()).getFullYear() % 100;
		return checkNumberRange(val, year, 99);
	}
	function checkCVC(val){
		return checkNumberLen(val, 3, 3);
	}
	function checkCard(val){
		return checkNumberLen(val, 13, 19);
	}
}







$(function(){
	Etg.init();
	
	$('.etg-form').on('etg:search', function(e, data){
		Etg.bookingData = data;
		var target = data.target;
		if(target.list == 'regions')
			Etg.searchRegion(target.id, 0)
		else
			Etg.searchHotel(target.id, false);
	})
	

	// выбор отеля в списке
	$(document).on('click', '.hotel .view-hotel', function(e){
		e.preventDefault()
		var hotel = $(this).closest('.hotel').data('hotel')
		var hotel_id = hotel.id
		Etg.searchHotel(hotel_id, true);
	})
	
	$('.page .back a').click(function(e){
		e.preventDefault()
		Etg.showLoading(null)
		Etg.switchPage('.result')
	})
	$('.booking .back a').click(function(e){
		e.preventDefault()
		Etg.showLoading(null)
		Etg.switchPage('.page')
	})

	$(document).on('click' , '.rate .btn-book', function(e){
		e.preventDefault();
		var hotel = $(this).closest('.page').data('hotel')
		var rate = $(this).closest('.rate').data('rate')
		Etg.showLoading('Загрузка данных...')
		var data = { book_hash: rate.book_hash}
		Etg.api('form', data).done(function(res){
			Etg.renderBookingForm(hotel, rate, res);
		})	
	})

	



		

})
