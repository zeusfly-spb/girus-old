L = {
	add: 'Добавить',
	delete:'Удалить',
	selectvariants: 'выбрать варанты',
	inputtext: 'введите текст',

	


	place: 'Вариант размещения',
	price:'Цена, ₽',
	discount: 'Комиссия',

	
	months: ['Январь‎','Февраль‎','Март‎','Апрель‎','Май‎','Июнь‎','Июль‎','Август‎','Сентябрь‎','Октябрь‎','Ноябрь‎','Декабрь‎'],
	wdays: ['пн','вт','ср','чт','пт','сб','вс'], 

	datesbulk: 'Добавиь или Удалить даты',
	bulkadd:'Добавить даты',
	bulkdelete:'Удалить даты', 
	datesreset: 'Сбросить все даты',
	datesnext: 'Показать следующие месяцы',
	bulkstart:'Начало периода',
	bulkstop:'Конец периода', 
	bulkwdays:'Дни недели',
	hhmm: 'ЧЧ:ММ', 

	termswitch: 'Включить/выключить правило',
	fineoff: 'без штрафа', 
	fineon: 'со штрафом', 
	fine100:'со штрафом 100%', 
	finebefore: 'за', 
	finedays:'дней до начала тура', 
	fineelse:'иначе', 

	programadd:'Добавить пункт программы',
	programhead:'Заголовок',
	error: {
		firstrequired: 'Указанные поля обязательны для заполнения',
		fillrequired: 'Пропуски цен не допускаются',
		allreqyured: 'Все поля обязательны для заполнения',
		pricereuired: 'Необходимо заполнить и цену и комиссию, или оставить оба поля пустыми',
		priceinvalid: 'Неверно указана цена',
		discountinvalid: 'Неверно указана комиссия',
		discounttoobig:'Комиссия не должна превышать цену',
		periodrequired: 'Необходимо указать период',
		wdaysrequired:'Необходимо выбрать дни недели',
		dateformat:'Дата должна быть указана а формате ДД.ММ.ГГГГ',
		curryear:'Период можно указать только в пределах до одного года от текущей даты',
		quotareuired: 'Необходимо заполнить поля квоты',
	},

};

// кнопки, по которым запрашивается подтверждение 
$(function(){
	$(document).on('click', '[data-confirm]', function(e){
		var text = $(this).data('confirm')
		if(! confirm(text))
			e.preventDefault();
	})	
})



// редактирование цен поставщиком
$(function(){
	// вкладки языков над формой
	function createLangTabs(langs){
		if(langs.length == 1)
			return $('')
		var tabs = $('<ul class="nav nav-tabs noselect">')
		for(var i = 0; i < langs.length; i++){
			var lang = langs[i];
			var li = $('<li role="presentation">')
				.append($('<a href="#">').text(lang))
				.addClass('ml-tab ml-'+lang)
				.appendTo(tabs)
		}
		return tabs;
	}


	$('[data-price]').each(initDiscount)
	function initDiscount(){
		var elem = $(this)
		var prices = elem.data('price')
		var list = prices.list
		var langs = prices.langs
		var quotes = prices.quotes
		console.log("langs", langs)
		var value = elem.val();
		if(value == ''){
			value = {};
		}else if(value[0] === '{'){
			value = JSON.parse(value)
		}else if(value.startsWith('[')){
			value = {ru: JSON.parse(value)}
		}else{
			alert('Ошибка приложения')
		}




		var cont = $('<div>').insertAfter(elem);
		var tabs = createLangTabs(langs).appendTo(cont);
		var message = $('<div class="price-message">').appendTo(cont)
		for(var i = 0; i < langs.length; i++ ){
			var lang = langs[i];
			var val = value[lang] ? value[lang] : {}
			$('<div>').addClass('ml-toggle ml-'+lang)
				.append(createInputs(list, quotes, val, lang))
				.appendTo(cont);
		}

		setFormLang(langs[0]);


		// обработка вкладок языков над формой
		tabs.on('click', ' li > a', function (e) {
			e.preventDefault()
			var a = $(this), lang = a.text(), form = a.closest('form')
			setFormLang(lang)
		})

		function setFormLang(lang){
			var cls = '.ml-'+lang
			tabs.find('.ml-tab').removeClass('active').filter(cls).addClass('active');
			cont.find('.ml-toggle').hide().filter(cls).show();
		}



		function createInputs(list, quotes, value, lang){
			var div = $('<div>');
			var tbl = $('<table class="price-table">').appendTo(div);

			if(langs.length > 1){
				var srclans = [];
				for(var i = 0; i < langs.length; i++ )
					if(langs[i] !== lang)
						srclans.push(langs[i]);

				var srclang = srclans[0];

				var tr = $('<tr>').appendTo(tbl);
				$('<td class="text-right">').appendTo(tr).append("Вычислить цену "+lang+" = ");
				var td = $('<td colspan="3">').appendTo(tr);
				var expr = $('<div class="expr">').appendTo(td);
				var dd = createDropDown(srclans).appendTo(expr);
				var ival = $('<input type="text" class="form-control">').val('1.00').appendTo(expr);
				var go = $('<button type="button" class="btn btn-default btn-go">').text("Пересчитать").appendTo(expr);
				expr.append(dd).append(" ✕ ").append(ival).append("  ").append(go);

				dd.on('srclang', function(e, val){
					srclang = val
				});

				go.click(function(){
					var k = ival.val().replace(/,/g, '.').replace(/[^0-9.]/g, '');
					var valid = k.match(/^[0-9]+(\.[0-9]+)?$/) && k*1 > 0;

					if(! valid){
						alert("Коэффициент должен быть положительным числом");

						return;
					}

					var idst = tbl.find('.price-val');
					var isrc = expr.closest('.form-group').find('.ml-'+srclang + ' .price-val');

					for(var i = 0; i < isrc.length; i++){
						var s = $(isrc.get(i));
						var d = $(idst.get(i));
						var v = s.val().replace(/[^0-9]/g, '');

						if(v === ''){
							d.val('');

							continue;
						}

						d.val(Math.round(v * k));
					}

					//console.log(srclang + " x " + k );
				})
			}

			var tHead = $('<thead>').appendTo(tbl);
			var tableRow = $('<tr>').appendTo(tHead);

			if(list.length > 1)
				$('<th>').appendTo(tableRow);

			$('<th class="text-center">').text(L.price).appendTo(tableRow);
			$('<th class="text-center">').text(L.discount).appendTo(tableRow);
			var table = $('<tbody>').appendTo(tbl);
			var plist = value.prices || [];


			for(var j = 0; j < list.length; j++){
				var iprice = $('<input type="text" class="form-control price-val text-right" placeholder="">');
				var idisc = $('<input type="text" class="form-control price-disc text-right" placeholder="">');
				var iunit = $('<select class="form-control price-unit">');
				$('<option>%</option>').appendTo(iunit);
				$('<option>₽</option>').appendTo(iunit);

				var row = $('<tr>').appendTo(table);

				if(list.length > 1)
					$('<td>').text(list[j]).appendTo(row);

				$('<td>').append(iprice).appendTo(row);
				$('<td>').append(idisc).appendTo(row);
				$('<td>').append(iunit).appendTo(row);

				if(j < plist.length && plist[j]){
					iprice.val(plist[j][0]);
					idisc.val(plist[j][1]);
					iunit.val(plist[j][2])
				}
			}

			var fields = [{text:'Квота', name: 'quota'}];

			if(prices.type === 'tour')
				fields = [
					{text:'Квота 2-местная', name: 'quota2'},
					{text:'Квота 1-местная', name: 'quota1'}
				];

			for(var k = 0; k < fields.length; k++){
				var field = fields[k];
				var input = $('<input type="text" class="form-control">').val(value[field.name]);
				row = $('<tr>').appendTo(tbl).addClass(field.name);
				$('<td class="text-right">').appendTo(row).append(field.text);
				$('<td colspan="3">').appendTo(row).append(input)
			}

			return div;
		}

		elem.closest('form').submit(function(e) {
			if(! updateForm())
				e.preventDefault()
		});



		function getQuota(field){
			return field.val().trim().replace(/[^0-9]/, '').replace(/^0+/, '')
		}



		function updateForm(){
			var qfields = prices.type === 'tour' ? ['quota1', 'quota2'] :  ['quota'];
			var result = {}, error = null;
			// L.error.quotareuired ||= 'Необходимо заполнить поля квоты'

			cont.find('.price-error').removeClass('price-error');
			cont.find('tbody').each(function(n){
				var table  = $(this), lang = langs[n];
				var res = [], quotes = {}
				table.find('tr').each(function(i){
					var row = $(this);

					if(row.find('.expr').length)
						return;

					for(var k = 0; k < qfields.length; k++){
						var q = qfields[k];
						if(! row.hasClass(q)) continue;
						var f = row.find('input'), v = getQuota(f);

						if(v === ''){
							f.addClass('price-error');
							error = {text: L.error.quotareuired, field: f, lang: lang};
							return false;
						}

						quotes[q] = v;

						return;
					}

					var ival = row.find('.price-val');
					var idisc = row.find('.price-disc');
					var iunit = row.find('.price-unit');

					var val = ival.val().trim().replace(/^0+([0-9])/, '$1');
					var disc = idisc.val().trim().replace(/^0+([0-9])/, '$1');
					disc = disc.replace(',','.').replace(/(\.[0-9][0-9])0+/,'$1');
					var unit = iunit.find('option:selected').text();
					var empty = (val === '' && disc === '');

					// первая строка обязательна, остальные опциональные
					if(empty){
						// проверка обязательны полей
						var min = prices.type === 'excursion' ? 2 : 1;

						if(i < min){
							error = {text: L.error.firstrequired, field: ival, lang: lang};
							return false;
						}

						res.push(null);

						return true;
					// цена и комиссиея вводятся парами
					}else if(val === '' || disc === ''){
						if(val === '')
							ival.addClass('price-error');
						else
							idisc.addClass('price-error');

						error = {text: L.error.pricereuired, field: ival, lang: lang};

						return false;
					// введена цена и комиссия
					}else{
						if(! /^[1-9][0-9]*$/.test(val)){
							ival.addClass('price-error')
							error = {text: L.error.priceinvalid, field: ival, lang: lang};
							return false;
						}
						var isPro = (unit === '%');
						var rex = isPro ? /^[1-9]?[0-9](\.[0-9][0-9]?)?$/ : /^[0-9]+$/;
						var max = isPro ? 100 : parseInt(val);

						if(! rex.test(disc))
							error = {text: L.error.discountinvalid, field: idisc, lang: lang};
						else if(parseInt(disc) >=  max)
							error = {text: L.error.discounttoobig, field: idisc, lang: lang};
						if(error){
							idisc.addClass('price-error');

							return false;
						}

						if(prices.type === 'excursion'){
							if(0 < i && i < 6 && res[i-1] == null){
								error = {text: L.error.fillrequired, field: ival, lang: lang};
								ival.addClass('price-error');
								idisc.addClass('price-error');

								return false;
							}
						}

						res.push([val, disc, unit])
					}

				});

				if(error)
					return false;

				var v = {prices: res};

				for(var q in quotes)
					v[q] = quotes[q];

				result[lang] = v;
			});

			if(error){
				lib.showAlert("Ошибка заполнения цен",  error.text, function(){
					setFormLang(error.lang);
					error.field.addClass('price-error').focus()
				});
				elem.val('');

				return false
			}else{
				elem.val(JSON.stringify(result));

				return true
			}
		}
	}


	function createDropDown(list){
		function label(lang){ return 'Цена '+lang}
		var div = $('<div class="dropdown">');
		var btn = $('<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">')
		btn.appendTo(div);
		var val = $('<span>').text(label(list[0])).appendTo(btn)
		btn.append(' ').append('<span class="caret">')
		var ul = $('<ul class="dropdown-menu">').appendTo(div);
		for(var i = 0; i < list.length; i++){
			var l = list[i];
			$('<li><a href="#" data-srclang="'+l+'">'+label(l)+'</a></li>').appendTo(ul)
		}
		div.on('click','a',  function(e){
			e.preventDefault();
			var a = $(this)
			val.text(a.text())
			div.trigger('srclang', [a.data('srclang')] )
		});


		return div;
	}

})

// редактирование цен админом
$(function(){
	$('[data-price-admin]').each(initDiscount)	
	function initDiscount(){
		var elem = $(this)
		var value = elem.val();
		value = value  == '' ? [] : JSON.parse(value)
		var seller = elem.data('price-seller')


		var list = elem.data('price-admin')

		console.log(seller)
		
		var message = $('<div class="price-message">').insertAfter(elem);
		var tbl = $('<table class="price-table" style="width:100%">').insertAfter(message);
		var tr = $('<tr></tr>').appendTo(tbl)
		$('<th></th>').appendTo(tr)
		$('<th class="text-center">Продажная цена</th>').appendTo(tr)
		$('<th class="text-center">Комиссия Поставщика</th>').appendTo(tr)
		//$('<th class="text-center">Цена Поставщика</th>').appendTo(tr)
		$('<th class="text-center">Комиссия Партнерам</th>').appendTo(tr)
		$('<th>').appendTo(tr)
		//$('<th class="text-center">Цена Партнерам, ₽</th>').appendTo(tr)

		var table = $('<tbody>').appendTo(tbl);
		
		for(var i = 0; i < list.length; i++){
			//var iprice = $('<input type="text" class="form-control price-val text-right" placeholder="">')
			
			var s = seller[i]
			if(s){	
				var row = $('<tr>').appendTo(table);
				$('<td>').text(list[i]).appendTo(row)
				$('<td class="text-right">').text(s[0] + ' ₽').appendTo(row)
				$('<td class="text-right">').text(s[1] + ' '  +s[2]).appendTo(row)
				var price = applayDiscount(s[0], s[1], s[2])
				row.data('index', i)
				row.data('min', price)
				row.data('max', s[0])
				//$('<td class="text-right">').text(price + ' ₽').appendTo(row)

				var idisc = $('<input type="text" class="form-control price-disc text-right" placeholder="">')
				var iunit = $('<select class="form-control price-unit">')
				$('<option>%</option>').appendTo(iunit)
				$('<option>₽</option>').appendTo(iunit)

				$('<td>').append(idisc).appendTo(row)
				$('<td>').append(iunit).appendTo(row)
				if(i < value.length && value[i]){
					var v =  value[i]
					price = value[i][0]
					idisc.val(v[1])
					iunit.val(v[2])
				}else{
					idisc.val(s[1])
					iunit.val(s[2])
				}
				//$('<td class="text-right">').append(price+ ' ₽').appendTo(row)
			}
		}

		function applayDiscount(price, disc, unit){
			if(unit == '₽')
				return price - disc;
			if(unit == '%')
				return Math.round(price - price * disc/100.0);
			throw 'invalid unit';
		}


		elem.closest('form').submit(function(e) {
			if(! updateForm(table, message))
				e.preventDefault()
			//console.log('OK');
			//e.preventDefault()
		})
		function updateForm(table, message){
			var res = [], error = null;
			for(var i = 0; i < list.length; i++)
				res.push(null);
			var rows = table.find('tr');
			table.find('.price-error').removeClass('price-error')
			rows.each(function(i){
				var row = $(this)
				var index = parseInt(row.data('index'))
				var min = parseInt(row.data('min'))
				var max = parseInt(row.data('max'))

				var idisc = row.find('.price-disc')
				var iunit = row.find('.price-unit')

				var disc = idisc.val().trim().replace(/^0+([0-9])/, '$1')
				disc = disc.replace(',','.').replace(/(\.[0-9][0-9])0+/,'$1')
				var unit = iunit.find('option:selected').text()

				if(disc == ''){
					error = 'Все поля обязательны для заполнения';
					idisc.addClass('price-error')
					return false;
				}
				var isPro = (unit == '%')
				var rex = isPro ? /^[1-9]?[0-9](\.[0-9][0-9]?)?$/ : /^[0-9]+$/
				if(! rex.test(disc)){
					error = 'Неверно указана комиссия';
					idisc.addClass('price-error')
					return false;
				}
				var price_partner = applayDiscount(max,  disc, unit);
				//console.log('price = ' ,  min ,  max ,  price_partner)
				if(price_partner < min || max < price_partner){
					error = 'Неверно указана комиссия';
					idisc.addClass('price-error')
					return false;
				}
				res[index]  = [price_partner, disc, unit]
				return true; 

				
			})
			console.log('error', error)
			console.log(res)
		
			if(error){
				message.text(error).show()
				elem.val('')
				return false
			}else{
				message.text('').hide()
				elem.val(JSON.stringify(res))
				return true
			}
		}	
	}

})

// редактирование списка дат
$(function() {
	var MONTHS = L.months
	var WDAYS = L.wdays

	$('[data-dates]').each(initCalendar)

	function initCalendar(){
		var elem  = $(this);
		var vals = elem.val() == '' ? [] : JSON.parse(elem.val());
		// по умолчанибю показываем 3 месяца от текущей даты
		var min = new Date();
		var max = new Date(min.getFullYear(), min.getMonth() + 3, 1);
		// если уже указанные даты не помещаются, расширяем диапазон
		if(vals.length > 0){
			vals.sort();
			vmin = fromISO(vals[0]);
			vmax = fromISO(vals[vals.length - 1]);
			if(min > vmin) min = vmin
			if(max < vmax) max = vmax
		}
		// отрисовка
		
		var calendar = $('<div class="calendar clearfix">').insertAfter(elem)
		calendar.append(create(min, max));
		// активизируем выбранные даты
		for(var i = 0; i < vals.length; i++)
			calendar.find('[data-date="'+vals[i]+'"]').addClass('active')
		// обработка кликов
		//var prev = null;
		calendar.on('click', '[data-date]', function(e){
			e.preventDefault();
			var td = $(this)
			if(td.hasClass('past'))
				return;
			td.toggleClass('active')
			//prev = td.hasClass('active') ? td : null;
			//if (e.shiftKey) ...
			valueChanged();			
		})

		function valueChanged(){
			var list = []
			calendar.find('.active').each(function() {
				list.push($(this).data('date'))
			})
			elem.val(JSON.stringify(list))
		}

		var ctl = $('<div class="calendar-ctl text-center">').insertAfter(calendar)

		$('<a class="btn btn-default"></a>').text(L.datesbulk)

		
			.appendTo(ctl)
			.click(function(e) {
				showAddDeleteDialog();
			})
		ctl.append(' ')	



		$('<a class="btn btn-default"></a>').text(L.datesreset)
			.appendTo(ctl)
			.click(function(e) {
				calendar.find('.active').removeClass('active')
				elem.val('[]')
			})
		ctl.append(' ')	
		$('<a class="btn btn-default"></a>').text(L.datesnext)
			.appendTo(ctl)
			.click(function(e) {
				min = new Date(max.getFullYear(), max.getMonth() + 1, 1);
				max = new Date(min.getFullYear(), min.getMonth() + 3, 1);
				calendar.append(create(min, max));
				
			})
		
		
		function Filter(val){
			
			this.sdate =  val.sdate;
			this.edate =  val.edate;
			var mask = 0;
			for(var i = 0; i < val.wdays.length; i++){
				var w = (val.wdays[i]+1)%7;
				mask = mask | (1 << w);
			}
			this.mask = mask;
			this.matchISODate = function(d){
				d = d.split('-')
				d = new Date(d[0]*1,d[1]-1, d[2]*1)
				return this.matchDate(d);
			}
			this.matchDate = function(d){
				return (
					this.sdate <= d && d <= this.edate && 
					(this.mask & (1 << d.getDay())) != 0
				);
			}
	
		}


		function deleteDates(filterVals){
			var filter = new Filter(filterVals)
			calendar.find('.active').each(function() {
				var d = $(this).data('date')
				if(filter.matchISODate(d))
					$(this).removeClass('active')
			})	
			valueChanged();
		}

		function addDates(filterVals){
			var filter = new Filter(filterVals)
			//  добавляем месяцы, енсли необходимо
			var i = 0;
			while(max < filter.edate){
				min = new Date(max.getFullYear(), max.getMonth() + 1, 1);
				max = new Date(min.getFullYear(), min.getMonth() + 3, 1);
				calendar.append(create(min, max));
				if(i++ > 10)
					throw "error: "+i+"[" + min + " ... " + max+"]"
			}
			calendar.find('.future').each(function() {
				var e = $(this);
				if(e.hasClass('active'))
					return;
				var d = e.data('date')
				if(filter.matchISODate(d))
					e.addClass('active')
			})	
			valueChanged();
		}

		//addDates({sdate: new Date(2020, 8, 5), edate: new Date(2020, 8, 27), wdays: [0, 4, 6]})
		//showAddDeleteDialog();

		function showAddDeleteDialog(){
			function createFormRow(label, input){
				return $('<div class="form-group">')
					.append($('<label class="col-sm-4 control-label">').append(label))
					.append($('<div class="col-sm-8">').append(input))
			}
			var body = $('<div class="form-horizontal">')
			var line;

			var sdate = $('<input type="text" class="form-control sdate">');
			var edate = $('<input type="text" class="form-control edate">');
			
			var wdlist = $('<div class="checkbox wdays">')
			var wd = L.wdays
			for(var i = 0; i < wd.length; i++)
				$('<label style="margin-right:10px">').appendTo(wdlist)
					.append('<input type="checkbox">')
					.append(wd[i])




			createFormRow(L.bulkstart, sdate).appendTo(body)
			createFormRow(L.bulkstop, edate).appendTo(body)
			createFormRow(L.bulkwdays, wdlist).appendTo(body)
			var sd = sdate.datetimepicker({
				locale: 'ru', format: 'L'
			})
			var ed = edate.datetimepicker({
				locale: 'ru', format: 'L',
				maxDate:maxPeriodDate(),
				useCurrent: false
			})
			sd.on("dp.change", function (e) {
	        	ed.data("DateTimePicker").minDate(e.date);
	        });
	        ed.on("dp.change", function (e) {
	        	sd.data("DateTimePicker").maxDate(e.date);
	        });
	        var modal = lib.showModal({
				header: L.datesbulk,
				body: body,
				buttons:[
					{text:L.bulkdelete, click: function(e){
						deleteDates(getValues())
					}},
					{text:L.bulkadd, click: function(e){
						addDates(getValues())
					}},
					
				]
			})
			modal.find('.btn-primary').removeAttr('data-dismiss')

			function maxPeriodDate() {
				var now = new Date()
				return new Date(now.getFullYear()+1,now.getMonth(), now.getDate())
			}
			function getValues(){
				var s = sdate.val().replace(/\s/, '')
				var e = edate.val().replace(/\s/, '')
				var w = [];
				wdlist.find('input').each(function(i){
					if($(this).prop('checked'))
						w.push(i)
				})

				


				console.log(s, e, w);
				if(s.length == 0 || e.length == 0 || w.length == 0){
					alert(L.error.periodrequired)
					return
				}
				if(s.length == 0 || e.length == 0 || w.length == 0){
					alert(L.error.wdaysrequired)
					return
				}
				var re = /^[0-9]?[0-9]\.[0-9]?[0-9]\.[0-9]{4}$/;
				if(! (re.test(s) && re.test(e))){
					alert(L.error.dateformat)
					return;
				}
				function dmy2date(val){
					val = val.split('.')
					return new Date(val[2],val[1]-1, val[0])
				}

				s = dmy2date(s) 
				e = dmy2date(e) 
				if(e > maxPeriodDate()){
					alert(L.error.curryear)
					return;
				}
				modal.modal('hide')
				return {sdate:s, edate:e, wdays: w}
			}
		}	
	}


	function create(min, max){
		var y = min.getFullYear(), m = min.getMonth(), 
			y1 = max.getFullYear(), m1 = max.getMonth()

		var html = '';
		var i = 0;
		for(;;){
			html += '<div class="month">'+createMonth(y, m)+'</div>';
			if(y == y1 && m == m1) break;
			if(++m == 12){
				m = 0;
				y++;
			}
			if(y > y1) throw 'overflow'
			if(++i > 1000) throw 'overflow'
		}
		return html;
	}
	function toISO(day){
		var m = day.getMonth() + 1;
		if(m < 10) m = '0' + m
		var d = day.getDate();
		if(d < 10) d = '0' + d
		return day.getFullYear() +'-' + m + '-' + d;
	}
	function fromISO(day){
		return new Date(
			day.substr(0, 4) * 1, 
			day.substr(5, 2) - 1, 
			day.substr(8, 2) * 1
		);
	}
	function createMonth(y, m){
		var now = new Date()
		var today = new Date(now.getFullYear(),now.getMonth(), now.getDate())

		var h = '<table>';
		h += '<caption>' + MONTHS[m] + ' ' + y + '</caption>';
		h += '<tr>';
		for(var w = 0; w < 7; w++) h+= '<th>'+ WDAYS[w]+'</th>';
		h += '</tr>';
		var day = new Date(y, m, 1);
		var w = (day.getDay() + 6) % 7

		for(d = 1 - w; d <=38; d++){
			var day = new Date(y, m, d);
			
			var w = (day.getDay() + 6) % 7;
			var is_tail = (day.getMonth() != m)
			var cls = [];
			if(is_tail) 
				cls.push('tail')
			else
				cls.push(day < today ? 'past' : 'future')
			if(day.getTime() == today.getTime())
				cls.push('today')
			cls = cls.join(' ');

			if(w == 0 && is_tail && d > 0) break;
			if(w == 0) h +='<tr>';
			h +='<td class="'+cls+'"';
			if(! is_tail)
				h += ' data-date="'+toISO(day)+'"';
			h +='>';
			h += day.getDate();
			h +='</td>';
			if(w == 6)
				h +='</tr>';
		}
		h += '</table>';
		return h;

	}
})

// редактирование условий аннулирования
$(function() {
	$('[data-terms]').each(initTerms)
	function initTerms(){
		console.log("initTerms")
		var elem = $(this);
		
		var terms = $('<table class="terms">').insertAfter(elem);

		var fines = [0, 20, 50];
		for(var i = 0; i < fines.length; i++){
			var fine = fines[i];
			var tr = $('<tr>').appendTo(terms)
			

			$('<td>').append('<input type="checkbox" title="'+L.termswitch+'"> ').appendTo(tr);
			$('<td>').append(fine == 0 ? L.fineoff : (L.fineon+' '+fine+'%')).appendTo(tr);
			$('<td>')
			.append(L.finebefore)
			 .append(' <input type="text" name="'+fine+'" class="form-control"> ')
			 .append(L.finedays+', '+L.fineelse)
			 .appendTo(tr)
		}
		var tr = $('<tr class="active">').appendTo(terms)
		$('<td>').appendTo(tr);
		$('<td>').append(L.fine100).appendTo(tr);
		
		terms.on('change', '[type="checkbox"]', function(e) {
			var check = $(this), 
				on = check.prop('checked'), 
				tr = check.closest('tr'),
				input = tr.find('[type="text"]')

			tr.toggleClass('active', on)
			input.val('')
			if(on) input.focus()
			updateRules();
		})
		terms.on('focus', '[type="text"]', function(e){
			var input = $(this), tr = input.closest('tr')
			if(! tr.hasClass('active')){
				tr.addClass('active')
				tr.find('[type="checkbox"]').prop('checked', true)
			}
		})
		function getDays(val){
			return val.replace(/[^0-9]/g, '').replace(/^0+/, '')
		}

		terms.on('blur change', '[type="text"]', function(e){
			var input = $(this), tr = input.closest('tr')
			var val = getDays(input.val())
			input.val(val);
			if(val == ''){
				tr.removeClass('active')
				tr.find('[type="checkbox"]').prop('checked', false)
			}
			updateRules()
			
		});
		terms.on('change', '[type="text"]', function(e){
			updateRules();
		})
		function updateRules(){
			var res = []
			terms.find('[type="text"]').each(function() {
				var input = $(this), val = getDays(input.val())
				if(val != ''){
					fine = input.attr('name')
					res.push([parseInt(fine), parseInt(val)])
				}
			})
			elem.val(res.length ? JSON.stringify(res) : '')
		}

		var val = elem.val()
		if(val != ''){
			val =  JSON.parse(val)
			for(var i = 0; i < val.length; i++){
				var v = val[i];
				terms.find('[name="'+v[0]+'"]')
					.val(v[1])
					.closest('tr')
					.addClass('active')
					.find('[type="checkbox"]')
					.prop('checked', true)
			}

		}
	}
})


// редактирование множественного выбора
$(function() {
	$('[data-list]').each(initList)

	function initList(){
		var elem = $(this);
		var val = elem.val()
		val = val == '' ? [] : JSON.parse(val)
		var data = elem.data('list')
		
		var emptyText = '<span class="empty">'+L.selectvariants+'</span>'
		
		var dd = $('<div class="dropdown dropdown-input">').insertAfter(elem);
		var btn = $('<a class="btn btn-default dropdown-toggle" data-toggle="dropdown" >').appendTo(dd)
		var value = $('<span class="value">').append(emptyText).appendTo(btn);
		btn.append('   <span class="caret"></span>')
		var menu = $('<ul class="dropdown-menu">').appendTo(dd);

		var index = {};
		for(var i = 0; i < val.length; i++)
			index[val[i]+''] = true;

		for(var i = 0; i < data.values.length; i++){
			var l = data.values[i];
			var li = $('<li>').appendTo(menu);
			$('<a href="#">').text(l.name).data(l).appendTo(li);
			if(index[l.id+''])
				li.addClass('selected')
			if(l.parent)
				li.addClass('child')
		}
		update();

		menu.on('click', 'a', function(e){
			e.preventDefault();
			e.stopPropagation()
			var e = $(this).closest('li').toggleClass('selected');
			update();
			elem.trigger('change')
		})

		function update(){
			// сначала селектим родителей
			var parents = {}
			menu.find('li.selected a').each(function(){
				var p = $(this).data().parent;
				if(p) parents[p] = true;
			})

			var ids = [], names = [];
			menu.find('li a').each(function(){
				var e = $(this), p = e.parent(), d = e.data();
				if(parents[d.id])
					p.addClass('selected')					
				else if(! p.hasClass('selected'))
					return
				ids.push(d.id)
				var span = $('<span>'+d.name+'</span>')
				if(d.parent)
					span.addClass("child")
				if(names.length)
					names[names.length-1].append(", ")
				names.push(span)
			})	

			if(ids.length > 0){
				elem.val(JSON.stringify(ids))
				value.empty().append(names)
			}else{
				elem.val('[]')
				value.empty().append(emptyText)
			}
		}
	}
})

// обработка формы настройки цен в админке
$(function(){
	return;
	var form = $('.form-price');
	if(form.length == 0) return;
	var price = parseInt(form.find('#price').text());
	var price_seller = parseInt(form.find('#price_seller').text());

	var price_partner = form.find('#price_partner');
	var price_partner_show = form.find('#price_partner_show');
	var discount = form.find('#discount');
	discount.change(function(e){
		updateForm();
	})
	form.submit(function(e) {
		if(! updateForm()){
			e.preventDefault()
			//;'discount.closest('.form-group').find('.form-control').focus()
		}
	})


	function updateForm(){
		var p = getDiscount();
		console.log('updateForm', p)



		// console.log('discount.change',  price_partner)
		if(p === null){
			price_partner.val(null)
			price_partner_show.text('Ошибка!').addClass('text-danger')
			discount.closest('.form-group').addClass('has-error')
			return false;
		}else{
			price_partner.val(p)
			price_partner_show.text(p).removeClass('text-danger')
			discount.closest('.form-group').removeClass('has-error')
			return true;
		}

	}
	//function getDiscount() 
	function getDiscount() {
		var val = discount.val();
		val = val.replace(/\s/gu, '');
		if(val.length < 2) return null;
		var unit = val.substr(-1)
		val = val.substr(0, val.length-1)
		// убираем лидирующие нули, запятые-> точки
		val = val.replace(/^0+([0-9])/, '$1').replace(/,/g, '.');
		if(unit == '₽'){
			// рубли - отбрасываем нулевую дробную часть любой длины
			val = val.replace(/\.0*$/, '');
			if(! /^[0-9]+$/.test(val)) return null;
			val = parseInt(val)
			if(isNaN(val)) return null;
			var p = price - val;
			if(p < price_seller) return null;
			return p;

		}else if(unit == '%'){
			// проценты - отбрасываем пустую дробную часть
			val = val.replace(/\.$/, '');
			if(! /^[0-9]+(\.[0-9]([0-9]0*)?)?$/.test(val)) return null;
			val = parseFloat(val)
			if(isNaN(val)) return null;
			var p = Math.round(price - price * val/100.0);
			if(p < price_seller) return null;
			return p;

		}else{
			return null;
		}
	}
})

// редактирование расписания (список времени экскурсий)
$(function(){
	var input = $('[data-timetable]');
	if(! input.length) return;
	var value = input.val()

	value = value == "" ? [] : JSON.parse(value)
	console.log("timetable", value)

	function createElem(time){
		var elem = $('<div class="item">');
		$('<span class="value">').text(time).appendTo(elem)
		$('<a href="#" class="remove" title="'+L.delete+'"><i class="fas fa-times"></i></a>').appendTo(elem)
		return elem;
	}


	var list = $('<div class="timetable">').insertAfter(input)
	for(var i = 0; i < value.length; i++){
		createElem(value[i]).appendTo(list);
	}
	var add = $('<div class="add">').appendTo(list)
	var edit = $('<input type="text" placeholder="'+L.hhmm+'">').appendTo(add)
	var btn = $('<a class="append" href="#" title="'+L.add+'"><i class="fas fa-plus"></i></a>')
			.appendTo(add)
	var dtp = edit.datetimepicker({
		locale: 'ru',
		format: 'LT',
		useCurrent:false
	});
	
	edit.on('blur', function(e){
		console.log('blur', edit.val())
		addTime()
	})

	list.on('click', '.remove', function(e){
		e.preventDefault();
		$(this).parent().remove();
		update()
	})
	list.on('click', '.append', function(e){
		e.preventDefault();
		
	})
	function addTime(){
		var val = edit.val();
		val = val.replace(/[^0-9:]/, '');
		if(! val.match(/^[0-9][0-9]:[0-9][0-9]$/))
			return;
		if(! isContainsTime(val)){
			createElem(val).insertBefore(add);
			update()
		}
		edit.val('');
	}
	function isContainsTime(time){
		var contains = false;
		list.find('.value').each(function(){
			if($(this).text() == time){
				contains = true;
				return false;
			}
		})
		return contains;
	}


	function update(){
		var vals = []
		list.find('.value').each(function(){
			vals.push($(this).text())
		})
		vals.sort()
		vals = vals.length ? JSON.stringify(vals) : '';
		console.log(vals)	
		input.val(vals)
	}
	
})

// редактирование длитпельности
$(function() {
	$('[data-duration]').each(init)
	function init() {
		var input = $(this).hide()
		var elem = $('<input type="text" class="form-control" placeholder="'+L.hhmm+'">')
		 .insertAfter(input)
		 .val(toHHMM(input.val()))

		elem.on("dp.change", function(e){
			input.val(fromHHMM(elem.val()))
        })
		elem.datetimepicker({
			locale: 'ru', 
			format: 'LT',
			stepping: 5, 
		})
	}
	function fromHHMM(val){
		console.log("val", val)
		val = val.replace(/[^0-9:]/g, '')
		console.log("val1", val)
		if(! val.match(/^[0-9][0-9]:[0-9][0-9]$/))
			return '';
		val = val.split(':')
		console.log("val2", val)
		return parseInt(val[0]) * 60 + parseInt(val[1]);
	}
	function toHHMM(val){
		if(val == '') return '';
		val = parseInt(val)
		var m = val % 60;
		var h = (val  - m) / 60;
		if(m < 10) m = '0' + m;
		if(h < 10) h = '0' + h;
		return h+':'+m;
	}
})



// обработка форм в целом
// поле сложности тура показываемс только для категории активные туры
$(function() {
	var difficulty = $('.form-group-difficulty')
	if(difficulty.length == 0) return;
	
	var ct = $('input[name="categorytematic"]')
	ct.change(function(e){
		updateDifficulty();
	})
	updateDifficulty();
	
	function updateDifficulty(){
		var ids = JSON.parse(ct.val());
		difficulty.toggle(isHasActiveTour(ids))
	}
	// есть категория "активные туры" (код 2)
	// или тематика в категории "активные туры" 
	
	function isHasActiveTour(ids) {
		for(var i = 0; i < ids.length; i++)
			if(ids[i] == "2" || ids[i].startsWith("2_"))
				return true; 
		return false;
	}



})

/* @UNUSED
// редактирование программы
$(function() {
	$('[data-program]').each(initProgram)

	function initProgram(){
		var elem = $(this);
		var program = $('<div class="input-program">').insertAfter(elem);
	
		var add = $('<a href="#"></a>').text(L.programadd).insertAfter(program)
			.click(function(e){
				e.preventDefault();
				addDay({})
			})

		function addDay(obj){
			console.log('addDay start')
			var row = $('<div class="clearfix day">').appendTo(program);
			var image = $('<div class="image">').appendTo(row); 
			var img = $('<input type="hidden" class="img">')
				.appendTo(image).val(obj.img ? obj.img : '')

			var info = $('<div class="info">').appendTo(row); 
			$('<input type="text" class="form-control title" placeholder="Заголовок">')
				.appendTo(info).val(obj.title ? obj.title : '');
			var desc = $('<textarea class="form-control text" placeholder="Текст"></textarea>')
				.appendTo(info).val(obj.text ? obj.text : '');
			lib.initHtmlEdit(desc)


			console.log('addDay complete')
			img.inputMedia(); 

		}
		var val = elem.val()
		if(val != ''){
			val =  JSON.parse(val)
			for(var i = 0; i < val.length; i++)
				addDay(val[i])
		}



		program.on('change media:changed', function(e){
			console.log(e.type)
			var list = [];
			program.find('.day').each(function(){
				var day = $(this)
				var title =  day.find('.title').val().replace(/\s+/g, ' ').trim()
				var text = day.find('.text').data('html');
				var img =  day.find('.img').val()
				var d = {title: title, text: text, img: img}
				var count = 0;
				if(d.title == '') d.title = null; else count++;
				if(d.text == '') d.text = null; else count++;
				if(d.img == '') d.img = null; else count++;
				if(count > 0)
				list.push(d)
			})
			elem.val(list.length == 0 ? '' : JSON.stringify(list))
		})
	}
	
})



// редактирование тизера (список строк)
$(function() {
	$('[data-lines]').each(init)
	function init(){
		var elem = $(this);
		//val = val == '' ? [] : JSON.parse(val)
		var count = parseInt(elem.data('lines'))

		var ul = $('<ul class="input-lines">').insertAfter(elem);
		var inputs = [];
		for(var i = 0; i < count; i++){
			var li = $('<li>').appendTo(ul);
			inputs[i] = $('<input type="text" placeholder="'+L.inputtext+'">').appendTo(li)
		}
		ul.on('change', function(e){
			var lines = [];
			for(var i = 0; i < count; i++){
				var line = inputs[i].val().replace(/\s+/g, ' ').trim();
				if(line.length > 0)
					lines.push(line);
			}
			elem.val(lines.join('\n'));
		})
		var lines = elem.val().split('\n') 
		for(var i = 0, j = 0; i < lines.length && j < count; i++){
			var line = lines[i].trim();
			if(line.length > 0)
				inputs[j++].val(line)
		}
	}
})

*/