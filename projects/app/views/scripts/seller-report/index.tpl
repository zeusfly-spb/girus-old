<?php
L('my');
echo $this->myMenu(UserModel::SELLER, 'seller_report');
$service = $this->service;
echo $this->sellerHeader([
	LS('my-report-header')  =>''
	//'Отчеты' => $this->url([], 'seller_services'),
]);
echo '<div class="form-report">';
echo $this->form;
echo '</div>';

if($this->report){

	$urlDownload = $this->report->urlDownload;
	

	$info = $this->report->info;
	?>
	<div class="report">
		<div class="clearfix">
			<h3 class="pull-left"><?= $info->report ?></h3>
			<div class="pull-right">
				<a href="<?= $urlDownload ?>" class="btn btn-default">
					<i class="far fa-file-excel"></i>
					<?= L('form-button-download') ?>
				</a>
				<button onclick="print();return false;"  class="btn btn-default">
					<i class="fas fa-print"></i>
					<?= L('form-button-print') ?>
				</button>
			</div>
		</div>
		<p><?= L('my-report-group-header') ?>: <?= $info->group ?>
		<br><?= L('my-report-servicetype-header') ?>: <?= $info->service_type ?>
		<br><?= L('my-report-time-period') ?>: <?= $info->period ?>
		<br> <?= $info->timing ?>
		<br><?= L('my-report-time-created') ?> <?= $info->created ?>
		</p>
		<table  class="table table-condensed">
		<tr>
			<th><?= $info->group ?></th>
			<th class="text-center"><?= L('my-report-col-count') ?></th>
			<th class="text-center"><?= L('my-report-col-sum') ?></th>
			<th class="text-center"><?= L('my-report-col-avg') ?></th>
			<th></th>
		</tr><?php
		foreach($this->report->data as $l){
			$avg = $l->count ? intval(round($l->cost/$l->count)) : 0;
			$name = $l->name;
			if($l->total) $name ="<b>".L('my-report-col-total')."</b>";
			?><tr>
				<td><?= $name ?></td>
				<td class="text-center"><?= $l->count ?></td>
				<td class="text-center"><?= $l->cost ?></td>
				<td class="text-center"><?= $avg ?></td>
			</tr><?php
		}


		?></table>
	</div><?php

}

?><style>
.report{
	margin-top: 40px;
}
.report h3{
	font-size: 24px;
	font-weight: normal;
	margin: 0 0 10px;
}
@media print{

	.site-header, .site-footer, 
	.my-header, .seller-header, 
	.form-report, .report a, .report button{
		display: none;
	}

}
</style>