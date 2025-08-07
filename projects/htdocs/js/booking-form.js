/**
TODO

	- в заказе сохранять offer_id в отлдельном поле!!!

*/



// базовая форма бронирования
function BookingForm(){
	var isExcursion = $('[data-booking]')[0].dataset['booking'].indexOf('timetable') !== -1;
	var buttonText = isExcursion ? L['orderform-buyexcursion'] : L['orderform-selectandbook'];
	this.cont = $('<div>');

	// кнопка сабмита формы
	var footer = $('<div class="footer">');
	var cost = $('<div class="price-block">')
		.append($('<div class="price-title">').append($('<span>').text(L['orderform-cost']))).appendTo(footer);
	var prices = $('<div class="prices">').appendTo(cost);
	var totalPrice = $('<div class="for-all">').appendTo((prices));
	var pricePerPerson = $('<div class="per-person">').appendTo((prices));
	var partnerPrice = $('<div class="partner-price">').appendTo((prices));
	var button = $('<button type="submit" data-toggle="modal" data-target="#booking-form-modal" class="btn-book" data-ym-target="book-button">')
		.text(buttonText).appendTo(footer);
	var bookButton = $('<button type="submit" class="btn-book final" data-ym-target="book-button-final">')
		.text(buttonText).appendTo($('.booking-form-modal .button-area'));

	this.render = function(target){
		$(target).append(this.cont, footer)
	};

	var booking = null;

	this.setBookingReady = function(bookingParams){
		setBookingReady(bookingParams);
	};

	button.click(function(e){
		if($('div.tour-cover').hasClass('has-columns') || $('div.tour').hasClass('has-columns')) {
			e.preventDefault();
			new expandForm();
		}
	});

	bookButton.click(function(e){
		booking =  JSON.parse($('#booking-data').val());

		if(booking.isOnStock){
			bookButton.attr('disabled', 'disabled');
			var params = {
				'booking':'booking',
				'date': booking.date,
				'id': booking.offer,
				'order_info': JSON.stringify(booking.order)
			};

			e.preventDefault();
			e.stopPropagation();
			e.stopImmediatePropagation();

			$.ajax({
				type: 'POST',
				url: urlBooking,
				data: params,
				success: function (data) {
					bookButton.attr('disabled', null);
					var needAuth = $(data).find('.auth-order');

					if(needAuth !== null && needAuth !== undefined && needAuth.length > 0) {
						$('#no-redirect').val(JSON.stringify(params));
						$('#login-modal').addClass('in').show();
						showEnter('client');
						$('.submit-error').html(needAuth.html());
					}
					else {
						window.location.href = '/ru/my/order/' + $($(data).find('.line')[0]).find('div.value').text();
					}
				},
				error: function (data) {
					console.log('booking error');
				}
			});
		}
		else{
			showNoQuota();
		}
	});

	$(document).on('click', '.modal .close', function () {
		$(this).closest('.modal').removeClass('in').hide();
	});

	// вспомогательныен утилиты

	function expandForm(){
		var buttonText = isExcursion ? L['orderform-buyexcursion'] : L['orderform-buyatrip'];
		$('.price-block').addClass('expanded');
		$('.booking-form-modal .button-area .btn-book').text(buttonText);

	}

	function setBookingReady(bookingParams){
		booking = bookingParams;
		$('#booking-data').val(JSON.stringify(booking));

		if(booking){
			$('.for-all, .per-person').empty();
			$('.for-all, .partner-price').empty();
			var totalPriceText = booking.order.cost + ' ₽';
			var perPersonPriceText = booking.order.costPerPerson + ' ₽ ' + L['orderform-perperson'];
			var partnerPriceText = booking.order.ccost ? L['orderform-partnerprice'] + ': ' + booking.order.ccost + ' ₽ ' : '';

			// if($('.price-block').hasClass('expanded'))
			// {
			// 	totalPriceText = booking.order.cost + ' ₽';
			// 	perPersonPriceText = booking.order.costPerPerson + ' ₽ ' + L['orderform-perpersonlong'];
			// }

			// Цена при выборе отеля, до бронирования.
			$('.form-booking .footer .for-all').append($('<span>').text(addDelimetr(L['orderform-from'] + ' ' + totalPriceText)));
			$('.form-booking .footer .per-person').append($('<span>').text(addDelimetr(L['orderform-from'] + ' ' + perPersonPriceText)));

			// Цена при бронировании.
			$('.booking-form-modal .for-all').append($('<span>').text(addDelimetr(totalPriceText)));
			$('.booking-form-modal .per-person').append($('<span>').text(addDelimetr(perPersonPriceText)));

			$('.partner-price').append($('<span>').text(addDelimetr(partnerPriceText)));
			// footer.show()
		}else{
			// footer.hide()
		}
	}

	this.expandForm = function(){
		return new expandForm();
	};

	this.dropdown = function (opt, type) {
		return new Dropdown(opt, type)
	};

	this.dropdownDate = function (opt) {
		opt.format = function(iso){
			return iso.replace(/(\d+)-(\d+)-(\d+)/,'$3.$2.$1')
		};

		return this.dropdown(opt, 'date')
	};

	this.line = function (elem, icon, cls, title){
		var block;

		if(cls === 'hotel')
			block = $('<div class="line" data-ym-target="line-hotel">').addClass(cls)
				.append($('<div class="line-title">').append(title)).append(elem);
		else  if(cls === 'time')
			block = $('<div class="line" data-ym-target="line-time">').addClass(cls)
				.append($('<div class="line-title">').append(title))
				.append($('<div class="timepicker-wrapper"><i><img alt="line ' + cls + ' icon" src="' + icon + '"></i>')
					.append(elem));
		else
			block = $('<div class="line" data-ym-target="line-'+cls+'">').addClass(cls)
				.append($('<div class="line-title">').append(title))
				.append('<i><img alt="line ' + cls + ' icon" src="' + icon + '"></i>')
				.append($('<div>').append(elem));

		return block;
	};

	function addDelimetr(nStr)
	{
		nStr += '';
		x = nStr.split('.');
		x1 = x[0];
		x2 = x.length > 1 ? '.' + x[1] : '';
		var rgx = /(\d+)(\d{3})/;

		while (rgx.test(x1)) {
			x1 = x1.replace(rgx, '$1' + ' ' + '$2');
		}

		return x1 + x2;
	}

	// Диалог Исчерпана квота
	function showNoQuota(){
		var modal = $('modal-noquota');

		if(modal.length === 0)
			modal = createNoQuotaDialog();

		modal.find('textarea').val('');
		modal.modal();
		modal.find('input').focus();
		$('.booking-form-modal').modal('hide');
	}

	function createNoQuotaDialog(){
		var form =$('<form method="post">').attr('action', urlNoQuota);

		group(L['orderform-noqouta-email'])
			.append('<input type="text" name="email" class="form-control">')
			.appendTo(form)

		group(L['orderform-noqouta-msg'])
			.append('<textarea name="text" class="form-control"></textarea>')
			.appendTo(form);

		function group(name){
			return $('<div class="form-group">').append($('<label>').text(name))
		}

		var submit  = $('<button type="submit" class="btn btn-primary">')
			.text(L['orderform-noqouta-button'])
			.prop("disabled", true);
		$('<div class="text-right">').append(submit).appendTo(form);

		function isFull(){
			var data = form.serializeArray();

			for(var i = 0; i < data.length; i++)
				if(data[i].value.trim() === '')
					return false;

			return true;
		}

		form.on('change keypress input', function(e){
			submit.prop("disabled", !isFull())
		});

		form.submit(function(e){
			if(! isFull())
				e.preventDefault();
		});

		var modal = $('<div class="modal modal-noquota" tabindex="-1" role="dialog">');
		var dialog = $('<div class="modal-dialog" role="document">').appendTo(modal);
		var content = $('<div class="modal-content">').appendTo(dialog);
		var header = $('<div class="modal-header">').appendTo(content);
		var body = $('<div class="modal-body">').appendTo(content);

		var close = $('<button type="button" class="close" data-dismiss="modal">')
			.append('<span aria-hidden="true">×</span>')
			.appendTo(header);
		$('<h4 class="modal-title">').text(L['orderform-noqouta-header']).appendTo(header);
		body.append(L['orderform-noqouta-text'], $('<div>').append(form));

		return modal;
	}

	function Dropdown(opt, type){
		var vals = opt.vals;
		var texts = vals;
		var isDate = type === 'date';
		var isHotel = type === 'hotel';

		if(opt.format){
			texts = [];

			for(var i = 0; i < vals.length; i++)
				texts[i] = opt.format(vals[i])
		}
		var index = 0;
		var btext = texts[index];

		if(opt.empty){
			index = -1;
			btext = opt.empty
		}

		var linkClass = !isHotel ? 'select-date-link' : 'select-hotel-link open';
		var dataToggle = isHotel ? 'no' :  '';
		var elem = isDate ? $('<div class="dropdown noselect" data-toggle="dropdown">') : $('<div class="dropdown noselect">');

		if(!isHotel)
			var btn = $('<span>').text(btext).appendTo(elem);

		var appendToLink = isDate ? $('<span>')
			: $('<span data-toggle="dropdown' + dataToggle + '" aria-expanded = "' + !isHotel + '">');
		var link = $('<div class="' + linkClass + '" data-ym-target="'+(isHotel ? 'select-hotel' : 'select-date')+'">')
			.append(appendToLink
				.text(isDate ? L['orderform-otherdates'] : isHotel ? '' : L['orderform-othertime']))
			.appendTo(elem);
		var menu = $('<ul class="dropdown-menu">').appendTo(link);
		var icon = isDate ? "/img/i/date2.svg" : '';
		var linkText = L['orderform-select'];

		for (var i = 0; i < vals.length; i++) {
			if(isHotel) {
				icon = i === index ? "/img/i/checkmark.svg" : "/img/i/hotel.svg";
				linkText = i === index ? L['orderform-cancel'] : L['orderform-select'];
			}

			if(isHotel || isDate)
			{
				var name = texts[i];

				if(isHotel)
					name = texts[i] + ' ' + vals[i].starName;

				var item = $('<li>')
					.appendTo(menu)
					.append($('<div>')
						.append($('<div class="select-icon"><i><img alt="select icon" src="' + icon + '"></i></div>'))
						.append($('<span>').text(name))
						.append($('<div>')
							.append($('<span class="select-link">').text(linkText))));

				if(isHotel) {
					item.append($('<div class="hotel-meal">').append(vals[i].foodName));
						// .append($('<div class="hotel-photo">'));
				}

				item.toggleClass('active', i === index);
			}
			else
				$('<li>')
					.appendTo(menu)
					.append($('<div>')
						.append($('<span>').text(texts[i]))
						.append($('<div>')
							.append($('<span class="select-link">').text(linkText))))
					.toggleClass('active', i === index);
		}

		elem.on('click', '.dropdown-menu>li:not(.active)>div', function () {
			setSelectedIndex($(this).parent().index());
			fireChanged();
		});

		// public methods
		this.get = function(){
			return index < 0 ? null : vals[index]
		};

		this.set = function(value){
			if(value != this.get())
				setSelectedIndex(vals.indexOf(value));

			fireChanged();
		};

		this.render = function(){
			return elem;
		};

		this.change = function(handler){
			elem.change(handler)
		};

		// private methods
		function setSelectedIndex(i){
			if(i < 0 || vals.length <= i)
				return;

			if(index == i)
				return;

			setActive(index, false);
			index = i;
			setActive(index, true);

			if(!isHotel)
				btn.text(texts[index]);
		}

		function fireChanged(){
			elem.trigger('change', [vals[index]])
		}

		function setActive(i, active){
			if(isHotel)
			{
				$(menu.children()[i]).toggleClass('active', active);
				$(menu.children()[i]).find('img').attr('src', active ? "/img/i/checkmark.svg" : "/img/i/hotel.svg");
				$(menu.children()[i]).find('.select-link').text(active ? L['orderform-cancel'] : L['orderform-select']);
			}
			else
				$(menu.children()[i]).toggleClass('active', active);
		}
	}

	// получает параметры поиска из хеша
	this.getSearchParams = function(){
		var hash = document.location.hash;

		if(hash.length < 2)
			return {};

		var res = {};

		hash = hash.substring(1).split('&');
		for(var i = 0; i < hash.length; i++){
			var h = hash[i].split('=');

			if(h.length < 2)
				continue;

			if(h[0] === 'datemin' && h[1].match(/^\d{4}-\d{2}-\d{2}$/)){
				res['date'] = h[1]
			}

			if(h[0] === 'minprice')
				res['minprice'] = h[1];
		}

		return res
	};

	this.talk = function(num, w1w2w5){
		num = num * 1;

		if(num == 0)
			return '';

		return '<b>' + num+'</b> ' + this.unit(num, w1w2w5)
	};

	this.unit = function (num, w1w2w5){
		var w = w1w2w5.split('/');

		if(w.length == 1)
			w = [w1w2w5, w1w2w5, w1w2w5];

		var w1 = w[0], w2 = w[1], w5 = w[2];
		num = num * 1;

		if(num == 0)
			return w5;

		switch(num % 10){
			case 1:
				return ((num % 100) == 11 ? w5 : w1);
			case 2:
			case 3:
			case 4:
				var d = (num  % 100);

				return (d > 10 && d < 20 ? w5 : w2);
			default:
				return  w5;
		}
	}
}

// polyfills

if (!Array.prototype.forEach) {
	Array.prototype.forEach = function (callback, thisArg) {
		var T, k;

		if (this == null)
			throw new TypeError(' this is null or not defined');

		var O = Object(this);
		var len = O.length >>> 0;

		if (typeof callback !== 'function')
				throw new TypeError(callback + ' is not a function');

		if (arguments.length > 1)
			T = thisArg;

		k = 0;

		while (k < len) {
			var kValue;

			if (k in O) {
				kValue = O[k];
				callback.call(T, kValue, k, O);
			}

			k++;
		}
	};
}

if (!Array.prototype.filter) {
	Array.prototype.filter = function(fun/*, thisArg*/) {
		if (this === void 0 || this === null)
			throw new TypeError();

		var t = Object(this);
		var len = t.length >>> 0;

		if (typeof fun !== 'function')
			throw new TypeError();

		var res = [];
		var thisArg = arguments.length >= 2 ? arguments[1] : void 0;

		for (var i = 0; i < len; i++) {
			if (i in t) {
				var val = t[i];

				if (fun.call(thisArg, val, i, t))
					res.push(val);
			}
		}

		return res;
	};
}

if (!Array.prototype.map) {
	Array.prototype.map = function(callback, thisArg) {
		var T, A, k;

		if (this == null)
			throw new TypeError(' this is null or not defined');

		var O = Object(this);
		var len = O.length >>> 0;

		if (typeof callback !== 'function')
			throw new TypeError(callback + ' is not a function');

		if (arguments.length > 1)
			T = thisArg;

		A = new Array(len);
		k = 0;

		while (k < len) {
			var kValue, mappedValue;

			if (k in O) {
				kValue = O[k];
				mappedValue = callback.call(T, kValue, k, O);
				A[k] = mappedValue;
			}

			k++;
		}

		return A;
	};
}
