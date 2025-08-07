<?php

?><ol class="header">
	<li>Визы</li>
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


?><div class="table-continued">
<table class="table 1table-condensed qsmall table-visa">

<thead>

	<tr>
		<th>Код
		<th>Статус
		<th>Анкеты
		<th>Страны
		<th class="text-right">Требуется
			<a class="helper" data-toggle="popover" tabindex="0" data-trigger="focus"
			data-content="Минимально необходимая предоплата за визы">?</a>

		<th class="text-right">Оплачено
				<a class="helper" data-toggle="popover" tabindex="0" data-trigger="focus"
			data-content="Предоплата, уже внесенная покупателем">?</a>
		<th class="text-right">Стоимость тура
			<a class="helper" data-toggle="popover" tabindex="0" data-trigger="focus"
			data-content="Общая стоимость тура">?</a>
		<th class="text-center">
	</tr>
</thead>
<tbody><?php



$statusVisa = $this->visaStatus();

foreach($this->list as $l){
	$id = $l->ord;
	$status = $statusVisa->getStatus($l->status, $l->ord_status);
	$visa_cost = $l->white ? $this->visaPrice * $l->qty  : $l->ord_cost;

	$clist = '';
	$div = '';
	foreach ($l->country as $c){
		if(mb_strlen($clist) >= 100){
			$clist .= $div.'…';
			break;
		}
		$clist .= $div;
		$clist .= $c->visa ? '<span>' : '<span class="text-danger">';
		$clist .= $c->name.'</span>';
		$div = ', ';
	}

	?><tr>
		<td><?= $id ?></td>
		<td>
			<div class="status <?= $status->class ?>">
				<i class="<?= $status->icon ?>"></i> <?= $status->name ?>
			</div>
		</td>
		<td><?= $l->qty ?> шт.</td>
		<td><?= $clist ?>
		<td class="text-right"><?= $l->ord_cost ?> ₽</td>
		<td class="text-right"><?= $l->ord_pay ?> ₽</td>
		<td class="text-right"><?= $l->ord_cost ?> ₽</td>
		<?php
		



	echo '<td>';
		$url = $this->url(['id' => $id], 'admin_visa_view');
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





?><script><?php $this->jsStart(); ?>

$(function () {
   $('[data-toggle="popover"]').popover()
})
<?php $this->jsEnd(); ?></script><?php

?><style>
.table-visa>tbody>tr>td{
	line-height: 34px;	
}
.table-visa .btn{
	width: 100%;
}
a.helper{
	display:inline-block;
	width:16px;
	height:16px;
	border-radius: 50%;
	line-height:16px;
	text-align:center;	
	color:#fff;
	background-color:#ddd;
	cursor: pointer;

}
a.helper:hover,a.helper:focus, a.helper:active{
	background-color: #337ab7; 
	text-decoration:none;	

}
</style>
