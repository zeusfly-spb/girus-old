/** Заполнение визовых анкет */
$(function() {
	

	var main  = $('.visa-order');


	var test_data = {
		"f1":"latino",
		"f2":"Sánchez",
		"f3":"Pedro",
		"f4":"24/12/74",
		"f5":"M",
		"f61":"123123-111",
		"f62":"24/12/19",
		"f63":"24/12/19",
		"f7":"smuggling",
		"f8":"tourist",
		"f9":"Double entry",
		"f10":"24/12/19",
		"f11":"24/12/19",
		"f121":"1",
		"f122":"24/12/19",
		"f123":"24/12/19",
		"f13":"mbtravel",
		"f14":"México-Moscow-México",
		"f151":"No",
		"f152":"-",
		"f161":"No",
		"f162":"-",
		"f17":"Pedro Gonzalez",
		"f18":"Isabel la Católica 246, Obrera, 06800 Ciudad de México",
		"f19":"México city",
		"f20":"+52 55 8596 8895",
		"f21":"No"
	};

	var state = {step: 0};

	var countryForm  =  new CountryForm(main.find('.step-country'));
	countryForm
		.back(function(){
			history.back();
		})
		.complete(function(result){
			console.log(result)
			var init = JSON.stringify(result);
			if(state.init != init){
				state.init = init;
				state.country = result.list;
				state.white = result.white;
				state.visa = [];
			}
			state.step = 1;	
			updateState()
		})

	var visaForm = new VisaForm(main.find('.step-visa'));
	visaForm
		.back(function(result){
			state.visa[state.step - 1] = result;
			state.step--;
			updateState()
		})
		.complete(function(result){
			state.visa[state.step - 1] = result;
			state.step++;
			updateState()
		})
		

	var submitForm  = new SubmitForm(main.find('.step-submit'));
	submitForm
		.back(function(){
			state.step--;
			updateState()
		})
		.complete(function(t){
			var data = [];
			for(var i = 0; i < state.country.length; i++){
				var visa = 	state.visa[i]
				visa.country = state.country[i].id;
				data[i] = visa;	
			}
			var form = main.find('form.submit');
			form.find('input').val(JSON.stringify(data));
			form[0].submit();
		})
	
	countryForm.reset();
	state1 = {
		step: 3,
		country: [{id: "1", name: "Австралия"},{id: "2", name: "Австрия"}],
		visa: [test_data, test_data],
		white: false
	}

	updateState();
	function updateState(){
		console.log('state', state)
		main.find('.step').hide();	
		var step = state.step;
		if(step == 0){
			countryForm.show()
		}else if(step <= state.country.length){
			var pos = step - 1;
			var data = state.visa[pos]
			visaForm.init(data, step, state.country.length, state.country[pos].name).show()
		}else{
			submitForm.init(state).show();
		}
		window.scrollTo(0, 0);
	}
		
	function SubmitForm(elem) {
		var self  = this;
		this.elem = $(elem)
		this.btnNext = elem.find('.step-next');
		this.btnBack = elem.find('.step-prev');

		this.init = function(data){
			var template = self.elem.find('.visa-template')
			
			var content = self.elem.find('.visa-list').empty()
			var count = data.country.length
			for(var i = 0; i < count; i++){
				var country = data.country[i];
				var div = template.clone().appendTo(content);
			
				//div.find('.panel-heading')
				//	.text('Анкета № '+(i+1)+', гражданство: '+ country.name);
				var h = div.find('.panel-heading')
				h.find('.visa-number').text(i+1)
				h.find('.visa-country').text(country.name)
				var visa = data.visa[i];
				console.log(visa)
				for(name in visa)
				 	div.find('.v'+name).text(visa[name])
			}

			var terms = $( data.white ? '.terms-white':'.terms-black').text();
			this.elem.find('.terms').empty().text(terms);
				
			
			return self;
		}
		
		this.btnNext.click(function(e){
			e.preventDefault()
			self.onComplete()
		})		

		this.btnBack.click(function(e){
			e.preventDefault()
			self.onBack();
		})	

		this.show = function(){
			self.elem.show();
			return self;
		}
		this.complete = function(callback){
			self.onComplete = callback;
			return self;
		}
		this.back = function(callback){
			self.onBack = callback;
			return self;
		}

	}
	
	

	function VisaForm(elem) {
		var self  = this;
		this.elem = $(elem)
		this.form = elem.find('form');
		this.btnNext = elem.find('.step-next');
		this.btnBack = elem.find('.step-prev');
		this.errormsg =  elem.find('.validation-error')


		
		this.fields = {
			f1:   {required: true},
			f2:   {required: true},
			f3:   {required: true},
			f4:   {required: true, format: 'dd/mm/yy'},
			f5:   {required: true, format: "radio"}, // radio
			f61:  {required: true},
			f62:  {required: true, format: 'dd/mm/yy'},
			f63:  {required: true, format: 'dd/mm/yy'},
			f7:   {required: true},
			f8:   {required: true},
			f9:   {required: true, format: "radio"}, // radio
			f10:  {required: true, format: 'dd/mm/yy'},
			f11:  {required: true, format: 'dd/mm/yy'},
			f121: {required: true},
			f122: {required: true, format: 'dd/mm/yy'},
			f123: {required: true, format: 'dd/mm/yy'},
			f13:  {required: true},
			f14:  {required: true},
			f151: {required: true, format: "radio"}, // radio
			f152: {required: true},
			f161: {required: true, format: "radio"}, // radio
			f162: {required: true},
			f17:  {required: true},
			f18:  {required: true},
			f19:  {required: true},
			f20:  {required: true},
			f21:  {required: true},
		}
		for(name in this.fields){
			var f = this.fields[name]
			if(f.format == 'dd/mm/yy'){
				var elem = this.form.find('#' + name)
				elem.datetimepicker({locale: 'ru',format: 'DD/MM/YY',  viewMode: 'years'});
			}
		}

		this.form.on('focus change', 'input,textarea', function(){
			$(this).closest('.form-group').removeClass('has-error')
			self.errormsg.hide();
		})
		this.getValues = function(){
			var list = self.form.serializeArray()
			//console.log(list);
			var vals = {};
			for(var i = 0; i < list.length; i++){
				var input = list[i];
				var val = input.value.trim();
				if(val.length > 0)
					vals[input.name] = val;
			}
			return vals;
		}
		this.validate = function(vals){
			var valid = true;
			for(name in self.fields){
				var val = vals[name]
				var field = self.fields[name]
				var error = null; 
				if(! val){
					if(field.required)
						error = 'required';
				}else{
					// check format
				}
				if(error){
					valid = false;
					self.form.find('label[for="'+name+'"]')
					.closest('.form-group')
					.toggleClass('has-error', error)
				}
			}	
			return valid;
		}
		this.btnNext.click(function(e){
			e.preventDefault()
			var vals = self.getValues();
			var valid = self.validate(vals);
			self.errormsg.toggle(! valid)
			if(valid)
				self.onComplete(vals)
		})		

		this.btnBack.click(function(e){
			e.preventDefault()
			self.onBack(self.getValues());
		})	

		this.elem.find('.form-reset').click(function(e){
			e.preventDefault()
			self.reset();
		})
		this.elem.find('.form-test').click(function(e){
			e.preventDefault()
			self.init(test_data);
		})


		this.init = function(vals, number, total, country){
			self.reset()
			self.elem.find('.visa-number').text(number)
			self.elem.find('.visa-country').text(country)
			var progress = total > 1 ? '('+number+' из '+total+')' : ''
			self.elem.find('.visa-progress').text(progress)
			
			if(vals){
				for(name in vals){
					var val = vals[name];
					var elem = self.form.find('[name="' + name + '"]');
					if(elem.prop('type') == 'radio'){
						elem = elem.filter('[value="' + val + '"]')
						elem.prop('checked', true);
					}else{
						elem.val(val)	
					}
				}
			}
			return self;
		}

		this.reset = function(){
			self.form[0].reset()
			self.errormsg.hide()
			return self;
		}
		this.show = function(){
			self.elem.show();
			return self;
		}
		this.complete = function(callback){
			self.onComplete = callback;
			return self;
		}
		this.back = function(callback){
			self.onBack = callback;
			return self;
		}

	}

	function CountryForm(elem) {
		var self  = this;
		this.elem = $(elem)
		this.select = elem.find('select');
		this.btnNext = elem.find('.step-next');
		this.btnBack = elem.find('.step-prev');
		this.agree = elem.find('.agree')

		this.blackList = {};
		$(this.select[0]).find('option').each(function(){
			var e = $(this)
			if(e.data('visa') != '1')
				self.blackList[e.val()] = true;
		})
		
		this.state = null;
		this.updateState = function(){
			var state = {list:[], white : true};
			self.select.each(function(){
				var e = $(this), id = e.val()
				if(! id) return;
				var name = e.find('option[value="'+id+'"]').text();
				state.list.push({id: id, name: name});
				if(id in self.blackList)
					state.white = false;
			})		
			self.state = state;
		} 
		this.select.change(function() {
			self.updateState();
			var state = self.state;
			var nonempty = state && state.list.length > 0;
			var total = self.elem.find('.form-group-count').toggle(nonempty)
			var terms = self.elem.find('.terms').toggle(nonempty)
			if(nonempty){
				total.find('.value').text(state.list.length);
				terms.find('.terms-white').toggle(state.white)
				terms.find('.terms-black').toggle(!state.white);
				self.agree.prop('checked', false);
			}
			self.toggleNext();
		})
		this.agree.change(function(){
			self.toggleNext();
		})

		this.toggleNext = function(){
			var nonempty = self.state.list.length > 0;
			var agree = self.agree.prop('checked');
			if(nonempty && agree){
				self.btnNext.removeAttr('disabled').attr('title', 'Перейти к заполнению анкеты');
			}else{
				var title = nonempty ? 'Подтвердите согласие с условиями' : 'Укажите страны';
				self.btnNext.attr('disabled','disabled').attr('title', title);
			}
		}


		this.btnNext.click(function(){
			self.onComplete(self.state)
		})		
		this.btnBack.click(function(e){
			e.preventDefault()
			self.onBack();
		})	

		this.reset = function(){
			self.select.each(function() {
				$(this).val('')
			})
			$(self.select[0]).trigger('change')
			return self;
		}
		this.show = function(){
			self.elem.show();
			return self;
		}
		this.complete = function(callback){
			self.onComplete = callback;
			return self;
		}
		this.back = function(callback){
			self.onBack = callback;
			return self;
		}
	}









})