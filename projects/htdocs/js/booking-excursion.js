$(function(){

	/* Форма бронирования экскурсий  */

	$('[data-booking]').each(function(){
			var elem = $(this);
			var form = new BookingExcursionForm(elem.data('booking'));
			form.render(elem);
		}
	);

	function Model(data){
		// готовим данные:
		var offer = data.offer;
		var timetable = data.timetable;
		var index = {};

		offer.dates.forEach(function(d){
			index[d.date] = d
		});

		var dates = getSortedKeys(index);

		// public methods

		this.getOffer = function(){
			return offer
		};

		// доступное время экскурсии
		this.getTime = function(){
			return timetable
		};

		// список всех дат
		this.getDates = function(){
			return dates;
		};

		// макс возможное кол-во человек
		this.getMaxCount = function(){
			for(var i = 1; i <= 6; i++)
				if(! offer.prices[i])
					return i;

			// неограничено
			return null;
		};

		// цена до 3 лет
		this.getPrice3 = function(){
			return offer.prices[7]
		};

		// цена до 14 лет
		this.getPrice14 = function(){
			return offer.prices[8]
		};

		// цена для взрослого зависит от общео кол-ва человек
		this.getPrice = function(count){
			var prices = offer.prices;

			if(count <= 6 && prices[count-1])
				return  prices[count-1];
			else
				return prices[6];
		};

		// Получить вариантр заказа по умолчанию
		this.getDefaultState = function(opt){
			// используем только валидные фильтры поиска
			var fdate = null;

			if(opt){
				if(opt.date && opt.date <= dates[dates.length - 1])
					fdate = opt.date;
			}

			// поиск, если не найдено - ослабляем условия
			var res = search(fdate);

			if(res == null && fdate)
				res = search(null);

			res.time = this.getTime() ? this.getTime()[0] : "12:00";
			// по умолчанию один взрослый
			res.countAdult = 1;
			res.count3 = 0;
			res.count14 = 0;

			return res;
		};

		// собственно поиск
		function search(fdate){
			for(var i = 0; i < dates.length; i++){
				var date = dates[i];

				if(fdate && date < fdate)
					continue;

				return {date:date}
			}

			return null;
		}

		// создать заказ
		this.createOrder = function (data){
			var date = data.date,
				time = data.time,
				adults = data.countAdult,
				count3 = data.count3,
				count14 = data.count14,
				count = adults + count3 + count14;
			// кол-во взрослых не может быть нулевым
			// var adults  = count - count3 - count14;

			if(adults <= 0)
				throw 'no adults';

			// стоимость
			var cost = adults * this.getPrice(adults);

			if(count3)
				cost += count3 * this.getPrice3();

			if(count14)
				cost += count14 * this.getPrice14();

			// проверка квоты
			var stock = index[date];
			var isOnStock = (count <= stock.stock);
			var costPerPerson = cost / count;

			if(costPerPerson.toString().indexOf('.') >= 0
				|| costPerPerson.toString().indexOf(',') >= 0)
				costPerPerson = costPerPerson.toFixed((2));

			return {
				time:time,
				free: ! this.getTime(),
				cost: cost,
				costPerPerson: costPerPerson,
				man: count,
				child3: count3,
				child14: count14,
				isOnStock: isOnStock
			}
		};

		function getSortedKeys(idx){
			var list = [];

			for(d in idx)
				list.push(d);

			return list.sort();
		}
	}

	function BookingExcursionForm(data){
		BookingForm.apply(this);
		var self = this;
		var cont = this.cont;
		var model = new Model(data);
		var state = model.getDefaultState(this.getSearchParams());
		var $headerPrice = $('.tour-cover-price')
		updateOrder();
		if (state.order && state.order.cost && $headerPrice.text() === '') {
			$headerPrice.text(L['orderform-from'] + ' ' + state.order.cost + ' ₽ ');
		}
		// создаем заказ, обновляем стоимость
		function updateOrder(){
			var order = model.createOrder(state);
			state.order = order;
			self.setBookingReady({
				date: state.date,
				offer: model.getOffer().id,
				order: order,
				cost: order.cost,
				isOnStock: order.isOnStock
			});
		}

		// поле выбора даты
		var idate = this.dropdownDate({vals: model.getDates()});
		idate.set(state.date);

		idate.change(function(e, date){
			state.date = date;
			updateOrder();
		});

		this.line(idate.render(), "/img/i/date.svg", "date").appendTo(cont);

		// выбор времени экскурсии
		var times = model.getTime();

		if(times){
			var itime = this.dropdown({vals: times});
			itime.set(state.time);

			itime.change(function(e, time){
				state.time = time;
				updateOrder();
			});

			this.line(itime.render(), "/img/i/time.svg", "time").appendTo(cont)
		}else{
			var input = $('<input type="button">').val(state.time);
			input.datetimepicker({
				locale: 'ru',
				format: 'LT',
				stepping: 10,
				useCurrent:false
			});

			input.on("dp.show", function(e){
				e.width = 1000;
			});

			input.on("dp.change", function(e){
				state.time = input.val();
				updateOrder();
			});

			this.line(input, "/img/i/time.svg", "time").appendTo(cont)
		}

		// поля выбора количества человек - спиннеры
		var spinners = [];
		var max = model.getMaxCount();
		addSpinner('countAdult', state.countAdult, 1, max, L['number-adult']);

		if(model.getPrice3())
			addSpinner('count3', state.count3, 0, max, L['number-child'], L['orderform-child3']);

		if(model.getPrice14())
			addSpinner('count14', state.count14, 0, max, L['number-child'], L['orderform-child14']);

		function addSpinner(name, val, min, max, unit, extra){
			var sp = new Spinner({
				val: val,
				min: min,
				max: max,
				format: function(n){
					var str = n + ' '+self.unit(n, unit);
					if(extra) str +=' '+extra;

					return str
				},
				validate: function(n){
					return checkCount(name, n)
				},
				change: function(n){
					setCount(name, n)
				}
			});
			self.line(sp.render(), "/img/form-user.svg", "count").appendTo(cont)
			spinners[name] = sp
		}

		// проверка, возможно ли установить такое количество
		// детей должно быть меньше общего количества
		function checkCount(name, value){
			return true;
		}

		// установить количество
		function setCount(name, value){
			// устанавливаем овое знчнение
			state[name] = value;

			// обновляем кнопки остальных спиннеров
			for(var n in spinners)
				if(n !== name)
					spinners[n].revalidate();

			updateOrder()
		}
	}

	// спиннер для ввода чисел
	function Spinner(opt){
		var val = opt.val, min = opt.min, max = opt.max,
			format = opt.format || function(n){return n},
			validate = opt.validate || function(n){return true},
			change = opt.change || function(n){},
			div = $('<div class="spinner">'),
			view = $('<div></div>').appendTo(div),
			bdec = $('<button class="dec"> - </button>').appendTo(div),
			binc = $('<button class="inc"> + </button>').appendTo(div);

		binc.click(function(e){
			tryUpdate(val + 1)
		});

		bdec.click(function(e){
			tryUpdate(val - 1)
		});

		updateState();

		function tryUpdate(v){
			if(isValid(v)){
				val = v;
				updateState();
				change(val)
			}
		}

		function isValid(v){
			if(min != null && v < min) return false;
			if(max != null && v > max) return false;
			return validate(v);
		}

		function updateState(){
			view.text(format(val));
			binc.prop("disabled", ! isValid(val + 1));
			bdec.prop("disabled", ! isValid(val - 1));
		}

		// public methods
		this.revalidate  = function(){
			updateState()
		};

		this.render = function(){
			return div;
		}
	}
});
