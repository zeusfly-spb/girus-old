<?php

if(empty($this->visa)){
	?><ol class="header"><li>Визы</li></ol>
	<p>Заявка не найдена<?php
	return;
}

$l = $this->visa;
$id = $l->ord;
?><ol class="header">
	<li><a href="<?= $this->url([], 'admin_visa')?>">Визы</a></li>
	<li>Заявка № <?= $id ?></li>
</ol><?php



function line($name, $value){
	?><div class="line clearfix">
		<div class="name"><?= $name ?></div>
		<div class="value"><?= $value ?></div>
	</div><?php

}

line('Код заявки', $id);





$o = $this->order;


line('Tур', $o->_service_type.": ".$o->_service_info);
line('Дата, количество', $o->_date .', '.$o->qty. ' чел.' );
line('Стоимость', $o->cost.' ₽');
line('Внесена предоплата', $o->pay.' ₽');

$url = $this->url(['id' => $id], 'admin_order' );
line('', '<a href="'.$url.'">Открыть заявку тура</a>');




$visa_cost = $l->white ? $this->visaPrice * $l->qty  : $o->cost;

line('Заяка на визы создана', $l->_ctime);

$qty  = $l->qty.' шт.';
if(! $l->white) 
	$qty .= '<div class="text-danger">Есть страны из черного списка!</div>';
line('Количество анкет', $qty);

$status = $this->visaStatus()->getStatus($l->status, $this->order->status);
$status = '<div class="status '. $status->class .'"><i class="'. $status->icon.'"></i> '.$status->name.'</div>';
line('Текущий статус заявки', $status);



if($l->status == VisaModel::PAYED){
	$url = $this->url(['id'=>$id], 'admin_visa_complete');
	line('','<a class="btn btn-back btn-primary" href="'.$url.'">Заявка обработана</a>');
}



$this->headScript()->appendFile('/js/visa.js');
$data = htmlentities(json_encode($this->forms, JSON_UNESCAPED_UNICODE));
?><h3>Анкеты:</h3>
<div class="visa-list" data-visa="<?= $data ?>"></div>
<div style="display: none"><?= $this->render('my/visa_view.tpl'); ?></div><?php






?><script><?php $this->jsStart(); ?>
$(function(){
	$('.btn-back').click(function(e) {
		e.preventDefault();
		var url = $(this).attr('href')
		lib.showModal({
			header: 'Подтвердите обработку заявки',
			body: 'После нажатия этой кнопки заявка будет отмечена как обработанная.',
			buttons:[{
				text:'Подтвердить', 
				click:function(){
					location = url;	
				}
			}]
		})
	})
	$('.toggle-history').click(function(e){
		$(this).hide();
	})
	
})
<?php $this->jsEnd(); ?></script><?php






