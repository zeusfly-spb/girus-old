/** Базовый набор утилит */


var lib = {};
var submit = false;

$(document).ready(function (){
	$('.switcher-wrapper>span:first-child').css('display', 'none');
	$('.phone-mask').mask('+7 (999) 999-99-99 ');

	let whatsappValue = localStorage.getItem('whatsapp');
	let nowDate = new Date();
	var showWhatsappThreshold = 60 * 60 * 3 * 1000, // 3 hours
			showWhatsappTimeout = 20 * 1000 // 20 sec

	if(!whatsappValue || nowDate.getTime() - new Date(Date.parse(whatsappValue)).getTime() > showWhatsappThreshold)
	{
		setTimeout(
			function() {
				var modals = $('.modal');
				for (let  i = 0; i < modals.length; i++) {
					if ($(modals.get(i)).css('display') === 'block') {
						return;
					}
				}
				localStorage.removeItem('whatsapp');
				$('#whatsapp-modal').modal();
			}, showWhatsappTimeout
		);

		localStorage.setItem('whatsapp', nowDate);
	}
});

$(document).scroll(function() {
	if ($(document).scrollTop() > $('header').height()) {
		$('.order-call-plate').show();
	} else {
		$('.order-call-plate').hide();
	}
});

// создать модальный диалог
lib.createModal = function (opt){
	var modal = $('<div class="modal fade" tabindex="-1" role="dialog">').appendTo(document.body);
	var dialog = $('<div class="modal-dialog" role="document">').appendTo(modal);
	var content = $('<div class="modal-content">').appendTo(dialog);
	var header = $('<div class="modal-header">').appendTo(content);
	$('<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>').appendTo(header);
	var h4 = $('<h4 class="modal-title">Modal title</h4>').text(opt.header).appendTo(header);
	var body = $('<div class="modal-body">').appendTo(content).append(opt.body);
	var footer = $('<div class="modal-footer">').appendTo(content);
	$('<button type="button" class="btn btn-default btn-close" data-dismiss="modal">Закрыть</button>').appendTo(footer);
	if(opt.buttons)
		for(var i = 0; i < opt.buttons.length; i++){
			var b = opt.buttons[i];
			b.class = b.class || 'btn-primary';
			var btn = $('<button type="button" class="btn" data-dismiss="modal"></button>')
				.addClass(b.class)
				.appendTo(footer)
				.text(b.text);
			if(b.click)
				btn.click(b.click)
		}
	modal.on('hidden.bs.modal', function(){
		modal.remove();
		if(opt.close) opt.close();
	});
	return modal;
};

// показать модальный диалог
lib.showModal = function (opt){
	var modal = this.createModal(opt);
	modal.modal();
	return modal;
};

lib.showAlert = function(header, body, close){
	this.showModal({
		header: header,
		body: body,
		close:close
	}).addClass('text-danger')
};

lib.showFlash = function(type, msg){
	type = type || 'info';
	var fmsg = $('<div class="alert ">').addClass('alert-'+type);
	fmsg.text(msg);
	fmsg.appendTo('.flash');
	fmsg.delay(2000).animate({ opacity: 0,  paddingTop: 0, paddingBottom: 0, height:0, marginBottom:0}, 1000, function() {
		this.remove()
	})
};

lib.showLoading = function(on){
	$('.loading').toggle(on)
};

// модальный диалог для выбора элдемента списка
lib.ModalList = function(title, list){
	this.modal = lib.createModal({
		header: title,
	}).addClass('modal-list');
	this.body = this.modal.find('.modal-body');
	this.empty = $('<div class="links-empty">Вариантов нет<div>').appendTo(this.body);
	for(var i = 0; i < list.length; i++){
		var p = list[i];
		$('<a>', {
			'data-dismiss':'modal',
			'data-link': JSON.stringify(p)
		}).text(p.name).appendTo(this.body);
	}
};

lib.ModalList.prototype.reset = function(filter){
	if(filter){
		var empty = true;
		this.body.find('a').each(function(){
			var a = $(this);
			var visible = filter(a.data('link'));
			a.toggle(visible)
			if(visible)
				empty = false;
		});
		this.empty.toggle(empty)
	}else{
		this.body.find('a').show();
		this.empty.hide()
	}
	return this;
};

lib.ModalList.prototype.show = function(onselect){
	if(onselect)
		this.body.one('click', 'a', function(e){
			e.preventDefault();
			onselect($(this).data('link'))
		});
	this.modal.modal();
	return this;
};

// таблицы с кнопой "далее"
$(function(){
	$(document).on('click','.table-continued .btn-next', function(e){
		e.preventDefault();
		var btn = $(this);
		var tbody = btn.closest('.table-continued').find('table tbody');
		var url = btn.attr('href');
		$.get(url)
		.done(function(res){
			res = $(res).find('.table-continued');
			res.find('table tbody tr').appendTo(tbody);
			var b = res.find('.btn-next');
			if(b.length)
				btn.replaceWith(b);
			else
				btn.remove();

		})
	})
});

// списки с кнопой "далее"
$(function(){
	$(document).on('click','.list-continued .btn-next', function(e){
		e.preventDefault();
		var btn = $(this);
		var body = btn.closest('.list-continued').find('ul');
		var url = btn.attr('href');
		$.get(url)
		.done(function(res){
			res = $(res).find('.list-continued');
			res.find('ul li').appendTo(body);
			var b = res.find('.btn-next');
			if(b.length)
				btn.replaceWith(b);
			else
				btn.remove();

		})
	})
});

lib.ALNUM = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";

lib.translit = function(text, save){
	var translit = {
		"Ё":"YO","Й":"I","Ц":"TS","У":"U","К":"K","Е":"E","Н":"N","Г":"G","Ш":"SH","Щ":"SCH","З":"Z","Х":"H","Ъ":"",
		"ё":"yo","й":"i","ц":"ts","у":"u","к":"k","е":"e","н":"n","г":"g","ш":"sh","щ":"sch","з":"z","х":"h","ъ":"",
		"Ф":"F","Ы":"I","В":"V","А":"A","П":"P","Р":"R","О":"O","Л":"L","Д":"D","Ж":"ZH","Э":"E","ф":"f","ы":"i","в":"v",
		"а":"a","п":"p","р":"r","о":"o","л":"l","д":"d","ж":"zh","э":"e","Я":"Ya","Ч":"CH","С":"S","М":"M","И":"I","Т":"T",
		"Ь":"","Б":"B","Ю":"YU","я":"ya","ч":"ch","с":"s","м":"m","и":"i","т":"t","ь":"","б":"b","ю":"yu"};

	if(save){
		return text.split('').map(function(c){
			return (c in translit) ? translit[c] : (save.indexOf(c) >=0 ? c : ' ');
		}).join("").trim().replace(/ +/g, '_');
	}else{
		return text.split('').map(function(c){
			return (c in translit) ? translit[c] : c;
		}).join("");
	}
};

$(function() {
	if($('.event-filters').length === 0)
		return;
	function filter(cls){
		if(cls){
			$('.event').addClass('filter-hide');
			$(cls).removeClass('filter-hide');
		}else{
			$('.event').removeClass('filter-hide');
		}
		$('.noreport').toggle($('.noreport .event:not(.filter-hide)').length > 0)
	}
	$('.filter-year').change(function (e){
		var id = $(this).val()
		filter(id ? '.year-'+id : null);
		$('.filter-spec').val('')
	});
	$('.filter-spec').change(function (e){
		var id = $(this).val()
		filter(id ? '.spec-'+id : null);
		$('.filter-year').val('')
	})
});

$(function(){
	$(document).on('click', '[data-href]', function(e){
		e.preventDefault();
		window.location = $(this).data('href');
	});
	$(document).on('click', '[data-href] a', function(e){
		e.stopPropagation();
	})
});

$(function(){
	$('.site-nav-open').on('click', function(e){
		e.preventDefault();
		$('.site-nav').addClass('open');
	});
	$('.site-nav-close').click(function(e) {
		$('.site-nav').removeClass('open');
	})
});

$(function() {
	$('[data-htmledit]').each(function (){
		lib.initHtmlEdit($(this), $(this).data('htmledit'))
	})
});

lib.initHtmlEdit = function(elem, opts){
	conf = {
		toolbarGroups: [
			{ name: "clipboard",   groups: [ "clipboard", "undo" ] },
			{ name: "editing",     groups: [ "find", "selection"] },
			{ name: "btnstyle",    groups: [ "btnstyle" ] },
			{ name: "paragraph",   groups: [ "list", "blocks", "align", "bidi" ] },
		],
		format_tags:'p;h2;h3',
		removePlugins: "elementspath",
		removeButtons: "Subscript,Superscript,Anchor,SpecialChar,PasteFromWord,PasteText,Table,HorizontalRule,Styles",
	};
	if(opts){
		if(opts.links) {
			conf.toolbarGroups.push({name: "links"});
			conf.toolbarGroups.push({name: "insert"});
			conf.toolbarGroups.push({name: "document", groups: ['mode']});
		}
	}

	var editor = CKEDITOR.replace(elem.get(0), conf);
	editor.on('change', function() {
	    elem.data("html", editor.getData()).trigger("change")
	});
	elem.data("html", editor.getData())
};

/* Show Search Input */

$(function (){
	$('.search-area, .search-area *').on('click', function(e){
		var siteSearch = $('.search-area');

		if(!siteSearch.hasClass('active')) {
			siteSearch.addClass('active').find('span').addClass('hidden');
			siteSearch.find('input').addClass('active').focus();
		}

		e.stopPropagation();
	});
});

/* Hide Search Input */

$(function () {
	$(document.body).on('click', ':not(.search-area, .search-area *)', function(){
		var siteSearch = $('.search-area');

		if(siteSearch.hasClass('active')) {
			siteSearch.removeClass('active').find('span').removeClass('hidden');
			siteSearch.find('input').removeClass('active');
		}
	});
});

/* Switch Map with Place's list */

$(function () {
	$('.switch input').on('change', function(){
		$('.switcher-wrapper>span, .sightmap, .sightmap-small, .sightmap-big, .sights').toggle();
	});
});

/* Select tab in Tabs 'n' Lists when it's a dropdown*/

$(function () {
    $('div.tabs .dropdown-menu').on('click', 'li', function(){
		var text = $(this).text();
		var tabLink = $('.tabs a');

        if(!tabLink.text() !== text) {
			var activeTab = $('ul.tabs li').filter(function(){
                return $(this).text() === text;
            });

            $('ul.tabs li').removeClass('active-tab');
            activeTab.addClass('active-tab');
            tabLink.text(text);
            self.FillList();
        }
    });
});

/* Select tab in Tabs 'n' Lists when it's a tabs*/

$(function (){
    $('ul.tabs').on('click', 'li', function(){
        if(!$(this).hasClass('active-tab')) {
            $('div.tabs a').text($(this).text());
            $('.tabs li').removeClass('active-tab');
            $(this).addClass('active-tab');
            self.FillList();
        }
    });
});

/* Fill list of hashtags */

function FillList(){
	var lists = $('.lists');
    lists.empty();

    for (var i = 0; i < 30; i++) {
		var span = $('<span>');
        span.text('#' + i);
        span.addClass('list-item');
        lists.append(span).append(' ');
    }
}

/* Hide All Modals except Buttons Group part*/

function hideAllModal(){
	$('.modal-buttons-group').show();
	$('.modal-enter-group, .modal-restore-group, .modal-register-group').hide();
}

/* Show Log In modal popup*/

function showEnter(userType){
	clearErrors();
	$('.modal-enter-group').show();
	$('.modal-buttons-group, .modal-restore-group, .modal-register-group').hide();

	if(userType)
		$('#user-type').val(userType);
}

/* Show Restore Password modal popup*/

function showRestore(){
	clearErrors();
	$('.modal-restore-group').show();
	$('.modal-enter-group, .modal-buttons-group, .modal-register-group').hide();
}

/* Show Register modal popup*/

function showRegister(userType){
	clearErrors();

	if(userType === undefined)
		userType = $('#user-type').val();
	else
		$('#user-type').val(userType);

	if(userType !== 'client')
		$('.company-field, .inn-field').show();
	else
		$('.company-field, .inn-field').hide();

	$('.modal-register-group').show();
	$('.modal-buttons-group, .modal-enter-group, .modal-restore-group').hide();
}

/* Show Help Find a Tour modal popup*/

function openHelpModal(){
	$('.modal-mail_or_call-group').show();
	$('.modal-email-group, .modal-call-group, .modal-success-group, .modal-warranties-group').hide();
}

/* Show Send an Email modal popup*/

function showEmail(){
	$('.modal-email-group').show();
	$('.modal-mail_or_call-group, .modal-call-group, .modal-success-group, .modal-warranties-group').hide();
}

/* Show Request a Call modal popup*/

function showCall(){
	$('.modal-call-group').show();
	$('.modal-email-group, .modal-mail_or_call-group, .modal-success-group, .modal-warranties-group').hide();
}

/* Show Success (Message Sent) modal popup*/

function showSuccess(type){
	$('.modal-success-group').show();
	$('.modal-email-group, .modal-call-group, .modal-mail_or_call-group, .modal-warranties-group').hide();

	if(type==='email') {
		$('.phone-link').show();
		$('.mail-link').hide();
	}
	else if (type==='phone')
	{
		$('.mail-link').show();
		$('.phone-link').hide();
	}
}

/* Show "Our warranties" text on the Help modal window */

function showWarranties(){
	$('.modal-warranties-group').show();
	$('.modal-email-group, .modal-call-group, .modal-mail_or_call-group, .modal-success-group').hide();
}

function expandProgram(){
	var target = $(event.target);
	var info;
	var programClass = 'program-info';
	var openedClass= 'opened';

	if(target.hasClass(programClass))
		info = target;
	else
		info = target.closest('.' + programClass);

	var text = info.find('.text');
	var border = info.parent().find('.program-border');

	if(info.hasClass(openedClass)) {
		info.removeClass(openedClass);
		border.css('background-position-x','-50%');
	}
	else {
		info.addClass(openedClass);
		border.css('background-position-x','50%');
	}

	text.toggle('fast');
}

function expandIncluded() {
	var target = $(event.target);
	var info;
	var programClass = 'included';
	var openedClass= 'opened';

	if(target.hasClass(programClass))
		info = target;
	else
		info = target.closest('.' + programClass);

	var text = info.find('.text');

	if(info.hasClass(openedClass))
		info.removeClass(openedClass);
	else
		info.addClass(openedClass);

	text.toggle('fast');
}

function expandNotIncluded() {
	var target = $(event.target);
	var info;
	var programClass = 'not-included';
	var openedClass= 'opened';

	if(target.hasClass(programClass))
		info = target;
	else
		info = target.closest('.' + programClass);

	var text = info.find('.text');

	if(info.hasClass(openedClass))
		info.removeClass(openedClass);
	else
		info.addClass(openedClass);

	text.toggle('fast');
}

function expandImportant() {
	var target = $(event.target);
	var info;
	var programClass = 'important';
	var openedClass= 'opened';

	if(target.hasClass(programClass))
		info = target;
	else
		info = target.closest('.' + programClass);

	var text = info.find('.text');

	if(info.hasClass(openedClass))
		info.removeClass(openedClass);
	else
		info.addClass(openedClass);

	text.toggle('fast');
}

function expandHotelInfo() {
	var target = $(event.target);
	var info;
	var openedClass = 'opened';
	var readMore = '.read-more';
	var readLeass = '.read-less';

	if (target.hasClass('hotel-info'))
		info = target;
	else
		info = target.parent();

	var text = info.find('.info-text');

	if (text.hasClass(openedClass)) {
		$(readLeass).hide();
		$(readMore).show();
		text.removeClass(openedClass);
	} else {
		$(readMore).hide();
		$(readLeass).show();
		text.addClass(openedClass);
	}
}

function expandFacts() {
	var target = $(event.target);
	var info;
	var openedClass= 'opened';
	var readMore = '.read-more';
	var readLeass= '.read-less';

	if(target.hasClass('facts'))
		info = target;
	else
		info = target.parent();

	var text = info.find('.fact');

	if(text.hasClass(openedClass)) {
		$(readLeass).hide();
		$(readMore).show();
		text.removeClass(openedClass);
	}
	else {
		$(readMore).hide();
		$(readLeass).show();
		text.addClass(openedClass);
	}
}

function clearErrors(){
	$('.error-field').empty();
}

/* Submition of login/register/restore form */

function beforeSubmit(type) {
	event.stopPropagation();
	event.stopImmediatePropagation();
	clearErrors();
	if (type === 'register') {
		ymGoal('registration')
	}
	var form = $('form.modal-' + type + '-group');
	var emailInput = form.find('.email-input');
	var email = $.trim(emailInput.val());
	var requestData;
	var passwordInput, password;
	var userType = $('#user-type').val();
	var url;

	fieldValidation('email', emailInput, email, form);
	email = email.replace('@', '%40');

	if(type === 'enter' || type === 'register') {
		passwordInput = form.find('.password-input');
		password = $.trim(passwordInput.val());
	}

	switch (type) {
		case 'enter':
			requestData = 'order=&email=' + email + '&password=' + password + '&LOGIN=1&type=' + userType;
			break;
		case 'register':
			var fioInput = form.find('.fio-input');
			var fio = $.trim(fioInput.val());
			var phoneInput = form.find('.phone-input');
			var phone = $.trim(phoneInput.val());
			var agreeInput = form.find('input.agree');
			var agree = form.find('input.agree').prop('checked') ? 1 : 0;
			fieldValidation('fio', fioInput, fio, form);
			fieldValidation('phone', phoneInput, phone, form);
			fieldValidation('agree', agreeInput, agree, form);
			var company = '';
			var inn = '';

			if(userType !== 'client')
			{
				var companyInput = form.find('.company-input');
				company = $.trim(companyInput.val());
				var innInput = form.find('.inn-input');
				inn = $.trim(innInput.val());
				fieldValidation('company', companyInput, company, form);
				fieldValidation('inn', innInput, inn, form);
			}

			var additionalData = userType !== 'client' ? 'orgname=' + company + '&inn=' + inn + '&' : '';
			email = email.replace('@', '%40');
			requestData = 'order=&' + additionalData + 'name=' + fio + '&email=' + email + '&phone=' + phone
				+ '&password=' + password + '&agree=' + agree + '&REGISTER=1&type=' + userType;
			break;
		case 'restore':
			requestData = 'order=&email=' + email + '&RESTORE=1&type=' + userType;
			break;
	}

	if(submit) {
		var submitError = $('.submit-error');

		switch (userType) {
			case 'client':
				url = '/ru/my';
				break;
			case 'seller':
				url = '/ru/seller/my';
				break;
			case 'partner':
				url = '/ru/partner/my';
				break;
		}

		event.preventDefault();
		$.ajax({
			type: 'POST',
			url: url,
			data: requestData,
			success: function (data) {
				var hasError = $(data).find('.has-error');

				if(hasError !== null && hasError !== undefined && hasError.length > 0)
					submitError.text(hasError.find('.help-block').text());
				else if(type !== 'enter') {
					var alertInfo = $(data).find('.alert-info');

					if(alertInfo !== null && alertInfo !== undefined && alertInfo.length > 0)
						$('.submit-success').text(alertInfo.text());
				}
				else if($('#no-redirect') === null || $('#no-redirect') === undefined || $('#no-redirect').length === 0)
					window.location.replace(url);
				else{
					var form = $('<form method="post">');
					var params = JSON.parse($('#no-redirect').val());

					for(name in params)
						$('<input type="hidden">').appendTo(form).attr({name:name, value: params[name]});

					var button = $('button').filter(function(){
						return $(this).attr('data-target') === '#booking-form-modal';
					});

					form.attr('action', urlBooking)
						.insertAfter(button)
						.submit();
				}
			},
			error: function () {
				console.log('login error');
			}
		});
	}
	else
		event.preventDefault();

	return false;
}

function fieldValidation(type, input, value, form)
{
	if(input.attr('required') === 'required') {
		var errorField = form.find('.' + type + '-error');

		switch(type) {
			case 'email':
				if (!$.trim(value)) {
					errorField.html('Введите адрес электронной почты');
					submit = false;
				}
				else if (invalidEmail(value)) {
					errorField.html('Введите корректный адрес электронной почты');
					submit = false;
				}
				else {
					errorField.empty();
					submit = true;
				}
				break;
			case 'fio':
				if (!$.trim(value)) {
					errorField.html('Укажите свое имя');
					submit = false;
				}
				else if (invalidName(value)) {
					errorField.html('Недопустимые символы. Только латинские и русские буквы, знаки: " \' ", " . ", " - " и пробел');
					submit = false;
				}
				else {
					errorField.empty();
					submit = true;
				}
				break;
			case 'company':
				if (!$.trim(value)) {
					errorField.html('Укажите название компании');
					submit = false;
				}
				else {
					errorField.empty();
					submit = true;
				}
				break;
			case 'inn':
				if (!$.trim(value)) {
					errorField.html('Укажите ИНН');
					submit = false;
				}
				else {
					errorField.empty();
					submit = true;
				}
				break;
			case 'phone':
				if (!$.trim(value)) {
					errorField.html('Укажите номер телефона');
					submit = false;
				}
				else if (invalidPhone(value)) {
					errorField.html('Укажите корректный номер телефона');
					submit = false;
				}
				else {
					errorField.empty();
					submit = true;
				}
				break;
			case 'agree':
				if(value === 1)
				{
					errorField.empty();
					submit = true;
				}
				else{
					errorField.html('Необходимо ваше согласие на обработку персональных данных');
					submit = false;
				}
				break;
		}
	}
	else
		submit = true;
}

function invalidName(value)
{
	var nameRegex = '^[a-zA-Zа-яА-Я]+(([\'. -])?[a-zA-Zа-яА-Я]*)*$';

	return !value.match(nameRegex);
}

function invalidEmail(value)
{
	var emailRegEx = new RegExp("^[-a-zA-Z0-9!#$%&'*+/=?^_`{|}~]+(?:\\.[-a-zA-Z0-9!#$%&'*+/=?^_`{|}~]+)*@(?:[a-zA-Z0-9]([-a-zA-Z0-9]{0,61}[a-zA-Z0-9])?\\.)*(?:aero|arpa|asia|biz|cat|center|com|coop|edu|gov|info|int|jobs|mil|mobi|museum|name|net|org|pro|tel|travel|[a-zA-Z][a-zA-Z])$");

	return !emailRegEx.test(value) || value.match(/@@/g) !== null && value.match(/@@/g).length > 1;
}

function invalidPhone(value)
{
	var phoneRegEx = new RegExp("^((8|\\+[0-9]+)[\\- ]?)?(\\(?\\d{3}\\)?[\\- ]?)?[\\d\\- ]{7,10}$");

	return !phoneRegEx.test(value);
}

function ymEach() {
	if (typeof window.ym !== 'function') {
		return
	}
	var args = Array.from(arguments);

	var keys = Object.keys(window);
	for (let i = 0; i < keys.length; i++) {
		var k = keys[i]
		if (k.indexOf('yaCounter') === 0) {
			var counter = Number(k.replace(/yaCounter/, ''))
			ym.apply(null, [counter].concat(args))
		}
	}
}

function ymGoal(goalName, params) {
	ymEach('reachGoal', goalName, params)
}

function ymHit(url) {
	ymEach('hit', url, { params: { title: document.title }})
}

function ymOnClick(e) {
	var cNode = e.target,
		rpath = [];
	while (cNode) {
		var ymTarget = $(cNode).data('ym-target');
		if (ymTarget) {
			rpath.push(ymTarget)
		}
		cNode = cNode.parentNode
	}
	if (!rpath.length) {
		return
	}
	rpath.push('click')
	var params = {},
			target = params,
			path = rpath.reverse();
	for (var i = 0; i < path.length - 1; i++) {
		var key = path[i];
		if (i < path.length - 2) {
			target[key] = {};
			target = target[key]
		} else {
			target[key] = path[path.length - 1]
		}
	}
	// ymEach('params', params)
}

$(function () {
	$(document.body).on('mousedown', ymOnClick).on('touchstart', ymOnClick)
})
