<?php

?><ol class="header">
	<li>Платежи</li>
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
<table class="table table-condensed small table-tours">
<thead>
	<tr>
		<th>Код
		<th>Тип
		<th>Статус
		<th>Сумма
		<th>Дата и время
		<th>Усуга
		<th>Заказ
		<th>Покупатель
	</tr>
</thead>
<tbody><?php

$statusHelper = $this->paymentStatus();

foreach($this->list as $l){
	$status = $statusHelper->getStatus($l);
	?><tr>
	<td><?= $l->id ?></td>
	<td><?= PaymentModel::getType($l->type) ?></td>
	<td>
		<div class="status <?= $status->class ?>">
			<i class="<?= $status->icon ?>"></i> <?= $status->name ?>
		</div>
	</td>
	<td><?= $l->value ?> ₽</td>
	<td><?= $l->_mtime ?></td>
	<td>
		<div>
			<?= $l->_service_type_name ?>:
			<a href="<?= $this->url(['id' => $l->service, 'service'=>$l->service_type],'admin_service_edit') ?>">
				<?= $l->_service_info ?>
			</a>
		</div>
	</td>
	<td>
		<div>
			<a href="<?= $this->url(['id' => $l->ord],'admin_order') ?>">
				<?= $l->order_cost ?> ₽,
				<?= $l->_order_date ?>, 
				<?= $l->order_qty ?> чел.

			</a>
		</div>	
	</td>
	<td>
		<a class="user" href="<?= $this->url(['id' => $l->user],'admin_client_view') ?>">
			<?= $l->user_name ?>
		</a>
	</td>

	</tr><?php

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
