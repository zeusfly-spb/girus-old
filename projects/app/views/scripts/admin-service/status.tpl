<?php

$service = $this->service;
$url =$this->url(['service' => $service, 'id'=>$this->id ], 'admin_service_edit')
?><ol class="header">
	<li><a href="<?= $this->url(['service' => $service], 'admin_service')?>">
		<?= ServiceModel::getTypeNames($service) ?></a></li>
	<li><a href="<?= $url ?>"><?= ServiceModel::getTypeNames($service) ?></a></li>
	<li>Изменить статус</li>
</ol><?php



echo '<p>Изменение статуса недоступно.';
echo '<p>Вернуться на <a href="'.$url.'">страницу тура</a>';

