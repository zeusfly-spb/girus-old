/*
multi-lang inputs support


*/


$(function(){
	var mlforms = $('form[data-ml]');
	if(! mlforms.length) return;
	mlforms.each(initMlForm)



	function initMlForm() {
		var form = $(this).addClass('ml-form');
		var data = form.data('ml')
		var langs = data.langs;


		// инициализируем интерфейс
		createLangTabs(langs).prependTo(form);
		var fields = [];
		form.find('[data-ml]').each(function(){
			var e = createElement($(this), langs);
			e.render()
			fields.push(e)
		})
		// переключаем на первый по порядку язык
		setFormLang(form, langs[0])

		// обработка сабмита формы
		form.submit(function(evt){
			try{
				for(var i = 0; i < fields.length;  i++){
					var field = fields[i]
					if(! field.submit()){
						evt.preventDefault();
						evt.stopImmediatePropagation();
						return;
					}
				}
			}catch(e){
				evt.preventDefault();
				evt.stopImmediatePropagation();
				console.error(e)
				alert('Извнине, ошибка приложения.')
			}
		})
	}

	function createElement(input, langs) {
		var input = $(input);
		var type = input.data('ml').type
		switch(type){
			case 'text':     return new TextField(input, langs);
			case 'textarea': return new TextAreaField(input, langs);
			case 'html':     return new HtmlField(input, langs);
			case 'teaser':   return new TeaserField(input, langs);
			case 'program':  return new ProgramField(input, langs);
			default: throw("unexpected ml input type: ", type)
		}
	}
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
	// обработка вкладок языков над формой
	$(document).on('click', 'form[data-ml] > .nav > li > a', function (e) {
		e.preventDefault()
		var a = $(this), lang = a.text(), form = a.closest('form')
		setFormLang(form, lang)
	})

	// перелюкчение языка формы
	function setFormLang(form, lang){
		var cls = '.ml-'+lang
		form.find('.ml-tab').removeClass('active').filter(cls).addClass('active');
		form.find('.ml-toggle').hide().filter(cls).show();
		var data = form.data('ml')
		data.lang = lang
		form.data('ml', data)
	}
	// повторное перелюкчение языка формы
	// при динамическом добавлени языковых полей формы
	$(document).on('ml.formchanged', 'form', function (e){
		var form = $(this)
		setFormLang(form, form.data('ml').lang);
	})


	// абстрактное мультиязычное поле
	function Field(input, langs){
		this.langs = langs;
		this.input = $(input);
		this.value = input.val();


		this.label = input.closest('.form-group').find('label')
		this.name = this.label.text()
		this.required = this.label.hasClass('required')

		this.getName = function(lang) {
			return this.name +' ('+lang+')'
		}


		// отрисовка поля, добавиьт UI рядом с input
		this.render = function(){
			throw "Not implemented"
		}
		// обработка поля, собрать данные в input
		// если успешно, возвращает true
		// ошибки показывает, и возвращает false
		this.submit = function(){
			throw "Not implemented"
		}
	}

	// базовое мультиязычное поле для всех простых случаев (кроме программы\)
	function SimpleField(input, langs){
		Field.call(this, input, langs);
		this.label.remove()

		// возвращает JQuery с полем (или набором полей)
		// вызывается для каждого языка
		this.createField = function(){
			throw "Not implemented"
		}
		// извлекает данные из поля (набора полей)
		// вызывапется для каждого языка
		this.getFieldValue = function(field){
			throw "Not implemented"
		}
		// Парсит input value и возвращает {ru: ... en: ...}
		this.parseMlValue = function (val){
			if(val[0] === '{')
				return JSON.parse(val)
			value = {}
			if(val.length){
				var lang = this.langs[0];
				if(this.langs.indexOf('ru'))
					this.langs[0] = 'ru'
				value[lang] = val
			}
			return value;
		}

		// показать ошибку
		this.showInputError = function (lang, field){
			var msg = 'Необходимо заполнить поле '+this.getName(lang);
			lib.showAlert('Ошибка!',  msg, function(){
				setFormLang(field.closest('form'), lang);
				field.focus()
				//field[0].scrollIntoView()

			})
		}
		// рендеринг для всех языков
		this.fields = []
		this.render = function(){
			var val = this.parseMlValue(this.value)
			for(var i = 0; i < this.langs.length; i++){
				var lang = this.langs[i];
				var label =$('<label>').text(this.getName(lang))
				var field = this.createField(val[lang])
				$('<div>').addClass('ml-toggle ml-' + lang)
					.append(label).append(field)
					.insertAfter(this.input)
				this.fields.push(field)
			}
		}
		// обработка при сабмите
		this.submit = function(){
			var res = {};
			for(var i = 0; i < this.langs.length; i++){
				var lang = this.langs[i],
					field = this.fields[i],
					val = this.getFieldValue(field);
				if(val == '' && this.required){
					this.showInputError(lang, field)
					return false;
				}
				res[lang] = val
			}
			this.input.val(JSON.stringify(res))
			return true;
		}
	}

	// однострочный текст
	function TextField(input, langs){
		SimpleField.call(this, input, langs);
		this.createField = function(val){
			return  $('<input type="text" class="form-control">').val(val)
		}
		this.getFieldValue = function(field){
			return field.val().replace(/\s+/g, ' ').trim()
		}
	}

	// многострочный текст
	function TextAreaField(input, langs){
		SimpleField.call(this, input, langs);
		this.createField = function(val){
			return  $('<textarea rows="5" cols="80" class="form-control">').val(val);
		}
		this.getFieldValue = function(field){
			return field.val()
				.replace(/\s*[\r\n]+\s*/g, '\n')
				.replace(/ +/g, ' ')
				.trim()
		}
	}
	// html
	function HtmlField(input, langs){
		SimpleField.call(this, input, langs);
		this.createField = function(val){
			var field = $('<textarea rows="5" cols="80">').val(val)
			initHtmlEdit(field)
			return field
		}
		this.getFieldValue = function(field){
			console.log(
				'get field value',
				field.data('html'),
				clearHtml(field.data('html'))
			)
			return clearHtml(field.data('html'))
		}
	}
	// тизер
	function TeaserField(input, langs){
		SimpleField.call(this, input, langs);
		this.createField = function(val){
			var placeholder="введите текст"
			var lines = val  ? val.split('\n') : []
			var ul = $('<ul class="input-lines">')
			var first = null;
			for(var j = 0; j < 5; j++){
				var e = $('<input type="text">')
					.val(lines[j])
					.attr('placeholder', placeholder)
				$('<li>').append(e).appendTo(ul)
				// first ||= e;
			}
			ul.focus = function(){
				first.focus()
			}
			return ul;
		}
		this.getFieldValue = function(field){
			var lines = []
			field.find('input').each(function(){
				var v = $(this).val().replace(/\s+/g, ' ').trim()
				if(v != '') lines.push(v)
			})
			return lines.join('\n')

		}
	}
	// программа - особый сложный случай
	function ProgramField(input, langs){
		Field.call(this, input, langs);
		this.render = function(){
			var langs = this.langs;
			var value = this.value ? JSON.parse(this.value): [];

			this.root = $('<div>').insertAfter(this.input)
			var program = $('<div class="input-program">').appendTo(this.root)
			var number = 1;

			if(value.length){
				for(var i = 0; i < value.length; i++)
					createDay(value[i]).appendTo(program)
			}else{
				createDay({}).appendTo(program)
			}
			// ссылка добавить ункт программы
			$('<a href="#"></a>')
				.appendTo(this.root)
				.text("Добавить пункт программы")
				.click(function(e){
					e.preventDefault();
					createDay({}).appendTo(program)
					$(this).trigger("ml.formchanged")
				})

			function createDay(obj){
				var vimage = obj.img || ''
				var vtitle = obj.title || {}
				var vtext = obj.text || {}

				if(typeof vtitle === 'string') vtitle = {'ru': vtitle}
				if(typeof vtext === 'string') vtext = {'ru': vtext}
				var row = $('<div class="clearfix day">')
				var idiv = $('<div class="image">').appendTo(row);
				var img = $('<input type="hidden" class="img">')
					.val(vimage)
					.appendTo(idiv)
					.inputMedia();

				var header = 'Пункт программы № '+(number++);

				for(var i = 0; i < langs.length; i++){
					var lang = langs[i];

					var info = $('<div class="info">')
						.addClass('ml-toggle ml-' + lang)
						.appendTo(row);

					$('<label>').text(header+' ('+lang+')').appendTo(info)
					var ititle = $('<input type="text" class="form-control"  placeholder="Заголовок">')
						.val(vtitle[lang])
						.appendTo(info)
					var itext = $('<textarea class="form-control text" placeholder="Текст"></textarea>')
						.val(vtext[lang])
						.appendTo(info)
					initHtmlEdit(itext)
				}
				return row;
			}
		}

		/*
		Проверяем каждый пункт отдельно.
		Если ничего не заполнено, пропускаем его.
		Если хоть что-то заполнено, то требуем заолнения всех полей
		Кроме картинки, она необязательна (но если указаная, тексты должны быть).
		*/

		this.submit = function(){
			var langs = this.langs
			var list = [], error = null;
			this.root.find('.day').each(function(n){
				var day = $(this)
				var img = day.find('.img').val()
				var d = {img: img, title: {}, text: {}}
				// наличие запоненных полей
				var fill = !! img;
				// первое пустое поле
				var empty = null;
				day.find('.info').each(function(i){
					var info = $(this);
					var ititle = info.find('input')
					var itext = info.find('textarea')
					var lang = langs[i]
					var title = ititle.val().replace(/\s+/g, ' ').trim()
					var text = clearHtml(itext.data('html'))
					if(title != ''){
						d.title[lang] = title
						fill = true;
					}else if(! empty){
						empty = {lang: lang, name: 'Заголовок', field: ititle}
					}
					if(text != ''){
						d.text[lang] = text
						fill = true;
					}else if(! empty){
						empty = {lang: lang, name: 'Текст', field: itext}
					}
					// при ошибке завершаем цикл
					if(fill && empty)
						return false;
				})
				if(fill){
					// при ошибке завершаем цикл
					if(empty){
						error = empty;
						error.part = 'Пункт программы № '+(n+1);
						return false;
					}
					// заполнено правильно
					list.push(d)
				}
			})
			if(error){
				var msg = 'Необходимо заполнить поле ' + error.part + ', ' + error.name + ' ('+error.lang+')';
				var form  = this.root.closest('form')
				lib.showAlert('Ошибка!', msg, function(){
					setFormLang(form, error.lang);
					error.field.focus()
					//field[0].scrollIntoView()
				})
				return false;
			}
			console.log(list);
			this.input.val(JSON.stringify(list))
			return true;

		}
	}

	// вспомогателные методы
	function initHtmlEdit(elem){
		elem.data("html", elem.val())
		conf = {
			toolbarGroups: [
				{ name: "clipboard",   groups: [ "clipboard", "undo" ] },
				{ name: "editing",     groups: [ "find", "selection"] },
				{ name: "btnstyle",    groups: [ "btnstyle" ] },
				{ name: "paragraph",   groups: [ "list", "blocks", "align", "bidi" ] },
			],
			toolbar: [[
				'Bold', 'Italic', 'Link', 'Unlink', '-',
				'H2', 'NumberedList', 'BulletedList', 'Blockquote', '-',
				'Source'
			]],
			format_tags:'p;h2;h3',
			removePlugins: "elementspath",
			removeButtons: "Subscript,Superscript,Anchor,SpecialChar,PasteFromWord,PasteText,Table,HorizontalRule,Styles",
		}
		var editor = CKEDITOR.replace(elem.get(0), conf);
		editor.on('change', function() {
		    elem.data("html", editor.getData()).trigger("change")
		});
	}
	function clearHtml(val){
		return val.replace(/&nbsp;/g, ' ')
			// .replace(/> +/g, '>')
			// .replace(/ +</g, '<')
			.replace(/\s+/g, ' ')
			.replace(/<p><\/p>/g, '')
			.trim();
	}
})

