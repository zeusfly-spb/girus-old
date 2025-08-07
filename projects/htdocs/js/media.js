

$(function(){
	(new Image()).src = '/img/progress.gif';
	var L = window.L || {};
	function initMedia(input, settings){
		input = $(input);


		var elem = $('<div class="media-input">').insertAfter(input);
		var background = $('<div class="media-background">').appendTo(elem);
		var view = $('<div class="media-view">').appendTo(elem);
		var ctls = $('<div class="media-ctls">').appendTo(elem);

		var empty = $('<div class="media-empty">').appendTo(elem);
		empty.text(L && L.selectfile ? L.selectfile : 'Выберите файл для загрузки')

		var drop = $('<div class="media-drop">').appendTo(elem);
		drop.text(L && L.dragfilehere ? L.dragfilehere : 'Перетащите файл сюда')

		var loading = $('<div class="media-loading">').appendTo(elem);
		loading.append('<div class="lds-rolling"><div></div></div>');




		var txt = (L && L.replacefile ? L.replacefile : 'Заменить файл')
		var btnLoad = $('<a class="btn btn-default btn-load" title="'+txt+'" ></a>').appendTo(ctls)
		btnLoad.prepend('<span class="glyphicon glyphicon-picture"></span> ')
		var btnRemove = null
		if(settings.removeImage){
			var txt = (L && L.deletefile ? L.deletefile : 'Удалить файл')
			var btnRemove = $('<a class="btn btn-default btn-remove" title="'+txt+'"></a>').appendTo(ctls).click(deleteMedia)
			btnRemove.prepend('<span class="glyphicon glyphicon-remove"></span> ')
		}

		
		var txt = (L && L.newtab ? L.newtab : 'Открыть в новой вкладке')
		var btnView = $('<a class="btn btn-default" title="'+txt+'"></a>').appendTo(ctls).click(viewMedia)
		btnView.prepend('<span class="glyphicon glyphicon-eye-open"></span> ')


		function skipEvent(e){
			e.preventDefault();
			e.stopPropagation();
		}
		var indrop = false;
		elem.on('dragenter', function(e){
				skipEvent(e);
				drop.show()
			})
			.on('dragleave', function(e){
				skipEvent(e);
				if(! indrop) drop.hide()
			})

		drop
			.on('dragover', skipEvent)
			.on('dragenter', function(e){
				skipEvent(e);
				indrop = true;
			})
			.on('dragleave', function(e){
				skipEvent(e);
				indrop = false;
				$(this).hide()
			})
			.on('drop', function(e){
				skipEvent(e);
				indrop = false;
				$(this).hide()
				var dt = e.originalEvent.dataTransfer
				var files = dt.files
				if(files.length > 0)
					saveImage(files[0])
				

			})
			


		function viewMedia(){
			window.open(getUrl(input.val()), '_blank');
		}



		var form = $('<form>').hide().appendTo(document.body)//.appendTo(ctls);
		var ifile = $('<input name="file" type="file" accept=".jpg, .jpeg, .png, .gif, .svg">').appendTo(form);
		ifile.change(function(){
			if(this.files.length)
				saveImage(this.files[0])
		})
		btnLoad.click(function(){
			ifile.click();
		})
		empty.click(function() {
			ifile.click();
		})
		

		function getUrl(image){
			return image.replace(/^(..)(..)/, '/media/$1/$2/');
		}

		function setImage(val){
			if(val == ''){
				input.val(val)
				input.trigger('media:changed')
				view.css('background-image', 'none');
				//background.css({left: 0, right: 0, top: 0,bottom: 0, width:'100%', height: '100%'})
				empty.show()
				return;
			}
			var url = getUrl(val);

			console.log('media load start')	
			var img = new Image();
			img.onload = function(){
				var w = img.width, h = img.height;
				var cw = view.width(), ch = view.height();
				var scale = Math.min(cw/w, ch/h);
				w = Math.round(w * scale);
				h = Math.round(h * scale);
				var t = (ch-h)/2, l = (cw-w)/2;

				view.css('background-image', 'url('+url+')');
				background.css({
					width: w,
					height: h,
					top: (ch-h)/2,
					left: (cw-w)/2
				})

				console.log('media load complete', w, h, cw, ch, scale)	

				//$('<img>', {src:url, width:w, height:h}).appendTo(view);

		
				input.val(val)
				input.trigger('media:changed')
				empty.hide()
				loading.hide();
			}
			img.onerror = function(){
				console.log('media load error')	
				lib.showAlert('Ошибка!', 'Не удалось загрузить изображение ' + val)
				loading.hide();
			}
			loading.show();
			img.src = url;
		}

		setImage(input.val())
		input.change(function(){
			setImage(input.val())
		})

		
		function deleteMedia(){
			$.getJSON('/imagemedia/delete/'+input.val())
			 .done(function(res){
			 	setImage('')
			 	input.trigger('media:changed')
			 })
			 .fail(function(error){
			 	lib.showAlert('Ошибка!', 'При удалении файла произошла ошибка')
			 })
		}
		
		var maxMB = 1.2;
		console.log("maxMB", maxMB)
		var accept = '<br>Можно загрузить файлы JPG, PNG, GIF или SVG размером не более '+maxMB+' Мб.'
		function saveImage(file){
			//name size type
			if(file.size > 1024*1024*maxMB) {
				lib.showAlert('Ошибка!', 'Слишком большой файл!'+accept)
				return;
			}
			if(! /\.(jpg|jpeg|png|gif|svg)$/i.test(file.name)){
				lib.showAlert('Ошибка!', 'Недопустимый тип файла!'+accept)
				return;
			}

			


			var fd = new FormData();
			fd.append('file', file)
			if(input.val())
				fd.append("last", input.val());
			
			if(settings.post)
				for(p in settings.post)
					fd.append(p, settings.post[p]);
			loading.show();
			console.log('media save start')	
			$.ajax({
				type: 'POST',
				url: '/imagemedia/add',
				data: fd,
				cache: false,
				contentType: false,
				processData: false,
			})
			 .done(function(res){
			 	loading.hide();
			 	try{
			 		res = JSON.parse(res) 
			 	}catch(e){
			 		res = {}
			 	}
		 		if(res.name){
		 			setImage(res.name);
		 			
		 		}else if(res.error){
			 		lib.showAlert('Ошибка!', res.error);
		 		}else{
		 			lib.showAlert('Ошибка!', 'При загрузке файла произошла ошибка')
		 		}

			 })
			 .fail(function(error){
			 	lib.showAlert('Ошибка!', 'При загрузке файла произошла ошибка')
			 	loading.hide();
			 })
		}
	}

	$.fn.inputMedia = function(options) {
		var settings = $.extend({
			removeImage:true
		}, options);
		

		this.each(function(){
			initMedia($(this), settings);
		});
		return this;
	};
	$('[data-media]').each(function(){
		$(this).inputMedia($(this).data('media'));
	})

	/******** плагин для списка картинок ********/

	function initMediaList(input, settings) {
		input = $(input);
		var list = $('<div class="media-list clearfix">').insertAfter(input);
		if(settings.cssClass)
			list.addClass(settings.cssClass)

		var btnAdd  = $('<div class="media-list-add">')
		 .appendTo(list);
		 $('<a class="btn btn-default"></a>').text(settings.btnAdd)
		 .appendTo(btnAdd)
		 .click(function function_name() {
		 	settings.addElement(insertElement);	
		 })

		function insertElement(data){
			var d = addElement(data).hide();
			list.trigger('change');
			d.find('.btn-load').click()
			setTimeout(function(){d.show()}, 1000)
		}

		function addElement(data){
			
			var d = $('<div class="media-list-item">').insertBefore(btnAdd)

			// кнопка удаления
			var bRemove = $('<a class="close">&times;</a>')
			.attr('title', settings.btnRemove)
			.appendTo(d)
			.click(function(){
				d.remove();
				list.trigger('change');
			});


			// картинка
			if(settings.imgLabel)
				$('<label>').text(settings.imgLabel).appendTo(d)

			var h = $('<input type="hidden" class="media-list-item-image">')
				.appendTo(d)
				.val(data? data.img : null)
				.inputMedia(settings)
	

			// форма с текстовыми полями
			var f = $('<div class="media-list-item-form">').appendTo(d);
			for(var i= 0; i < settings.form.length; i++){
				var e = settings.form[i];
				//$('<label>').text(e.label).appendTo(f)
				var tag = e.type == 'textarea' ? '<textarea>': '<input type="text">'
				$(tag)
					.addClass('media-list-item-name media-editable')
					.attr('name', e.name)
					.attr('placeholder', e.label)
					.appendTo(f)
					.val(data ? data[e.name] : null)
			}

			d.find('.btn-remove').off('click').on('click', function(e){
				console.log('media:removed', this)
				$(this).closest('.media-list-item').remove();
				list.trigger('change');
			})

			return d;
			
		}

		list.on('change media:changed', function(e){
			console.log("list changed: ", e.type)
			var res = []
			list.find('.media-list-item').each(function(argument) {
				var r = {}
				var hid = $(this).find('.media-list-item-image')
				var img = hid.val()
				if(img != '')
					r.img = img;
				$(this).find('.media-editable').each(function(){
					var name = $(this).attr('name')
					var val = $(this).val().trim();
					if(val != '')
						r[name] = val;
				})
				if(! $.isEmptyObject(r))
					res.push(r)
			})
			input.val(JSON.stringify(res))
		})
		var val = input.val();
		if(val != ''){
			val = JSON.parse(val) 
			for(var i =0; i < val.length; i++)
				addElement(val[i])
		}

		list.sortable({
			items: ".media-list-item",
			stop: function(event, ui){
				list.trigger('change')
			}
		});




	}
	$.fn.inputMediaList = function(options) {
		options = $.extend({
			titleLabel:'Текст:'
		}, options);		


		var settings = $.extend({
			titleLabel:'Текст:',
			btnAdd: (L && L.add ? L.add : 'Добавить'),
			btnRemove:'Удалить',
			removeImage: false,
			form:[
				{type:'text',name:'text', label:options.titleLabel}
			],
			addElement:function(addElement) {
				addElement();
			}
		}, options);
		this.each(function(){
			initMediaList($(this), settings);
		});
		return this;
	};

	$('[data-medialist]').each(function(){
		$(this).inputMediaList($(this).data('medialist'));
		
	})

})
