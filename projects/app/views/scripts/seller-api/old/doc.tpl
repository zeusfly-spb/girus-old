<h1>Апи кабинета поставщика</h1>

<h2>Общая информация</h2>
<p>Апи реализовано на основе протокола 
<a href="https://www.jsonrpc.org/specification" target="_blank">JSON-RPC 2.0</a>.
<p>Поддерживаются именованные параметры методов, параметры передаются как объект. 
Поддерживаются передача позиционных параметров (массив), но не рекомендуется к использованию.
Поддерживаются пакетные запросы (batches), рекомендуются к использованию, если нужно вызвать несколько методов одновременно.
Поддерживаются уведомления (notifications), но не рекомендуются к использованию.

<p>Запрос отправляется методом POST на адрес 
<code>/ru/seller/api</code>.

<p>До отправки запроса необходимо пройти аутентификацию в кабинете поставщика.
При отсутствии авторизованной сессии Апи возвращает HTTP код <code>401 Unauthorized</code>.
При получении кода 401 следует показать пользователю соответствующее 
сообщение со ссылкой на страницу входа в кабинет поставщика.
<p>В случае технического сбоя сервер может вернуть ошибку <code>500 Internal Server Error</code>

<p>Возможные ошибки jsonrpc:
<table class="table">
  <tr><td>-32700</td><td>Ошибка формата json</td></tr>
  <tr><td>-32600</td><td>Ошибка формата запроса jsonrpc</td></tr>
  <tr><td>-32601</td><td>Метод не найден</td></tr>
  <tr><td>-32602</td><td>Ошибочные параметры метода</td></tr>
  <tr><td>-32603</td><td>Технический сбой при вызове метода</td></tr>
  <tr><td>код > 0</td><td>Ошибка бизнес-логики</td></tr>
</table>

<p>Ошибка -32603 указывает на технический сбой сервера, пользователю необходимо отобразить сообщение "Сервис временно недоступен".
Остальные ошибки с отрицательным кодом указывают на неверно сформированный запрос, предназначены для отладки, и никогда не дожны возникать при правильной работе клиента Апи. 
<p>Ошибки бизнес-логики связаны с конкретными методами, и перечислены в их описании.
Эти ошибки содержат сообщение, котрое необходимо показать пользователю.


<p>Параметры запроса должны удовлетворять  требованиям, указанным в описании методов.
Если параметры формируются на основе пользовательского ввода, 
приложение должно до отправки запроса проверить введенные данные,
и при наличии ошибок ввода сообщить о них пользователю.
<p>По умолчанию все параметры методов и поля объектов являются обязательными, 
а значения параметров, полей объектов и элементов массивов не могут быть null, 
если в описании метода не указано иное.
<p>Тип значения проверяется строго. Например, для числовых параметров использовать стролковые значения недопустимо. 
<p>Типы boolean, integer, double, object и array соответствуют стандартным типам json.
Типами decimal, date и datetime обозначены строки специального формата.
<p>Для всех строковых значений перед отправкой запроса следует 
удалять пробельные символы в начале в конце строки. 
Длина и формат строки проверяется без этих символов.


<h2>Методы Апи</h2>
<div class="endpoint"></div>

<a class="top" href="#" title="В начало страницы">
	<i class="fas fa-arrow-circle-up"></i>
</a>

<div id="testModal" class="modal fade" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title">Тест Апи</h4>
      </div>
      <div class="modal-body">
        <textarea class="form-control request" class="request"></textarea>
        <p class="btn-send-wrapper">
        	<a href="#" class="btn btn-primary btn-send">Отправить</a>
        </p>
        <pre class="response"></pre>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">
        	Закрыть
        </button>
      </div>
    </div>
  </div>
</div>


<script><?php $this->jsStart(); ?>

if (!String.prototype.encodeHTML) {
	String.prototype.encodeHTML = function () {
		return this
		.replace(/&/g, '&amp;')
		.replace(/</g, '&lt;')
		.replace(/>/g, '&gt;')
		.replace(/"/g, '&quot;')
		.replace(/'/g, '&apos;');
	};
}

$(function(){
	var endpoint = $('.endpoint')

	endpoint.on('click', '.btn-test', function(e){
		e.preventDefault();
		var sample = $(this).data('sample')
		showModeal(sample)
	})

	function showModeal(sample){
		$('.request').val(sample)
		$('.response').text('')
		$('#testModal').modal('show')
	}

	$('#testModal').on('click','.btn-send', function(e){
		e.preventDefault();
		var req = $('.request').val().trim();
		$('.response').text('Отправка запроса ...')
		$.ajax({
			method: "POST",
			url: "/ru/seller/api",
			data: req,
			dataType: "text"
		})
		.fail(function(xhr, text, error) {
			$('.response').text("Ошибка:\n" + text + "\n" + error);
		})
		.done(function(res) {
			$('.response').text(res)
		})
		
	})

	$.ajax({
		method: "GET",
		url: "/ru/seller/api/schema",
		dataType: "json"
	})
	.done(renderSchema)
	.fail(function(xhr, text, error) {
		alert("Ошибка:\n" + text + "\n" + error);
	})

		


	function renderSchema(schema){
		var tok = $('<ol>').appendTo(endpoint)
		var key = 0;
		for(p in schema.methods){
			var method = schema.methods[p]
			key++;
			$('<li>').append($('<a href="#m'+key+'">').text(method.name)).appendTo(tok) 
			$('<a name="m'+key+'">').appendTo(endpoint) 
			renderMethod(method).appendTo(endpoint)
		}
	}
	function renderMethod(method) {
		var div = $('<div class="method">')
		$('<h3>').text(method.name).appendTo(div)
		if(method.description)
			 $('<div class="description">').text(method.description).appendTo(div)

		if(method.params.length){
			var table = $('<table class="table params">').appendTo(div)
			$('<caption>Параметры метода</caption>').appendTo(table)
			var tbody = $('<tbody class>').appendTo(table)
			method.params.forEach(function(item){
				renderParam(item).appendTo(tbody);
			})
		}else{
			$('<div class="text-muted">')
			.append("Параметры  метода отсутствуют.")
			.appendTo(div)
		}
		var table = $('<table class="table params">').appendTo(div)
		$('<caption>Результат:</caption>').appendTo(table)
		var tbody = $('<tbody class>').appendTo(table)
		renderParam(method.result).appendTo(tbody);
	
		var req_sample = sampleRequest(method);
		var res_sample = sampleResponse(method);		

		$('<div class="sample">')
		.append($('<div class="">Пример запроса</div>'))
		.append($('<pre>').text(req_sample))
		.appendTo(div)

		$('<div class="sample">')
		.append($('<div class="">Пример ответа</div>'))
		.append($('<pre>').text(res_sample))
		.appendTo(div)

		var a = $('<a href="#" class="btn btn-default btn-test">')
			.text("Тест")
			.data("sample", req_sample) 
		$('<div class="text-right">').append(a).appendTo(div)

		return div;
	}
	function renderParam(param){
		if(! param){
			console.warn("empty param");
			return $('<tr>')
		}
		var tr = $('<tr valign="top">')
		$('<th  class="name" width="1%">').text(param.name).appendTo(tr)
		var td = $('<td class="">').appendTo(tr)
		renderParamType(param).appendTo(td)
		return tr;
	}

	function renderRange(param, minkey, maxkey, name){
		var min  = param[minkey], max = param[maxkey]
		if(minkey in param && maxkey in param){
			if(min == max)
				return name + " <code>= "+ min + '</code>';
			else
				return name + " <code>"+min + " .. " + max + '</code>';
		}
		if(minkey in param)
			return name + " <code>&gt;= "+min+'</code>'
		if(maxkey in param)
			return name + " <code>&lt;= "+max+'</code>'
		return null;

	}

	function renderParamType(param){
		var data = $('<div class="data">')
		var type = param.type;
		if(type == 'array')
			type += '['+param.item.type+']';
		$('<span class="type">').text(type).appendTo(data)
		var opt = []
		if(! param.required) opt.push("не обязательно")
		if(param.nullable) opt.push("может быть null")

		var o = renderRange(param, 'min', 'max', '')
		if(o != null) opt.push(o)
		var o = renderRange(param, 'minlen', 'maxlen', 'длина')
		if(o != null) opt.push(o)
		

		if(param.regex){
			var r = param.regex;
			if(r.startsWith('/^') && r.endsWith('$/'))
				r  = r.substring(2, r.length - 2) 
			opt.push("<code>" + r + '</code>')	
		}
		
		if(param.enum){
			var vals = []
			param.enum.forEach(function(item){
				vals.push('<code>"'+item+'"</code>')
			})
			opt.push("значения: " + vals.join(" "))
		}
		if(param.uniq) opt.push("значения уникальны")

		/*
		var constr = {'regex':'формат'}
		for(key in constr)
			if(key in param)
				opt.push(constr[key] + ": " + param[key])
		*/
		
		opt.forEach(function(text){
			$('<span>').append(text).appendTo(data)
		})
		if(param.description)
			 $('<div class="description">').text(param.description).appendTo(data)

		switch(param.type){
			case 'object':
				$('<div class="text-muted">Поля объекта:</div>').appendTo(data)
				var sub = $('<div class="sub">').appendTo(data)
				var table = $('<table class="table params">').appendTo(sub)
				var tbody = $('<tbody class>').appendTo(table)
				param.props.forEach(function(item){
					renderParam(item).appendTo(tbody);
				})
				break;
			case 'array':
				var sub = $('<div class="sub">').appendTo(data)
				var pdiv = renderParamType(param.item).appendTo(sub);
				$('<span class="text-muted">Элемент массива:</span>').prependTo(pdiv)
				break;
		}
		if(param.validators){
			param.validators.forEach(function(v){
				$('<div class="validator">'+v.description+'</div>').appendTo(data)
			})
		}
		return data;
	}


	function sampleRequest(method){
		var req = {"jsonrpc":"2.0",  "method": method.name, "id":1}
		if(method.params.length){
			req.params = {}
			method.params.forEach(function(param){
				req.params[param.name] = sampleValue(param)
			})
		}
		return JSON.stringify(req, null, "  ")
	}
	function sampleResponse(method){
		if(! method.result){
			console.warn("empty result");
			return "";
		}
		var res = sampleValue(method.result);
		return JSON.stringify(res, null, "  ")	
	}

	function sampleValue(param){
		if(param.example)
			return param.example;
		switch(param.type){
			case 'string': 
				if(param.enum)
					return param.enum[0];
				return 'text';
			case 'boolean': return true;
			case 'integer': return param.min || 1;
			case 'double': return param.min || 1.0;
			case 'decimal': return (param.min || 1).toFixed(2);
			case 'date': return '2001-01-01';
			case 'datetime': return '2001-01-01 01:01:01';
			case 'array': 
				var r = [];
				var len = param.minlen || 1
				for(var i = 0; i < len; i++)
					r.push(sampleValue(param.item))
				return r;
			case 'object':
				var r = {};
				param.props.forEach(function(prop){
					r[prop.name] = sampleValue(prop)
				})
				return r;
			default:
				return "Unexpected type: " + param.type
		}
	}
})

<?php $this->jsEnd(); ?></script>
<style>
h1{ font-size: 26px;}
h2{ font-size: 22px;}
h3{ font-size: 18px;}
.method .title{
	font-size: 22px;
}
.endpoint .name{
	color:  #777
}
.endpoint .description{
	color:  #777;
	font-style: italic;		
}
.endpoint .type{ 
	color: #31708f; 
	color: #337ab7; 
}
.endpoint .data span + span::before{
	content:  ", ";
}
.endpoint .data span + span.type::before{
	content:  " ";
}
.endpoint .sub{
}
.endpoint .validator::before{
	content:  " * ";

}

.btn-send-wrapper{
	margin: 10px 0;
	text-align: right;
}
.request, .response{
	font-family:  Menlo, Monaco, Consolas, "Courier New", monospace;
	font-weight: 500;
	font-weight: normal;
	background: #fff;
	min-height: 300px;
	height: 300px;
}
.response{
	overflow-y: auto;
}

.top{
	display: block;
	width: 50px;
	height: 50px;
	font-size: 50px;
	line-height: 50px;
	opacity: 0.5;
	position: fixed;
	right:25px;
	bottom:25px;
}

.top:hover{
	opacity: 1;
}

</style>