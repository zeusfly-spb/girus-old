

// редактирование множественного выбора
$(function() {
	$('[data-list]').each(initList)

	function initList(){
		var elem = $(this);
		var val = elem.val()
		val = val == '' ? [] : JSON.parse(val)
		var data = elem.data('list')
		
		var emptyText = '<span class="empty">выбрать варианты</span>'
		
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
		}
		update();

		menu.on('click', 'a', function(e){
			e.preventDefault();
			console.log('a click')
			e.stopPropagation()
			var e = $(this).closest('li').toggleClass('selected');
			update();
			elem.trigger('change')
		})

		function update(){
			var ids = [], names = [];
			console.log('update')
			menu.find('li.selected a').each(function(){
				var d =  $(this).data();
				ids.push(d.id)
				names.push('<span>'+d.name+'</span>')
			})	
			if(ids.length > 0){
				elem.val(JSON.stringify(ids))
				value.empty().append(names.join(', '))
			}else{
				elem.val('[]')
				value.empty().append(emptyText)
			}
		}
	}
})



