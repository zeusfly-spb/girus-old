<?php
$l = $this->order;
if(empty($l)){
	?><ol class="header"><li>Заявки</li></ol>
	<p>Заявка не найдена<?php
	return;
}

?><ol class="header">
	<li><a href="<?= $this->url([], 'admin_orders')?>">Заявки</a></li>
	<li>Заявка № <?= $l->id ?></li>
</ol><?php



function line($name, $value){
	?><div class="line clearfix">
		<div class="name"><?= $name ?></div>
		<div class="value"><?= $value ?></div>
	</div><?php

}

line('Код заявки', $l->id);
$url = $this->url(['id' => $l->service, 'service'=>$l->service_type], 'admin_service_edit' );
$info ='<a href="'.$url.'" title="Подробнее об услуге">'. $l->_service_info.'</a>';
line('Услуга', $l->_service_type.": ".$info);
line('Дата', $l->_date);
foreach($l->details as $pair){
	list($name, $val) = $pair;
	line($name, $val);
}


// текущий статус и история
$statusHelper = $this->orderStatus();
$status = $statusHelper->getStatus($l);
$history = $statusHelper->getHistory($l);
?><div class="line clearfix">
	<div class="name">Статус заявки</div>
	<div class="value">
		<div class="status <?= $status->class ?>">
			<i class="<?= $status->icon ?>"></i> <?= $status->name ?>
		</div>
		<div class="substatus"><?= $status->info ?></div>
		<a class="toggle-history" data-toggle="collapse" href="#statuses">
			Показать историю
		</a>
		<div id="statuses" class="collapse">
			<table class="table table-compact"><?php
			foreach($history as $h){
				?><tr class="<?= $h->class ?>">
					<td><i class="<?= $h->icon ?>"></i></td>
					<td><?= $h->time ?></td>
					<td><?= $h->name ?></td>
				</tr><?php
			}
			?></table>
		</div>
	</div>
</div><?php
if($l->promo){
	line('Промокод', $l->promo);
	line('Стоимость без скидки', $l->base_cost.' ₽');
	line('Стоимость со скидкой', $l->cost.' ₽');
}else{
	line('Стоимость', $l->cost.' ₽');
}

// Сумма и история платежей
?><div class="line clearfix">
	<div class="name">Оплачено</div>
	<div class="value"><?php
		echo  $l->pay.' ₽';
		if($this->payments){
			?><a class="toggle-history" data-toggle="collapse" href="#payments">Показать платежи</a>
			<div id="payments" class="collapse">
			<table class="table table-compact"><?php
				foreach($this->payments as $p){
					$isOk = ($p->status == PaymentModel::COMPLETED);
					$icon = $isOk ? 'fa-check-circle text-success' : 'fa-clock text-info';
					?><tr>
						<td><i class="far <?= $icon ?>"></i></td>
						<td><?= $p->_ctime ?></td>
						<td class="text-right"><?= $p->value ?> ₽</td>
					</tr><?php
				}
			?></table>
			</div><?php
		}
	?></div>
</div><?php


// Оплата заявки 
$name = $l->status == OrderModel::BOOKED ? 'К оплате' : 'Не оплачено';
if($l->status == OrderModel::BOOKED){
	line('К оплате', ($l->cost - $l->pay).' ₽');
	$next_time = preg_replace('/ 00:00:00$/', '', $l->_next_time);
	$next_pay = $l->next_pay - $l->pay;
	$value = $next_pay.' ₽ к '.$next_time;
	line('Ближайший платеж', $value);
}else if($l->cost > $l->pay){
	line('Не оплачено', ($l->cost - $l->pay).' ₽');
}

// Штраф
if($l->fine > 0)
	line('Штраф', $l->fine.' ₽');
// Возврат
if($l->back > 0){
	if($l->status == OrderModel::CANCELED){
		line('Возвращено', $l->back.' ₽');
	}else{
		line('К возврату', $l->back.' ₽');
		$url = $this->url(['id'=>$l->id], 'admin_order_back');
		line('', '<a class="btn btn-back btn-primary" href="'.$url.'">Средства возвращены</a>');
		
	}
}

if($l->status == OrderModel::COMPLETED && ServiceModel::isTrip($l->service_type)){
	$url =  $this->url(['id'=>$l->id], 'admin_order_voucher');
	line(
		'Посмотреть ваучер', 
		'<a  href="'.$url.'">Скачать PDF</a>'
	);
}

?><script><?php $this->jsStart(); ?>
$(function(){
	$('.btn-back').click(function(e) {
		e.preventDefault();
		var url = $(this).attr('href')
		lib.showModal({
			header: 'Подтвердите возврат средств',
			body: 'Нажатием этой кнопки Вы подтверждаете, что средства возвращены покупателю',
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





 


?><style>
.substatus{
	font-size: 85%;
}
.toggle-history{
	font-size: 85%; 
	display: block;
}
</style>
<?php
// echo '<pre>'; print_r($l); echo '</pre>';
