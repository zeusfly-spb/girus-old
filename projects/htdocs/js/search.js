var existedCollection = [];

$(document).ready(function (){
	var collections = gir.search.dicts.collection;
	var tourCollections = gir.search.tour.collection;
	var collectionsArray = $.map(tourCollections, function (value) {
		return [value];
	});
	existedCollection = collections.filter(function(item){
		return $.inArray(item.id, collectionsArray) > -1;
	});
});

$(function() {
	var component = $('.site-search');
	var data = component.data('search');
	var lang = data.lang;
	var state = data.state;

	// переключение табов
	component.addClass(state.type);
	$('.site-search .tab a').on('click', function(e){
		e.preventDefault();
		var t = $(this).parent().hasClass('excursion') ? 'excursion' : 'tour';

		if(t === 'tour')
			$('.search-button>a').text(L['search-form-bitton-tour']);
		else
			$('.search-button>a').text(L['search-form-bitton-excursion']);

		if(state.type !== t){
			state.type = t;
			component.removeClass('tour excursion').addClass(state.type);
			stateChanged()
		}
	});

	$('.site-search .extended-search.hidden-lg a').on('click', function(e) {
		e.preventDefault();
		var $filters = $('#filters-modal');
		if ($filters.length > 0) {
			$filters.modal("show");
		} else {
			document.location.href = this.href + '#filters';
		}
	});

	function stateChanged(){
		updateSearchUrl();
		// todo ajax query count()
	}

	initTargets();
	initCalendar();
	updateSearchUrl();

	function updateSearchUrl(){
		var lng = getCurrentLang();
		var url = '/' + lng + '/' + state.type + '/search';
		var div = '?';
		var validKeys = {target: true, datemin: true, datemax: true}
		for(let p in state) {
			if (validKeys[p]) {
				var v = state[p]
				url += div + p + (v instanceof Array ? '[]' : '') + '=' + v;
				div = '&';
			}
		}
		$('.site-search .search-button a, .site-search .extended-search a').attr('href', url)
	}

	function getCurrentLang(){
		var href = location.pathname.split('/');
		href.shift();
		return href.shift();
	}

	function initTargets(){
		// сисок направлений заполняем из кеша
		// require /cache/search.js
		var cache = gir.search
		var tdict = cache.dicts.target
		var tset = cache.tour.target
		var eset = cache.excursion.target

		var tmenu  = $('.site-search .search-target .dropdown-menu')
		// ничего не выбрано = любое направление
		var item = {id: '', name: lang.anytarget}
		var li = $('<li>').addClass('tour excursion').appendTo(tmenu)
		$('<a href="#">').data(item).text(item.name).appendTo(li)
		setTargetLabel(item.name)

		// список направлений
		for(var i = 0; i < tdict.length; i++){
			var item = tdict[i];
			var cls = []
			if(item.id in tset) cls.push('tour')
			if(item.id in eset) cls.push('excursion')
			if(cls.length){
				var li = $('<li>').addClass(cls.join(" ")).appendTo(tmenu)
				$('<a href="#">').data(item).text(item.name).appendTo(li)
				if(item.id == state.target)
					setTargetLabel(item.name)
			}
		}
		// изменено направление
		$('.site-search .search-target').on('click', '.dropdown-menu a', function(e){
			e.preventDefault();
			var item = $(this).data();

			if(state.target === item.id) {
				return;
			}
			if (item.id) {
				state.target = [item.id];
			} else {
				delete state.target;
			}

			setTargetLabel(item.name);
			stateChanged();
		});

		function setTargetLabel(text){
			var searchTargetValue = $('.site-search .search-target .value');
			searchTargetValue.text(text);

			if(text !== L['search-form-target-any'])
				searchTargetValue.addClass('dark-font');
			else
				searchTargetValue.removeClass('dark-font');
		}
	}

	// инициализация календаря
	function initCalendar(){
		var control = $('.site-search .search-date')
		var label = control.data('label')
		var menu = $('.site-search .search-date .dropdown-menu')
		var calendar = new Calendar(menu, lang);

		$('.site-search .search-date').on('show.bs.dropdown', function(){
			var val = state.datemax ? [state.datemin,  state.datemax] : null;
			calendar.show(val, function(min, max){
				if(min == null &&  max == null){
					delete state.datemin;
					delete state.datemax;
				}else{
					state.datemin = min;
					state.datemax = max;
				}
				updateText()
				stateChanged();
			})
		})

		updateText();

		function updateText() {
			var text = label;

			if(state.datemin  && state.datemax)
				text = (state.datemin +'_'+state.datemax).replace(
					/^\d+-(\d+)-(\d+)_\d+-(\d+)-(\d+)$/,
					'$2.$1-$4.$3'
				);

			var valueField = control.find('.value');
		 	valueField.text(text);

		 	if(text !== L['search-form-date-label'])
				valueField.addClass('dark-font');
		 	else
				valueField.removeClass('dark-font');
		}

	}

	function Calendar(target, data){
		this.MONTHS = data.months;
		this.WDAYS = data.wdays;
		this.calendar = $('<div class="calendar">').appendTo(target);
		this.calendarWrapper = $('<div class="calendar-wrapper"></div>').appendTo(this.calendar);
		this.btnPrevTop = $('<a class="nav prev" href="#"></a>').appendTo(this.calendarWrapper);
		this.viewport = $('<div class="list"></div>').appendTo(this.calendarWrapper);
		this.btnNextTop = $('<a class="nav next" href="#"></a>').appendTo(this.calendarWrapper);
		this.buttons = $('<div class="buttons-wrapper"></div>').appendTo(this.calendar);
		this.btnPrev = $('<a class="nav prev" href="#"></a>').appendTo(this.buttons);
		this.btnNext = $('<a class="nav next" href="#"></a>').appendTo(this.buttons);
		this.readyButton = $('<div class="search-button"><span>' + data.ready + '</span></div>')
			.appendTo(this.calendar);
		this.btnAll = $('<div class="all"><a>' + data.anydate + '</a></div>').appendTo(this.calendar);
		var self = this;

		this.btnNext.click(function(e){
			e.preventDefault();
			self.goNext();
		});

		this.btnPrev.click(function(e){
			e.preventDefault();
			self.goPrev();
		});

		this.btnNextTop.click(function(e){
			e.preventDefault();
			self.goNext();
		});

		this.btnPrevTop.click(function(e){
			e.preventDefault();
			self.goPrev();
		});

		this.btnAll.click(function(e){
			e.preventDefault();
			self.reset();
			self.calendar.closest('.dropdown.open').removeClass('open')
		});

		this.viewport.on('click', '[data-date].future', function(e){
			e.preventDefault();
			self.onDateClick($(this).data('date'))
		});

		this.readyButton.on('click', 'span', function(){
			self.calendar.closest('.dropdown.open').removeClass('open')
		});

		this.calendar.on('click', function(e){
			e.stopPropagation();
		});

		var onresize = function(media){
			self.onResize(media);
		};

		window.matchMedia('(min-width: 992px)').addListener(onresize);
		window.matchMedia('(min-width: 768px)').addListener(onresize)
	}

	Calendar.prototype.onResize = function(media){
		if(this.start)
			this.goDate(this.start);
	};

	Calendar.prototype.getRowCount = function(range, onchange){
		if(window.matchMedia('(min-width: 992px)').matches) return 3;
		if(window.matchMedia('(min-width: 768px)').matches) return 2;
		return 1;
	};

	Calendar.prototype.show = function(range, onchange){
		this.onchange = onchange;
		// сегодня, начало месяца
		this.today = this.getToday();
		this.month = this.getMonthStart(this.today);

		// текущий интервал и обработчик
		if(range){
			this.begin = this.fromISO(range[0]);
			this.end = this.fromISO(range[1]);
			this.goDate(this.getMonthStart(this.begin))
		}else
			this.goDate(this.month)
	};

	// скорллинг к указанному месяцу
	Calendar.prototype.goDate = function(date){
		var mcount = this.getRowCount();
		this.start = date;
		this.stop = this.addMonths(date, mcount - 1);
		this.viewport.empty().html(this.create(this.start, this.stop, mcount));
		this.btnPrevTop.toggleClass('disable', !(this.start > this.month));
		this.btnPrev.toggleClass('disable', !(this.start > this.month));
		this.showInterval(false);
	};

	Calendar.prototype.goNext = function(){
		var date = this.addMonths(this.start, 1);
		this.goDate(date);
	};

	Calendar.prototype.goPrev = function(){
		var date = this.addMonths(this.start, -1);
		if(date >= this.month) this.goDate(date);
	};

	Calendar.prototype.reset = function(){
		this.begin = null;
		this.end = null;
		this.goDate(this.month);
		this.showInterval(true);
	};

	Calendar.prototype.onDateClick = function(date){
		date = this.fromISO(date);

		if(this.end){
			this.begin = date;
			this.end = null;
		}else if(this.begin){
			if(date < this.begin){
				this.end = this.begin;
				this.begin = date;
			}else{
				this.end = date;
			}
		}else{
			this.begin	= date;
		}

		this.showInterval(true);
	};

	Calendar.prototype.showInterval = function (isChanged){
		var min = null, max = null;

		if(this.begin == null){
			this.calendar.find('[data-date]').removeClass('active');
		}else{
			min = this.toISO(this.begin);

			if(this.end == null){
				max = min;
				this.calendar.find('[data-date]').removeClass('active');
				this.calendar.find('[data-date="'+min+'"]').addClass('active');
				//this.calendar.attr('title', 'Выберите конечную дату')
			}else{
				max = this.toISO(this.end);

				this.calendar.find('[data-date]').each(function(){
					var e = $(this), date = e.data('date');
					e.toggleClass('active', min <= date && date <= max);
				})
				//this.calendar.attr('title', 'Выберите начальную дату')
			}
		}

		if(isChanged)
			this.onchange(min, max)
	};

	Calendar.prototype.create = function(min, max, mcount){
		var y = min.getFullYear(), m = min.getMonth(),
			y1 = max.getFullYear(), m1 = max.getMonth();
		var w = Math.floor(100/mcount);
		var html = '';
		var i = 0;

		for(;;){
			html += '<div class="month">';
			html += this.createMonth(y, m) + '</div>';

			if(y == y1 && m == m1)
				break;

			if(++m == 12){
				m = 0;
				y++;
			}

			if(y > y1)
				throw 'overflow';

			if(++i > 1000)
				throw 'overflow'
		}

		return html;
	};

	Calendar.prototype.createMonth = function(y, m){
		var now = new Date();
		this.today = new Date(now.getFullYear(),now.getMonth(), now.getDate());
		var h = '<table>';
		h += '<caption>' + this.MONTHS[m] + ' ' + y + '</caption>';
		h += '<tr>';

		for(var w = 0; w < 7; w++)
			h += '<th>' + this.WDAYS[w] + '</th>';

		h += '</tr>';
		var day = new Date(y, m, 1);
		var w = (day.getDay() + 6) % 7;

		for(d = 1 - w; d <=38; d++){
			var day = new Date(y, m, d);
			var w = (day.getDay() + 6) % 7;
			var is_tail = (day.getMonth() != m);
			var cls = [];

			if(is_tail)
				cls.push('tail');
			else
				cls.push(day < this.today ? 'past' : 'future');

			if(this.isEquals(day, this.today))
				cls.push('today');

			cls = cls.join(' ');

			if(w == 0 && is_tail && d > 0)
				break;

			if(w == 0)
				h += '<tr>';

			h += '<td class="' + cls + '"';

			if(! is_tail)
				h += ' data-date="' + this.toISO(day) + '"';

			h += '>';
			h += day.getDate();
			h += '</td>';

			if(w == 6)
				h += '</tr>';
		}

		h += '</table>';

		return h;
	};

	Calendar.prototype.getToday = function(){
		var date = new Date();

		return new Date(date.getFullYear(), date.getMonth(), date.getDate());
	};

	Calendar.prototype.getMonthStart = function(date){
		return new Date(date.getFullYear(), date.getMonth(), 1);
	};

	Calendar.prototype.addMonths = function(date, count){
		return new Date(date.getFullYear(), date.getMonth() + count, 1);
	};

	Calendar.prototype.isEquals = function(date1, date2){
		return (date1.getTime() == date2.getTime())
	};

	Calendar.prototype.toISO = function(date){
		var m = date.getMonth() + 1;

		if(m < 10)
			m = '0' + m;

		var d = date.getDate();

		if(d < 10)
			d = '0' + d;

		return date.getFullYear() +'-' + m + '-' + d;
	};

	Calendar.prototype.fromISO = function(str){
		return new Date(
			str.substr(0, 4) * 1,
			str.substr(5, 2) - 1,
			str.substr(8, 2) * 1
		);
	}
});
