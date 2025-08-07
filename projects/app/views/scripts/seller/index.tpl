<?php
echo $this->myMenu(UserModel::SELLER, 'seller_my');


?><h3><?= L('my-services-header') ?>:</h3><?php
echo $this->render('seller/services-report.tpl');	


?><h3><?= L('my-orders-header') ?>:</h3><?php
if(! empty($this->orders)){
	

	?><table class="table table-compact table-orders">
	<tr>
		<th class="text-left"><?= L('my-report-col-status') ?></th>
		<th class="text-center"><?= L('my-report-col-count') ?></th>
		<th class="text-center"><?= L('my-report-col-sum') ?></th>
		<th class="text-center"><?= L('my-report-col-avg') ?></th>
		<th class="text-center"><?= L('my-report-col-last') ?></th>
	</tr><?php
	$statuses = $this->orderStatus();
	foreach($this->orders as $l){
		$header = L('my-report-col-total');
		if($l->status != 'total')
			$header = $statuses->getStatusName($l->status);
		$avg = $l->count ? round($l->cost/$l->count)  : 0;
		//$last = preg_replace('/ /', ' в ', $l->_maxtime);
		$last = $l->_maxtime;

		?><tr class="">
			<td class="text-left order-<?= $l->status ?>"><?= $header ?></td>
			<td class="text-center"><?= $l->count ?></td>
			<td class="text-center"><?= $l->cost ?>  ₽ </td>
			<td class="text-center"><?= $avg ?>  ₽</td>
			<td class="text-center"><?= $last ?></td>
		</tr><?php
	}
	?></table><?php
	$url = $this->url([], 'seller_orders');
	?><a href="<?= $url ?>"><?= L('form-button-showlist') ?></a><?php
}


?><style>
h3{
	font-size: 24px;
	font-weight: 400;
	margin: 30px 0 30px;
}
.table-services th{
	font-weight: normal; 
}

.table-services th.bold{
	font-weight: bold; 
}
.table-services td{
	text-align: center;
}
.table-orders{

}
</style>