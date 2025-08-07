<?php
L('my');

$report = $this->services; 
if( empty($report->total(0))){
	?><p><?= L('my-services-msg-empty') ?></p><?php
}

$xlist = $report->getX()->getList(false);
$ylist = $report->getY()->getList(true);
$vlist = $report->getValues();

$sh = $this->serviceHelper();




?><table class="table table-services">
	<tr><th class="bold"></th><?php
	foreach($xlist as $x){
		$type  = $sh->getType($x->key);
		$url = $this->url(['service'=>$x->key], 'seller_service_list');
		echo '<th class="text-center bold"><a href="'.$url.'">'.$type.'</a></th>';
	}
	?><th class="text-center bold"><?= L('my-report-col-total') ?></th>
	</tr><?php
	foreach($ylist as $y){
		$status = $sh->getStatus($y->key);
		?><tr>
			<th class="<?= $status->class ?>">
			<i class="<?= $status->icon ?>"></i> <?= $status->name ?>
		</th><?php
		foreach($xlist as $x){
			$v = $report->value($x->key, $y->key, 0);
			if($v === null){
				echo '<td>-</td>';	
			}else{
				$url = $this->url(['service'=>$x->key], 'seller_service_list');
				$url .= '?SEARCH=1&status='.$y->key;
				echo  '<td><a href="'.$url.'" title="'.L('form-button-showlist').'">'.$v.'</a></td>';
			}
		}
		$v = $report->ytotal($y->key, 0);
		if($v === null) $v = '-';
		echo '<td>'.$v.'</td>';
		echo '</tr>';
	}
	?><tr><th class="bold"><?= L('my-report-col-total') ?></th><?php
	foreach($xlist as $x){
		$v = $report->xtotal($x->key, 0);
		if($v === null){
			echo '<td>-</td>';	
		}else{
			$url = $this->url(['service'=>$x->key], 'seller_service_list');
			echo  '<td><a href="'.$url.'" title="'.L('form-button-showlist').'">'.$v.'</a></td>';
		}
	}
	$v = $report->total(0);
	echo '<td>'.($v == null ? '-': $v).'</td>';
	echo '</tr>';

	echo '<tr><th></th>';
	foreach($xlist as $x){
		$url = $this->url(['service'=>$x->key], 'seller_service_add');
		echo '<td><a href="'.$url.'">'. L('form-button-add').'</a></td>';
	}
	echo '<td></td>';
	echo '</tr>';



echo '</table>';