<?php
$node = $this->node;
//echo '<pre>';print_r($node);echo '</pre>';
$url = $this->url([], 'admin_text');
?><ol class="header">
	<li><a href="<?= $url ?>">Перевод</a></li><?php
	$path = [];
	$count = count($node->names);
	for($i = 0; $i < $count; $i++){
		$name = $node->names[$i];
		if($i + 1 == $count){
			?><li><?= $name  ?></li><?php
		}else{
			$path[] = $node->keys[$i];
			$key = implode('-', $path);
			?><li><a href="<?= $url.'#'.$key ?>"><?= $name  ?></a></li><?php
		}
	}
?></ol>
<p>Русский вариант текста обязательный  к заполнению
<?php
if($node->type == 'number'){
	?><br>Для числительных нужно запонять три поля, соответствующие числам 1, 2 и 5.
	<br>Например:  1 <i>билет</i>, 2 <i>билета</i>, 5 <i>билетов</i>
	<?php
}else if($node->type == 'months'){
	?><br>Полные названия месяцев через пробел, начиная с января<?php
}else if($node->type == 'seasons'){
	?><br>Полные названия сезонов через пробел, начиная с зимы<?php
}else if($node->type == 'wdays'){
	?><br>Краткие  названия дней недели  через пробел, начиная с понедельника<?php

}


?><div class="form-edit"><?= $this->form; ?></div>
<p class="text-muted">
	Код: <?= $node->id ?><br>
	<code><?= "&lt;?= L('".$this->node->id."') ?&gt;"?></code>
</p>
<style>
	code{color: #009;background: none;}
</style>
<?php



?><script><?php $this->jsStart(); ?>
$(function(){
	var form = $('.form-edit form')
	form.find('textarea').each(function(){
		this.style.height = 'auto';
		this.style.height = (this.scrollHeight + 5)+'px';
	})

	var numbers = form.find('[data-number]')
	numbers.each(initNumber)
	function initNumber(){
		console.log("initNumber",this)
		var input = $(this), val = input.val();
		var vals = val.length ? val.split('/') : ['','',''];
		var count = [1, 2, 5];
		var line = $('<div class="number row">').insertAfter(input);
		for(var i = 0; i < 3; i++){
			var cell = $('<div class="col-md-4">').appendTo(line);
			var group = $('<div class="input-group">').appendTo(cell);
			$('<span class="input-group-addon"></span>')
				.appendTo(group)
				.text(count[i])
			$('<input type="text" class="form-control">')
				.appendTo(group)
				.val(vals[i])
				.addClass('w'+count[i])
		}
		
	}
	if(numbers.length)
		form.submit(function(e){
			var error = null;
			numbers.each(function(){
				var input = $(this),
					lang = input.attr('name'),
					group = input.closest('.form-group'),
					w1 = group.find('.w1').val(), 
					w2 = group.find('.w2').val(), 
					w5 = group.find('.w5').val() 
				console.log(lang, w1, w2, w5)
				var allEmpty  = (w1.length + w2.length + w5.length == 0)
				var anyEmpty  = (w1.length * w2.length * w5.length == 0)
				if(anyEmpty && lang == 'ru'){
					error = "Все три поля на русском языке (RU) обязательны к запонению";
					return false;
				}
				if(allEmpty){
					input.val('');
					return;
				}
				if(anyEmpty){
					error = "Необходимо либо заполнять все три поля, либо все три оставить пустыми";
					return false;
				}					
				input.val(w1+'/'+w2+'/'+w5)
			})
			if(error){
				e.preventDefault()
				lib.showAlert('Ошибка!', error)
			}
		})

	var inputs = form.find('[data-type="months"]')
	if(inputs.length)
		initListForm(form, inputs, 12)
	var inputs = form.find('[data-type="wdays"]')
	if(inputs.length)
		initListForm(form, inputs, 7)


	function initListForm(form, inputs, count){
		form.submit(function(e){
			var error = null;
			inputs.each(function(){
				var input = $(this),
				val = input.val().trim().replace(/\s+/g, ' ')
				input.val(val)
				if(val.length  == '')
					return;
				if(val.split(/ /).length != count){
					error = true;
					return false;
				}
			})
			if(error){
				e.preventDefault()
				lib.showAlert('Ошибка!', 'Необходимо ввести '+count+' строк, разделитель пробел')
			}

		})
	}


			

})
<?php $this->jsEnd(); ?></script><?php
