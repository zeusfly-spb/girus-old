<?php

?><ol class="header">
	<li>Отчеты</li>
</ol><?php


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
					Скачать
				</a>
				<button onclick="print();return false;"  class="btn btn-default">
					<i class="fas fa-print"></i>
					Печать
				</button>
			</div>
		</div>
		<p>Группировка: <?= $info->group ?>
		<br>Тип услуги: <?= $info->service_type ?>
		<br>Поставщик: <?= $info->seller ?>
		<br>Отчетный период: <?= $info->period ?>
		<br>Отчет построен по времени <?= $info->timing ?>
		<br>Сформирован по данным на <?= $info->created ?>
		</p>
		<table  class="table table-condensed">
		<tr>
			<th><?= $info->group ?></th>
			<th class="text-center">Количество заявок</th>
			<th class="text-center">Общая сумма, ₽</th>
			<th class="text-center">Средний чек, ₽</th>
			<th></th>
		</tr><?php
		foreach($this->report->data as $l){
			$avg = $l->count ? intval(round($l->cost/$l->count)) : 0;
			$name = $l->name;
			if($l->total) $name ="<b>$name</b>";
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

	.nav-top, .nav-aside, 
	.main > .header, 
	.form-report, .report a, .report button{
		display: none;
	}

}
</style>