$(function(){
	/** Форма бронирования тура	*/
	$('[data-booking]').each(function(){
			var elem = $(this);
			var form = new BookingTourForm(elem.data('booking'));
			form.render(elem);
		}
	);

	// Офферы тура
	function Model(data){
		console.log("Model", data);
		// готовим данные:
		data.places.forEach(function(p, i){
			p.id = i;
		});

		// private data
		var star = data.star;
		var food = data.food;
		var hotels = data.hotels;
		var index = {};
		var minPrice = null;

		hotels.forEach(function(h, i){
			h.starName = star[h.star];
			h.foodName = food[h.food];
			hdates = {};

			h.offers.forEach(function(o){
				var nonNullPrices = o.prices.filter(function(item){
					return item !== null;
				});
				if(!minPrice || Math.min.apply(Math, nonNullPrices) < minPrice)
					minPrice = Math.min.apply(Math, nonNullPrices);

				o.hotel = h;
				o.rooms = getAviableRooms(data.places, o.prices);

				o.dates.forEach(function(d){
					var key = d.date;

					if(key in index)
						index[key].offers.push(o);
					else
						index[key] = {date: key, offers:[o]};

					hdates[key] = d;
				})
			});

			h.dates = getSortedKeys(hdates);
		});

		var $headerPrice = $('.tour-cover-price')
		if($headerPrice.text() === '') {
			if (minPrice) {
				$headerPrice.text(L['orderform-from'] + ' ' + minPrice + ' ₽ ' + L['orderform-perperson']);
			} else {
				$headerPrice.text(L['orderform-outofstock'])
			}
		}

		var dates = getSortedKeys(index);

		// public methods

		// список всех дат
		this.getDates = function(){
			return dates;
		};

		// список всех отелей
		this.getHotels = function(){
			return hotels;
		};

		// получить офер для указанной даты и отеля
		this.getOffer = function(date, hotel){
			var offers = index[date].offers;
			for(var i = 0; i < offers.length; i++){
				var offer =  offers[i];
				if(offer.hotel == hotel)
					return offer
			}
			return null;
		};

		// Получить вариант даты, отеля и размещения по умолчанию
		this.getDefaultState = function(opt){
			// используем только валидные фильтры поиска
			var fdate = null, fstar = null, ffood = null, fprice = null;

			if(opt){
				if(opt.date && opt.date <= dates[dates.length - 1])
					fdate = opt.date;

				if(opt.star && opt.star in star)
					hstar = opt.star;

				if(opt.food && opt.food in food)
					hfood = opt.food;

				if(opt.minprice)
					fprice = opt.minprice;
			}
			// поиск, если не найдено - ослабляем условия
			var res = search(fdate, fstar, ffood, fprice);

			if(res == null && fprice)
				res = search(fdate, fstar, ffood, null);

			if(res == null && ffood)
				res = search(fdate, fstar, ffood, null);

			if(res == null && ffood)
				res = search(fdate, fstar, null, null);

			if(res == null && fstar)
				res = search(null, null, null);

			if(res == null && fdate)
				res = search(null, null, null, null);

			// размещение по умочланию - один 2-местный номер
			// res.rooms = {0:1};

			return res;
		};

		// собственно поиск
		function search(fdate, fstar, ffood, fprice){
			for(var i = 0; i < dates.length; i++){
				var date = dates[i];

				if(fdate && date < fdate)
					continue;

				var offers = index[date].offers;

				for(var j = 0; j < offers.length; j++){
					var hotel = offers[j].hotel;

					if(fstar && hotel.star != fstar)
						continue;

					if(ffood && hotel.food != ffood)
						continue;

					var inPrices = false;
					// размещение по умочланию - один 2-местный номер
					var rooms = {0:1};

					if(fprice) {
						var hotelOffers = hotel.offers;

						for (var off = 0; off < hotelOffers.length; off++) {
							if (fprice && $.inArray(fprice, hotelOffers[off].prices) !== -1) {
								rooms = {};
								rooms[off] = 1;
								inPrices = true;
								break;
							}
						}
					}

					if(fprice && !inPrices)
						continue;

					return {date:date, hotel: hotel, rooms: rooms}
				}
			}

			return null;
		}

		// создать заказ для указанной даты, отеля и выбранных номеров
		this.createOrder = function(date, offer, rooms){
			var order = {
				rooms:[], cost: 0, ccost: 0, costPerPerson: 0, amountOfPeople: 0,
				room: 0, room1: 0, room2: 0,
				man: 0, adult: 0, child: 0,
			};

			offer.rooms.forEach(function(place){
				var i = place.id;

				var count = rooms[i];
				if(! count)
					return;

				order.rooms.push([i, count]);
				order.room += count;

				if(place.room === 2)
					order.room2 += count;
				else
					order.room1 += count;

				order.adult += place.adult * count;
				order.child += place.child * count;
				var qty = (place.adult + place.child) * count;
				order.man += qty;
				// var cost = 0;

				if (i === 2) {
					order.amountOfPeople += (place.adult - 1) * count + count;
				} else {
					order.amountOfPeople += place.adult * count + place.child * count;
				}

				order.cost += calcCost(offer, place, count, i, true);
				order.ccost += calcCost(offer, place, count, i, false);
				order.costPerPerson = order.cost / order.amountOfPeople;

				if(order.costPerPerson.toString().indexOf('.') >= 0
					||  order.costPerPerson.toString().indexOf(',') >= 0)
					order.costPerPerson = order.costPerPerson.toFixed((2));
			});

			order.stock1 = order.room1;
			order.stock2 = order.man - order.room1;
			var stock = getStock(offer, date);
			order.isOnStock = (
				order.stock1 <= stock.stock1 &&
				order.stock2 <= stock.stock2
			);

			return order.room  ? order : null;
		};

		function calcCost(offer, place, count, i, isBookingPrice) {
			var prices;
			if (isBookingPrice) {
				// Цена для букинга, кастомеру показываем как есть, партнеру уменьшаем на комиссию партнера.
				prices = offer.prices;
			} else if (offer.cprices !== undefined) {
				// Цена для кастомера плюс комиссия партнера, если смотрит партнер, потому что цену для
				// букинга показываем без комиссии партнера.
				prices = offer.cprices;
			} else {
				// Цену кастомера с комиссией не показываем, если смотрит сам кастомер.
				return 0;
			}
			var priceAdult = i === 1 ? prices[1] : prices[0];
			var priceExtra = prices[i];
			if (i === 2) {
				return (place.adult - 1) * count * priceAdult + count * priceExtra;
			} else {
				return place.adult * count * priceAdult + place.child * count * priceExtra;
			}
		}

		// оставляет количества только для доступных номеров
		// если пусто, добавляет 1 первый из доступного номера
		this.getAviableQty = function(offer, qty){
			var res = {}, empty = true;

			offer.rooms.forEach(function(r){
				var id = r.id;

				if(qty[id]){
					res[id] = qty[id];
					empty = false;
				}else{
					res[id] = 0
				}
			});

			if(empty)
				res[offer.rooms[0].id] = 1;

			return res;
		};

		// private methods

		// получить список вариантов размещения
		function getAviableRooms(rooms, prices){
			var res = [];

			prices.forEach(function(p, i){
				if(p) res.push(rooms[i]);
			});

			return res;
		}

		// получить наличие мест офера на указанную дату
		function getStock(offer, date){
			if(offer)
				for(var i = 0; i < offer.dates.length; i++){
					var d = offer.dates[i];

					if(d.date == date)
						return d;
				}

			return null;
		}

		function getSortedKeys(idx){
			var list = [];

			for(d in idx)
				list.push(d);

			return list.sort();
		}
	}

	function BookingTourForm(data){
		BookingForm.apply(this);
		var self = this;
		var cont = this.cont;
		var model = new Model(data);
		var state = model.getDefaultState(this.getSearchParams());

		// поле выбора даты
		var idate = this.dropdownDate({vals: model.getDates()});
		idate.set(state.date);
		this.line(idate.render(), "/img/i/date.svg", "date", L['orderform-closesttourdate']).appendTo(cont);

		// поле выбора отеля
		var ihotel = this.dropdown({
			vals: model.getHotels(),
			format: function(h){
				return h.name
			},
		}, 'hotel');

		ihotel.set(state.hotel);
		console.log(L['orderform-room1adult2']);
		ihotel.render();
		this.line(ihotel.render(), "/img/i/checkmark.svg", "hotel", L['orderform-accommodation']).appendTo(cont);

		// метка с краткой информацией о выбранном размещении
		// показывается только в колоночносм режиме
		// var placeLink = $('<a>').text(L['orderform-room1adult2']).click(expandForm)
		// var placeLine = this.line(placeLink, "/img/form-user.svg", "placement-link").appendTo(cont)

		// контейнер формы выбора размещения
		var mainForm = $('<div class="place-form" data-ym-target="place-form">').appendTo(cont);

		// обработка переключения даты
		idate.change(function(e, date){
			self.expandForm();
			state.date = date;
			updateMainForm();
		});

		// обработка переключения отеля
		ihotel.change(function(e, hotel){
			self.expandForm();
			state.hotel = hotel;
			updateMainForm();
		});

		// выбрана дата или отель
		function updateMainForm(){
			mainForm.empty();
			// информация об отеле
			var hotel = state.hotel;
			appendHotelInfo(hotel, mainForm);
			// офер отеля на эту дату
			var offer = model.getOffer(state.date, state.hotel);

			if(offer){
				// отель доступен
				state.offer = offer;
				state.rooms = model.getAviableQty(offer, state.rooms);
				showRoomsForm();
			}else{
				// отель недоступен - предлагаем другие даты
				showNoDateForm();
			}
		}

		// рендерениг описания отеля
		function appendHotelInfo(hotel, target){
			var info = $('<list class="list-inline hotelinfo">');

			if(hotel.starName)
				$('<li>').text(hotel.starName).appendTo(info);

			if(hotel.foodName)
				$('<li>').text(hotel.foodName).appendTo(info);

			if(hotel.info){
				var link = $('<a href="#">')
					.text('Подробнее об отеле')
					.click(function(e){
						e.preventDefault();
						lib.showModal({
							header: hotel.name,
							body: $('<div style=" white-space: pre-line">').text(hotel.info),
						})

					});
				$('<li>').append(link).appendTo(info);
			}

			if(info.children().length)
				target.append(info)
		}

		// форма выбора номеров
		function showRoomsForm(){
			// заголовок
			self.line(L['orderform-placement'], "/img/form-user.svg", "placement")
				.appendTo(mainForm);
			// форма
			var form = renderRoomsForm(state.offer.rooms, state.rooms);
			// строка "итого"
			var total = $('<div class="total">');
			mainForm.append(form, total);

			form.change(function(e, val){
				state.rooms = val;
				updateTotal(total)
			});

			updateTotal(total)
		}

		// обработка выбранных номеров
		function updateTotal(total){
			// пытаемся создать заказ
			var order = model.createOrder(state.date, state.offer, state.rooms);
			state.order = order;
			// форма не заполнена
			var message;

			if(order){
				message  = 	L['orderform-total']+
					': ' + self.talk(order.man, L['number-man']) +
					', ' + self.talk(order.room, L['number-room']);
				self.setBookingReady({
					date: state.date,
					offer: state.offer.id,
					order: state.order,
					cost: state.order.cost,
					costPerPerson: state.order.costPerPerson,
					isOnStock: state.order.isOnStock
				});
			}else{
				message = L['orderform-error-empty'];
				self.setBookingReady(null)
			}

			total.empty().append(message)
		}

		// на эту дату нет броинрования
		function showNoDateForm(){
			var hdate = self.dropdownDate({
				vals: state.hotel.dates,
				empty:L['orderform-nodate-select']
			});

			hdate.change(function(e, date){
				idate.set(date)
			});

			var form = $('<div class="nodate">');
			$('<p>').append(L['orderform-nodate-msg']).appendTo(form);
			$('<p>').append(L['orderform-nodate-alt'], ' ', hdate.render()).appendTo(form);
			mainForm.append(form);
			self.setBookingReady(null)
		}

		updateMainForm();
	}

	// форма выбор номеров
	function renderRoomsForm(rooms, qty){
		var val = qty;
		console.log(qty);
		var elem = $('<div class="places">');
		rooms.forEach(function(r){
			var num = $('<div class="num noselect">');
			$('<span class="val"></span>')
				.data('room', r.id)
				.text(val[r.id] || '0')
				.appendTo(num);
			$('<a class="dec" data-ym-target="dec">–</a>').prependTo(num);
			$('<a class="inc" data-ym-target="inc">+</a>').appendTo(num);
			$('<div class="place">')
				.append($('<div class="input">').append(num))
				.append($('<div class="name">').append(r.name))
				.appendTo(elem)
		});

		elem.on('click', 'a', function(e){
			e.stopPropagation();
			var a = $(this),
				e = a.parent().find('.val'),
				r = e.data('room'),
				v = e.text() * 1;

			if(a.hasClass('inc'))
				v++;
			else if(v > 0)
				v--;

			e.text(v);
			val[r] = v;
			console.log(val);
			elem.trigger('change', [val] )
		});

		return elem;
	}
});
