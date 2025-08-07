/* Форма фильтров */
(function(){
	return;
	var labels = {
		filtersHide: 'Скрыть фильтры',
		filtersShow: 'Показать фильтры',
		filtersReset: 'Сбросить настройки',
		headerAcmd:'Размещение',
		headerTransfer: 'Проезд к месту начала тура',
		headerDuration:'По продолжительности',
		headerPrice: 'Бюджет',
		headerPrice2: 'Бюджет (на двоих)',
		headerCollection:'Коллекции',
		headerCategory:'Категории',
		headerTematics:'Тематика',
		headerTarget:'Направление',
		headerDifficulty:'Уровень сложности',
		headerDate:'Начало путешествия',
		headerQuarter:'Сезон',
		headerMonth:'Месяц',
		dateEmpty:'Выберите дату',
		listExpand:'Показать все',
		listCollapse:'Свернуть',
		textFrom: 'От',
		textTo:  'До',
		textRub:'₽',
		textDays: 'день/дня/дней',
		textMins: 'минута/минуты/минут',
		//textHours: 'час/часа/часов'
		notfound: 'Ничего не найдено. Попробуйте поискать другие варианты',

	};

	$('.btn-filter-collapse').click(function(e) {
		e.preventDefault();
		$('.filter').toggleClass('filter-expand');
	});

	window.Filters = Filters;

	var debug = function(){
		var args = [].slice.call(arguments);
		args.unshift('filter:');
		// console.log.apply(console, args)
	};

	function Filters(conf){
		var	enable = conf.enable, state = conf.state
		// require /cache/search.js !
		var cache = gir.search;
		var dict = cache.dicts;
		var visible = cache[conf.type];

		debug('new()');
		debug('dict', dict);
		debug('visible', visible);
		debug('enable', enable);
		debug('state', state);

		// обработка лимита и сортировки
		initPills('limit');
		initPills('sort');
		function initPills(key){
			var limit = $('.sortlimit .'+key);
			limit.find('[data-val="'+state[key]+'"]').addClass('active');
			limit.on('click', '[data-val]', function(evt){
				evt.preventDefault();
				var e = $(this);

				if(e.hasClass('active'))
					return;

				limit.find('[data-val]').removeClass('active');
				e.addClass('active');
				state[key] = e.data('val');
				state.offset = 0;
				debug('update', key, state[key] );
				loadData()
			})
		}

		// обработка кнопки Далее
		$(document).on('click', '.search-results a.btn-next', function(e){
			e.preventDefault();
			e.stopPropagation();
			e.stopImmediatePropagation();
			state.offset = state.limit * $('#current-page').val();
			loadData();
		});

		// обработка числововй пагинации
		$(document).on('click', '.search-results a.btn-num',  function(e){
			e.preventDefault();
			e.stopPropagation();
			e.stopImmediatePropagation();
			state.offset = state.limit * ($(this).find('span').text() - 1);
			var url = buildUrl();
			window.location.href = url;
		});

		function loadData(){
			debug("load", state);
			var url = buildUrl();
			debug("load", url);
			$('.search-results').addClass('loading');
			$.get(url).done(function(res){
				debug("load ok");
				res = $(res);
				var items = res.find('.service-list .service');
				var container = $('.service-list');
				if(state.offset == 0){
					container.empty().masonry('destroy');
					if(items.length){
						container.append(items).masonry({
							itemSelector: '.service',
							gutter: 30,
							resize: true
						});

						var data = res.data('filter');
						debug("update", data);
						if(data){
							setEnable(data.facet);
							showTotal(data.total)
						}
					}else{
						showTotal(0)
					}
				}else{
					var scrollTop = $(document).scrollTop();
					if(items.length)
						container.append(items).masonry('appended', items);
					$(document).scrollTop(scrollTop)
				}

				$('#current-page').replaceWith(res.find('#current-page'));
				$('#page-num').replaceWith(res.find('#page-num'));
				res.find('.list-navigation').each(function(index){
					$($('.list-navigation')[index]).replaceWith($(this));
				});

				if($('#page-num').val() == 1)
					$('.list-navigation').hide();

				$('.search-results').removeClass('loading');

				debug("render ok")
			 })
		}

		function buildUrl(){
			var vals = {};

			for(key in state){
				var val = state[key];

				if(val == null)
					continue;
				switch(key){
					case 'type':
					case 'sort':
					case 'limit':
					case 'offset':
						vals[key] = val
						break;
					case 'date':
					case 'price':
					case 'duration':
						if(val.min) vals[key + "min"] = val.min
						if(val.max) vals[key + "max"] = val.max
						break;
					default:
						if(val.length)
							vals[key] = val.join('-')
				}

			}
			var query = '', div = '?';
			for(key in vals){
				query += div + key + '=' + encodeURIComponent(vals[key])
				div = '&'
			}
			var url = location + "";
			return url.replace(/\?.*/, '') +  query;
		}

		// строим список фильтров
		var filters = [];
		var isTour = state.type === 'tour';

		if($('#page-num').val() <= 1)
			$('.list-navigation').hide();

		addFilterPrice();
		addFilterDate();
		addFilterMulty('quarter', labels.headerQuarter)
		addFilterMulty('month', labels.headerMonth)

		addFilterDuration()
		addFilterMulty('target', labels.headerTarget)

		if(isTour){
			addFilterMulty('acmd', labels.headerAcmd)
			addFilterMulty('transfer', labels.headerTransfer)
		}

		addFilterMulty('category', labels.headerCategory)

		if(isTour){
			addFilterMulty('tematics', labels.headerTematics)
			addFilterMulty('difficulty', labels.headerDifficulty)
			addFilterMulty('collection', labels.headerCollection)
		}
		setEnable(enable);

		function showTotal(total){
			debug("total", total)
			var found = total > 0
			$('.search-page').toggleClass("notfound", ! found)
			$('.search-found').text(total)
			if(lastElem){
				var text = found ? "Найдено " + total : "Не найдено";
				showTooltip(lastElem, text)
			}
		}

		function showTooltip(target, content) {
			removeTooltip();
			$('<div class="total" title="В начало списка">')
			.append($('<div>').append(content))
			.prependTo(target)
			.click(function(e) {
				e.stopPropagation();
				e.preventDefault();

				$('.filter').removeClass('filter-expand')

				$('.search-title')[0].scrollIntoView({behavior:'smooth', block:'start'});
			}).delay(2000).animate(
				{opacity: 0}, 1000, function(){
					$(this).remove();
				}
			)
		}

		function removeTooltip(){
			form.find('.total').remove();
		}

		// обработка изменений фильтров
		// загружает аяксом новаый список (с первой страницы)
		// с новыми данными enabled
		var resetMode = false;
		var lastElem = null;
		function filterChanged(key, value, elem){
			console.log('change', key, value)
			state[key] = value;
			if(resetMode) return;
			lastElem = elem;
			state.offset = 0;
			loadData();
		}

		// сброс фильтров  - в начальное состояние лили в пустое?
		function resetFilters(elem){
			debug("reset")
			try{
				resetMode = true;
				for(var i = 0; i < filters.length; i++)
					filters[i].reset();
				lastElem = elem;
				state.offset = 0;
				loadData();
			}finally{
				resetMode = false;
			}

		}

		function setEnable(enable){
			debug("enable",  enable)
			for(var i = 0; i < filters.length; i++){
				var f = filters[i]
				if(f.name === 'date')
					continue;
				if(enable[f.name])
					f.enable(enable[f.name])
			}
		}

		function addFilterPrice(){
			var l  = isTour ? labels.headerPrice2 : labels.headerPrice;
			addFilterRange('price', l, labels.textRub)
		}

		function addFilterDateRange(){
			var filter = new FilterDateRange({
				name: 'date',
				label: labels.headerDate,
				empty: labels.dateEmpty,
				range: visible['date'],
				state: state['date'],
				change: function(state, elem){
					filterChanged('date', state, elem)
				}
			});
			filters.push(filter)
		}

		function addFilterDate(){
			var filter = new FilterDate({
				name: 'date',
				label: labels.headerDate,
				empty: labels.dateEmpty,
				value: state['date'].min,
				change: function(date, elem){
					filterChanged('date', {min:date}, elem)
				}
			});
			filters.push(filter)
		}

		function addFilterDuration(){
			switch(state.type){
			 	case 'tour':
					addFilterRange('duration', labels.headerDuration, labels.textDays);
					return;
				case 'excursion':
					addFilterRange('duration', labels.headerDuration, labels.textMins)
			}
		}

		function addFilterRange(key, label, unit){
			// филтр недоступен
			if(! visible[key])
				return;

			var range = visible[key];
			// нечего выбирать

			if(range.min === range.max)
				return;

			var filter = new FilterRange({
					name: key,
					label: label,
					textUnit: unit,
					absrange: range,
					state: state[key],
					change: function(range, elem){
						filterChanged(key, range, elem)
					}
				});
			filters.push(filter)
		}

		function addFilterMulty(key, label){
			var items = filterItems(dict[key], visible[key])
			// филтр недоступен или  нечего выбирать
			if(items.length < 1) return;
			var maxlen = 5;

			var opt = {
				name: key,
				label: label,
				items: items,
				state: state[key],
				change: function(ids, elem){
					filterChanged(key, ids, elem)
				}
			}
			if(items.length > maxlen + 2){
				opt.maxlen = maxlen
				filters.push(new FilterMulty2(opt))
			}else{
				filters.push(new FilterMulty(opt))
			}
		}

		function filterItems(items, visibe){
			var list = []
			if (items && visibe)
				for(var i = 0; i < items.length; i++)
					if(items[i].id in visibe)
						list.push(items[i])
			return list
		}

		function getItemsIds(items){
			var list = []
			for(var i = 0; i < items.length; i++)
				list.push(items[i].id)
			return list
		}

		var form = $('<div class="form noselect">');
		//var header = $('<div class="header">').appendTo(form);
		var body = $('<div class="body">').appendTo(form);
		var footer = $('<div class="footer">').appendTo(form);
		/*
		$('<a class="bclose">').appendTo(header)
			.text(labels.filtersHide)
			.click(function(e){
				e.preventDefault()
				var a = $(this)
				body.toggle('fast', function(){
					var visible = body.is(":visible")
					var text = visible ? labels.filtersHide : labels.filtersShow
					console.log(visible, text)
					a.text(text);
				})
			})
		*/
		$('<a class="reset">').appendTo(footer)
			.text(labels.filtersReset)
			.click(function(e){
				e.preventDefault()
				resetFilters($(this));
			})

		// отрисовывавем всю форму
		for(var i = 0; i< filters.length; i++) {
			filters[i].render().appendTo(body);
		}

		this.render = function(target){
			target.append(form)
			//showTooltip(form.find('.item').first(),"Найдено: 10000")

		}

	}

	/**
	базовый класс фильтра
	render() возвращает элемент
	reset() сбрасывает фильтр
	*/
	function Filter(opt){
		this.name = opt.name
		this.label = opt.label
		this.renderGroup = function(field){
			return $('<div class="group">').addClass('filter-' + this.name)
			.append($('<div class="header">').append(this.label))
			.append($('<div class="field">').append(field))
		}
	}

	/**
	Фильтр даты
	Позволяем водить любые даты, не раньше чем сегодня
	достуный даиапазон никак не контролируем
	*/
	function FilterDate(opt){
		Filter.call(this, opt);
		var self = this
		var change = opt.change
		var ISO = "YYYY-MM-DD";
		var now =  moment();
		var today = now.format(ISO)
		// tomorrow = now.add(1,'days').format(ISO)
		var value = today;
		if(opt.value && moment(opt.value, ISO).isValid())
			value = opt.value;

		var input = $('<input type="button" class="date">')
		var icon = $('<img src="/img/i/date2.svg">')
		var elem = $('<div class="date">').append(input, icon)


		input.datetimepicker({
			locale: 'ru',
			format: 'L',
			useCurrent:false,
			defaultDate: value,
			minDate: today,
		});
		input.on("dp.change", function(e){
			var date = e.date.format(ISO)
			if(change) change(date, elem)
		});
		icon.click(function(){
			input.data("DateTimePicker").show();
		})
		this.render = function(){
			return this.renderGroup(elem)
		}
		this.reset = function(){
			input.data("DateTimePicker").date(moment(today));
		}
		this.enable = function(enabled){}
	}


	/**
	Фильтр  диапазона дат
	Позволяем водить любые даты, не раньше чем сегодня
	достуный даиапазон никак не контролируем
	*/
	function FilterDateRange(opt){
		Filter.call(this, opt);
		var self = this
		var change = opt.change
		var ISO = "YYYY-MM-DD";
		var now =  moment();
		var today = now.format(ISO)

		var state = opt.state || {}
		if(! isValid(state.min)) state.min = today;
		if(! isValid(state.max)) state.max = null;

		function isValid(value){
			return value && moment(value, ISO).isValid()
		}

		var imin = $('<input type="text" value=" " readonly>')
		var imax = $('<input type="text" value=" " readonly>')
		var elem = $('<div class="range">').append(imin, '<span>', imax);

		imin.datetimepicker({
			locale: 'ru',
			format: 'L',
			useCurrent:false,
			defaultDate: state.min,
			minDate: today,
			ignoreReadonly:true,
		});

		imax.datetimepicker({
			locale: 'ru',
			format: 'L',
			useCurrent:false,
			defaultDate: state.max,
			minDate: today,
			ignoreReadonly:true,
		});
		imin.on("dp.change", function(e){
			var date = e.date;
			var max = imax.data("DateTimePicker")
			max.minDate(date);
			if(max.date() && max.date().isBefore(date))
				max.date(date)
			else
				changed();
		});
		imax.on("dp.change", function(e){
			changed();
		});
		function changed(){
			if(!change)
				return;
			var min = imin.data("DateTimePicker").date()
			var max = imax.data("DateTimePicker").date()
			state = {}
			if(min) state.min = min.format(ISO)
			if(max) state.max = max.format(ISO)
			change(state, elem)
		}

		this.render = function(){
			return this.renderGroup(elem)
		}
		this.reset = function(){
			imin.data("DateTimePicker").date(moment(today));
			imax.data("DateTimePicker").date(null);
			imax.val(" ")
		}
		this.enable = function(enabled){}
	}


	/**
	Фильтр числового диапазона
	абс. границы показываем в placholders
	разрешаем вводить числа за передлами абс.границ
	введенные знчепния только очищаем до неотрицателных int
	при наличии изменений всегда обновляем фильтр
	даже если изменения произошли за абс.границами
	иначе непонятно, почему изменнили но не грузится
	*/
	function FilterRange(opt){
		Filter.call(this, opt);
		var self = this;
		var change = opt.change;
		var unit = new Unit(opt.textUnit);

		// доступный диапазон - в плэйсхолдер
		var edges = createRange(opt.absrange);
		// введеный диапазон - в полях
		var state = createRange(opt.state);
		// интерфейс
		var slider = $('<div class="range-slider">');
		var imin = $('<input type="text" class="placeholder-toggle">');
		var imax = $('<input type="text" class="placeholder-toggle">');
		var elem = $('<div class="range">').append(slider, imin, '<span>', imax);

		noUiSlider.create(slider[0], {
			start: [edges.min, edges.max],
			range: {
				'min': edges.min,
				'max': edges.max
			},
			step: 1,
			connect: true,
			format:  {
				from: function(value) {
					return parseInt(value);
				},
				to: function(value) {
					return parseInt(value);
				}
			}
		});

		slider[0].noUiSlider.on('update', function(values, handle){
			if(handle) {
				imax[0].value = values[handle];
			}
			else {
				imin[0].value = values[handle];
			}
		});

		slider[0].noUiSlider.on('end',function(){
			var rng = createRange({min:imin.val(), max:imax.val()});
			var equals = (state.min === rng.min && state.max === rng.max);
			state = rng;

			if(change && ! equals)
				change(state, elem)
		});

		// заполняем поля
		updateUI();

		function updateUI(){
			var min = state.min === undefined ? edges.min : state.min;
			var max = state.max === undefined ? edges.max : state.max;

			imin.val(unit.format(min))
				.attr('placeholder', unit.format(edges.min));

			imax.val(unit.format(max))
				.attr('placeholder', unit.format(edges.max));

			slider[0].noUiSlider.updateOptions({
				start: [min, max]
			});

			slider.parent().find('input').blur();
		}

		// обработка событий
		elem.on('focus', 'input', function(evt){
			var input = $(this);
			input.val(clearIntString(input.val()))
		});

		elem.on('blur', 'input', function(evt){
			var input = $(this);
			input.val(unit.format(clearIntString(input.val())))
		});

		elem.on('change', 'input', function(evt){
			evt.stopPropagation();
			var rng = createRange({min:imin.val(), max:imax.val()});
			var equals = (state.min === rng.min && state.max === rng.max);
			state = rng;
			updateUI();

			if(change && ! equals)
				change(state, elem)
		});

		// public
		this.render = function(){
			return this.renderGroup(elem)
		};

		this.reset = function(){
			state = {};
			updateUI()
		};

		this.enable = function(rng){
			edges = rng;
			updateUI()
		};

		// private
		function createRange(opt){
			var rng = {};

			if(! opt)
				return rng;

			var hasMin = setIntProp(rng, 'min', opt.min);
			var hasMax = setIntProp(rng, 'max', opt.max);

			if(hasMin && hasMax && rng.min > rng.max){
				var swap = rng.min;
				rng.min = rng.max;
				rng.max = swap;
			}

			return rng;
		}

		function setIntProp(r, edge, val){
			switch(typeof val){
				case "string":
					val = clearIntString(val);

					if(val === '')
						return false;
					// fall throw
				case "number":
					val = parseInt(val);

					if(isNaN(val))
						return false;

					r[edge] = val;

					return true;
				default:
					return false;
			}
		}

		function clearIntString(val){
			return val
				.replace(/[^0-9]/g, '')
				.replace(/^0+([0-9])/, '$1');
		}
	}

	function Unit(w1w2w5){
		var w = w1w2w5.split('/');

		if(w.length === 1)
			w = [w1w2w5, w1w2w5, w1w2w5];

		var w1 = w[0], w2 = w[1], w5 = w[2];

		this.format  = function(num){
			return 	num ? num + ' ' + unit(num) : '';
		};

		function unit(num){
			num = num * 1;

			if(num === 0)
				return w5;

			switch(num % 10){
				case 1:
					return ((num % 100) === 11 ? w5 : w1);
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

	function createIndex(list){
		if(!list)
			return {};

		var idx = {};

		for(var i = 0; i < list.length; i++)
			idx[list[i]] = true;

		return idx;
	}

	/**
	Фильтр с набором чекбоксов
	Содержит чекбоксы, доступные для услуги данного типа
	Чекбоксы, недоступные при текущих доп. условиях поиска, задизейблены
	Элементы сортируются по id или названию
	*/
	function FilterMulty(opt){
		Filter.call(this, opt);
		var self = this
		var items = opt.items
		var change = opt.change
		var checked = {}
		if(opt.state){
			var state = opt.state
			for(var i = 0; i < state.length; i++)
				checked[state[i]] = true
		}



		var elem = $('<div class="multy">');
		for(var i = 0; i < items.length; i++){
			var item = items[i]
			var d = $('<div class="item">')
				.attr('data-id', item.id)
				.attr('data-order', i)
				.text(item.name)
				.toggleClass('checked', item.id in checked)
				.appendTo(elem)
		}


		elem.on('click', '.item', function(evt){
			evt.preventDefault();
			evt.stopPropagation();
			var e = $(this);
			if(e.hasClass('disabled'))
				return
			e.toggleClass('checked')

			if(! change) return;
			var ids = []
			elem.find('.item.checked').each(function(i){
				ids.push($(this).data('id'));
			})
			// если ничего не выбрарно, сбрасываем фильтр
			if(ids.length == 0)  ids = null;
			change(ids, e)
		})
		// protected
		this.elem = elem

		// public
		this.render = function(){
			return this.renderGroup(elem)
		}
		this.reset = function(){
			elem.find('.item.checked').removeClass('checked')
			if(change)
				change(null, elem)
		}
		this.enable = function(enabled){
			//if(this.name == 'category'){
			//}
			elem.find('.item').each(function(){
				var l = $(this), id = l.data('id')
				l.toggleClass('disabled', !(id in enabled))
			})
		}
	}

	/*
	Длинный список чекбоксов, два состояния.
	По умолчнминю список свернут до N элементов
	Можно развернуть ил свернуть обратно.
	При свертывании выбранные элементы  вытаскиваются вверх, в т.ч. задизаэйбленные

	Реализация:
	Делаем два синхронизированных списка.
	Полный список  - на беза простого списка
	Краткий список - выборка из полного списка
	*/

	function FilterMulty2(opt){
		Filter.call(this, opt);
		var change = opt.change
		var maxlen = opt.maxlen
		var items = opt.items;
		var blist = new FilterMulty(opt);
		var slist = new FilterMulty(opt);

		var tExpand = labels.listExpand + ' ' + opt.items.length
		var tCollapse = labels.listCollapse


		var sdiv = $('<div class="list-small">').append(slist.elem);
		var bdiv = $('<div class="list-big">').append(blist.elem);
		$('<a>').text(tExpand).appendTo(sdiv).click(expand)
		$('<a>').text(tCollapse).appendTo(bdiv).click(collapse)
		var elem = $('<div class="multy2">').append(sdiv, bdiv);
		var group = this.renderGroup(elem);

		var all =  blist.elem.find('.item');
		var sortList = Array.prototype.sort.bind(all);


		collapse();

		function expand(e){
			if(e) e.preventDefault()
			// копируем в длинный писок состояние короткого
		 	slist.elem.find('.item').each(function(){
		 		var e = $(this),
		 			id = e.data('id'),
		 			on = e.hasClass('checked')

		 		blist.elem
		 			.find('.item[data-id="'+id+'"]')
		 			.toggleClass('checked', on)
		 	});
			sdiv.hide()
			bdiv.show()
		}
		function collapse(e){
			if(e) e.preventDefault()
			// переносим в короткий список топ длинного
			sortList(comparator);
			blist.elem.append(all)
			var size = all.filter('.checked').length
			if(size < maxlen) size = maxlen;
			slist.elem.empty().append(all.clone().slice(0, size));
			bdiv.hide()
			sdiv.show()
			group[0].scrollIntoView({behavior:'smooth', block:'start'});
		}

		function comparator(a, b) {
			var ac = a.classList.contains('checked');
			var bc = b.classList.contains('checked');
			if(ac && ! bc) return -1;
			if(! ac && bc) return +1;

			var at = parseInt(a.dataset.order);
			var bt = parseInt(b.dataset.order);
			if(at < bt) return -1;
			if(at > bt) return +1;
			return 0;
		}

		this.render = function(){
			return group
		};

		this.reset = function(){
			elem.find('.item.checked').removeClass('checked');
			if(change) change(null)
		};

		this.enable = function(enabled){
			blist.enable(enabled);
			slist.enable(enabled)
		}
	}
})();
