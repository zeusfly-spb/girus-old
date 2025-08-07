<?php
L('my');
echo $this->myMenu($this->userType, $this->selectMenu);
$isSeller =  ($this->userType == UserModel::SELLER);
if($isSeller)
	echo $this->sellerHeader([LS('my-orders-header') => '']);

if(empty($this->orders)){
	?><p><?= L('my-orders-empty') ?></p><?php
	return;
}
?><p>
	<?= L('my-orders-total') ?>:
	<?= count($this->orders) ?>
</p><?php


$statusHelper = $this->orderStatus();
?><table class="table table-condensed table-orders <?= ($isSeller ? 'small':'') ?>">
<tr>
	<th><?= L('my-orders-table-number') ?></th>
	<th><?= L('my-orders-table-info') ?></th>
	<th><?= L('my-orders-table-cost') ?></th>
	<th><?= L('my-orders-table-status') ?></th>
	<th></th>
	<th></th>
</tr><?php


foreach ($this->orders as $l){
	$isTrip = ServiceModel::isTrip($l->service_type);
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';


	// услуга и параметры
	echo '<td>';

		echo '<div class="service-info">';
		echo $l->_service_type.': '.$l->_service_info;
		echo '</div>';
		echo '<div class="order-params">';
			echo $l->_date.', '.implode(', ', $l->summary);
		echo '</div>';


		$route = $isSeller ?  'seller_service_edit' : $l->service_type;
		$url = $this->url(['id' => $l->service, 'service'=> $l->service_type], $route);
		echo ' <a href="'.$url.'" class="small">'. L('my-orders-item-link').'</a>';


	echo '</td>';

	echo '<td>';
	echo '<div class="cost-total">'.L('my-orders-item-cost').': '.$l->cost.' ₽</div>';

	if($l->status ==  OrderModel::BOOKED)
		echo '<div class="cost-unpaid">'.L('my-orders-item-nonpayed').': '.($l->cost - $l->pay).' ₽</div>';
	else
		echo '<div class="cost-paid">'.L('my-orders-item-payed').': '.$l->pay.' ₽</div>';
	echo '</td>';



	// статус
	$status = $statusHelper->getStatus($l);
	echo '<td>';

	?>
	<div class="status <?= $status->class ?>">
		<i class="<?= $status->icon ?>"></i> <?= $status->name ?>
	</div>
	<div class="substatus"><?= $status->info ?></div>
	<?php
	echo '</td>';
	echo '<td>';

	$ncount  =$isSeller ?  $l->msg_user : $l->msg_seller;
	if($ncount){
	$title = new LNumber($ncount, 'number-newmessage');
		echo '<span class="counter" title="'.$title.'">';
		echo '<i class="far fa-comment"></i>';
		echo '<span class="count">'.$ncount.'</span>';
		echo '</span>';
	}
	echo '</td>';
	echo '<td>';
	$url = $this->url(['id' => $l->id], $this->order_route);
	echo '<a href="'.$url.'" class="btn btn-default">'.L('my-orders-table-button').'</a>';
	echo '</td>';
	echo '</tr>';
}

echo '</table>';



?><script><?php $this->jsStart(); ?>

<?php $this->jsEnd(); ?></script><?php

?><style>
.table-orders th{
	font-weight: normal;
}
.table-orders .substatus{
	font-size: 85%;
}

.counter{
	display: inline-block;
	position: relative;
	margin: 11px 10px;
}
.counter .count{
	position: absolute;
	display: block;
	top: -3px;
	right: -10px;
	font-size: 12px;
	line-height: 12px;
	padding: 2px 5px;
	border-radius: 8px;
	background: #E30613;
	color: #fff;
}


</style>
