/* Форма бронирования */
// не используется

$(function(){


	function initForm(){
		var form = $(this);
		var order_info  = form.find('input[name="order_info"]')
		var order_quota  = form.find('input[name="order_quota"]')
		var order_total  = form.find('.order-total')
		var footer = form.find('.order-footer');

		var ref = document.referrer
		if(ref){
			var rex = /date=(\d{4}-\d{2}-\d{2})_(\d{4}-\d{2}-\d{2})/
			var dates = document.referrer.match(rex)
			if(dates){
				var min = dates[1], max = dates[2];
				var select  = $('.form-order form select[name="date"]')
				select.children().each(function(){
					var opt = $(this), val = opt.val()
					if(min <= val && val <= max){
						select.val(val)
						return false;
					}
				})	
		
			}
		}

		form.on('click', '.order-place-link', function (e){
			e.preventDefault()
			form.find('.order-place-link').hide()
			form.find('.order-place-list').show()
			form.closest('.has-columns').removeClass('has-columns')

		})

		form.on('order:error', function(e, msg){
			$('.order-error').text(msg).show()
			footer.hide()
		})
		form.on('order:change', function(e, order, total, isOnStock){
			order_quota.val(isOnStock)
			order_info.val(JSON.stringify(order))
			order_total.empty().append(total)
			form.find('.order-submit .btn-split span').text(order.cost + ' ₽')
			$('.order-error').text('').hide()
			footer.show()
		})

		form.find('.order-submit').on('click', function(e){
			if(order_quota.val() == 'true') 
				return;
			e.preventDefault()
			$('.modal-noquota').modal();
		})
		function noquota(){
			form.clone()
				.hide()
				.attr('action', '<?= $this->url([], "noquota") ?>')
				.appendTo(document.body)
				.submit()
		}
	}

	

	function initTour(i){
		var form = $(this);


		var inputs = form.find('input[data-place]')
		inputs.on('change input keypress', update)
		form.on('change', 'select',update)


		update()
		function update(){
			var order = {
				rooms:[], cost: 0,
				man: 0, adult: 0, child: 0, 
				room: 0, room1: 0, room2: 0,
			}
			inputs.each(function(){
				var input = $(this), val = input.val(), info = input.data('place') ;
				var count = val.replace(/[^0-9]/g, '').replace(/^0+/, '')
				if(val != count)
					input.val(count)
				if(count != ''){
					count = parseInt(count);
					order.rooms.push([info.id, count])
					order.room += count;
					if(info.room == 2)
						order.room2 += count;
					else
						order.room1 += count;

					order.adult += info.adult * count
					order.child += info.child * count
					var qty = (info.adult + info.child) * count
					order.man += qty
					order.cost += qty * info.price
				}
			})


			// проверка
			if(order.room == 0 ){
				form.trigger('order:error', [L['orderform-error-empty']])
				return;
			}
			var total = L['orderform-total']+
				': ' +	talk(order.man, L['number-man']) +
				', ' + talk(order.room, L['number-room']);
			order.stock1 = order.room1
			order.stock2 = order.man - order.room1
			var stock = form.find('select [data-stock]:selected').data('stock')
			var isOnStock = (order.stock1 <= stock.stock1 && order.stock2 <= stock.stock2);
			form.trigger('order:change', [order, total, isOnStock])
		}
		
	}

	function initExcursion(){
		var form = $(this);
		var prices = form.find('[name="prices"]').val()
		prices = JSON.parse(prices);
		
		var icount = form.find('[name="count"]').on('change input keypress', update)
		var icount3 = form.find('[name="count3"]').on('change input keypress', update)
		var icount14 = form.find('[name="count14"]').on('change input keypress', update)
		var itime = form.find('[name="time"]').on('change input keypress', update)

		var free = (itime.prop('tagName') == 'INPUT')
		form.on('change', 'select',update)
		update()

		itime.datetimepicker({
			locale: 'ru',
			format: 'LT',
			stepping: 10, 
			useCurrent:false
		});

		function update(){
			var time = itime.val().replace(/[^0-9:]/g, '')
			if(itime.val() != time)
				itime.val(time)
			if(time == ''){
				form.trigger('order:error', [L['orderform-error-time']])
				return;
			}
			if(! /^([01]?[0-9]|2[0-3]):[0-5][0-9]$/.test(time)){
				form.trigger('order:error', [L['orderform-error-ivalidtime']])
				return;
			}
			var count = parseInt(icount.val()) || 1;
			if(count == ''){
				form.trigger('order:error', [L['orderform-error-count']])
				return;
			}
			// кол-во детей
			var count3  =  parseInt(icount3.val())  || 0
			var count14 =  parseInt(icount14.val()) || 0
			var adults = count - count3 - count14;
			if(adults <= 0){
				form.trigger('order:error', [L['orderform-error-child']])
				return;	
			}
			

			//$child3 = $prices[7];
			//$child14 = $prices[8];
			var price = (count <= 6 && prices[count-1] != null) ? prices[count-1]: prices[6]
			var cost = adults*price
			if(count3)	cost += count3 * prices[7];
			if(count14)	cost += count14 * prices[8];
			
			var order = {time:time, free:free, man:count, child3: count3, child14: count14, cost: cost}
			var total = L['orderform-total']+': ' + cost +' ₽'
			var stock = form.find('[data-stock]:selected').data('stock') 
			var isOnStock = (count <= stock.stock);
			form.trigger('order:change', [order, total, isOnStock])

		}
	}
	function initFormEscort(){
		var form = $(this);
		var price = form.find('[name="price"]').val()
		var ilang = form.find('[name="lang"]').on('change', update)
		form.on('change', 'select',update)
		update()
		function update(){
			var order = {lang: ilang.val(), cost: price}
			var total = L['orderform-total']+': ' + price +' ₽'
			var stock = form.find('[data-stock]:selected').data('stock') 
			var isOnStock = (stock.stock > 0);
			form.trigger('order:change', [order, total, isOnStock])
		}
	}


	function talk(num, w1w2w5){
		num = num * 1;
		if(num == 0)
			return '';
		return '<b>' + num+'</b> ' + unit(num, w1w2w5)
	}

	console.log("init forms")
	$('.form-order form').each(initForm)
	$('.form-order-tour form').each(initTour)
	$('.form-order-excursion form').each(initExcursion)
	$('.form-order-guide form').each(initFormEscort)
	$('.form-order-translator form').each(initFormEscort)

	



})
// текстовые поля ввода с единицами измерения
// добавляем альтернативный текст с единицами, прячем основное поле
// при получении фокуса показываем основное поле, при потере фокуса альтернативное
$(function(){
	$("[data-unit]").each(init)
	function init(){
		var input = $(this);
		var data = input.data('unit')
		console.log(data)
		var alt = $('<input type="text" value="QQ">')
		var buffer = $('.input-buffer')

		
		input.hide()
		alt.insertBefore(input)
		updateText();

		alt.focus(function(){
			alt.hide()
			input.show().select().focus()
		})
		input.blur(function(){
			updateText();
			input.hide();
			alt.show()
		})
		function updateText(){
			var val = input.val().replace(/[^0-9]/g, '')
			if(val == '' || parseInt(val) < data.minval) 
				val = data.minval;
			input.val(val)
			var text  = val + ' '+unit(val, data.unit);
			if(data.extra)
				text += ' ' + data.extra 
			alt.val(text)
			buffer.text(text)
			alt.width(buffer.width())
		}



	}
})

function unit(num, w1w2w5){
	var w = w1w2w5.split('/')
	if(w.length == 1) w = [w1w2w5, w1w2w5, w1w2w5]
	var w1 = w[0], w2 = w[1], w5 = w[2] 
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


$(function(){
	$("select.dd").each(init)
	function init(){
		//console.log(this)
		var select = $(this).hide();
		var dd = $('<div class="dropdown">').insertAfter(select);
		var btn = $('<span class="dd-value" data-toggle="dropdown">').appendTo(dd)
		var ul = $('<ul class="dropdown-menu">').appendTo(dd)
		btn.css({cursor:'pointer'})

		var list = []
		select.find('option').each(function(i){
			var e = $(this),  text = e.text();
			var li = $('<li>').appendTo(ul)
			var a = $('<a>').attr('href', i).text(text).appendTo(li)
			list[i] = {
				text: text
			}
		})
		ul.on('click', 'a', function(e){
			e.preventDefault();
			var index = parseInt($(this).attr('href'))
			index = parseInt(index)
			console.log(index)
			select[0].selectedIndex = index 
			select.trigger('change')
			update()
		});
		function update(){
			var i = select[0].selectedIndex
			btn.text(list[i].text)
			var all =ul.children()
			all.removeClass('active');
			$(all[i]).addClass('active');
		}
		update();

	}
})

