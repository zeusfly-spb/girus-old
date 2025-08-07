/** Отображение визовых анкет */
$(function() {
	var template = $('.visa-template');
	var content = $('.visa-list').empty()
	var list = content.data('visa');

	for(var i = 0; i < list.length; i++){
		var visa = list[i];

		var div = template.clone().appendTo(content);
		var h = div.find('.panel-heading')
		h.find('.visa-number').text(i+1)
		h.find('.visa-country').text(visa.country_name)
		//.text('Анкета № '+(i+1)+', гражданство: '+ visa.country_name);
		var form = visa.form

		for(name in form)
		 	div.find('.v'+name).text(form[name])
	}
	

})