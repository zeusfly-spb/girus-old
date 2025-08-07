<?php

?><ol class="header">
	<li>Заявки</li>
</ol><?php






echo '<p>';

echo '<a class="btn btn-default" onclick="$(\'#search-form\').toggle()">';
echo '<i class="fas fa-search"></i> Поиск ';
echo '</a>';


echo '<div id="search-form"  style="display:'.($this->showForm ? 'block':'none').'">';
echo $this->form;
echo '</div>';
echo '<p>Найдено записей: '.intval($this->count).'</p>';
if(empty($this->count))
	return;


echo '<div class="table-continued">';
echo '<table class="table table-condensed small table-tours">';

echo '<thead><tr>
	<th>Код
	<th>Статус
	<th>Поставщик
	<th>Покупатель
	<th>Услуга
	<th>Стоимость
	<th>Возврат
	<th class="text-center">';

echo '</tr></thead>';

echo '<tbody>';

$statusHelper = $this->orderStatus();

foreach($this->list as $l){
	echo '<tr>';
	echo '<td>'.$l->id;

	$status = $statusHelper->getStatus($l);
	echo '<td>';
	?><div class="status <?= $status->class ?>">
		<i class="<?= $status->icon ?>"></i> <?= $status->name ?>
	</div>
	<div class="substatus"><?= $status->info ?></div><?php


	
	echo '<td>';
	$url = $this->url(['id' => $l->seller], 'admin_seller_view');
	echo '<a href="'.$url.'">'.$l->_seller->orgname.'</a>';

	echo '<td>';
	$url = $this->url(['id' => $l->user], 'admin_'. $l->_user->type.'_view');
	echo '<a href="'.$url.'">'.$l->_user->name.'</a>';

	
	echo '<td>';
		$url = $this->url(['id' => $l->service, 'service'=>$l->service_type], 'admin_service_edit' );
		echo $l->_service_type.': <a href="'.$url.'">'.$l->_service_info.'</a>';
		echo '<div class="order-params">';
		echo $l->_date.', '.implode(', ',$l->summary);
		echo '</div>';

	echo '<td>';
	if($l->promo)
		echo '<div class="cost-promo">Промокод: '.$l->promo.'</div>';
	echo '<div class="cost-total">Стоимость: '.$l->cost.' ₽</div>';
	echo '<div class="cost-paid">Оплачено: '.$l->pay.' ₽</div>';	
	

	if($l->status == OrderModel::BOOKED){
		echo '<div class="cost-unpaid">К оплате: '.($l->cost - $l->pay).' ₽</div>';	
	}else{
		echo '<div class="cost-unpaid">Не оплачено: '.($l->cost - $l->pay).' ₽</div>';
		
	}
	
	if($l->status == OrderModel::CANCELING || $l->status == OrderModel::CANCELED){
		if($l->back > 0){
			if($l->status == OrderModel::CANCELED){
				echo '<td class="text-success"><i class="far fa-check-circle"></i> Возвращено '.$l->back.' ₽';
			}else{
				echo '<td class="text-danger"><i class="far fa-clock"></i> Возврат '.$l->back.' ₽';
			}
		}else{
			echo '<td class="text-muted">Возврат 0 ₽';	
		}
		//if($l->fine > 0)
		echo '<div class="text-muted">Штраф: '.$l->fine.' ₽</div>';	
	}else{
		echo '<td>';
	}
		

	echo '<td>';
		$url = $this->url(['id' => $l->id], 'admin_order');
		echo '<a class="btn btn-default" href="'.$url.'">Открыть</a>';
			

	
	echo '</tr>';
	
}
echo '</tbody>';
echo '</table>';
if($this->urlNext){
	echo '<p class="text-center">';
	echo '<a class="btn btn-primary btn-next" href="'.$this->urlNext.'">Показать еще</a>';
	echo '</p>';	
}
echo '</div>';



echo '
<style>
.table-tours .btn{
	width: 100%;
}

</style>';
