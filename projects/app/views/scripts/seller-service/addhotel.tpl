<?php
echo $this->render('seller-service/common.tpl');	



$type = $this->service;
$srv = $this->srv;
$id = $srv->id;


echo $this->sellerHeader([
	LS('my-services-header')  => $this->url([], 'seller_services'),
	LS('my-services-type-'.$type) => $this->url(['service' => $type], 'seller_service_list'),
	LS('my-services-type-'.$type).' №'.$id => 
		$this->url(['service' => $type, 'id'=>$id], 'seller_service_edit'),
	//LS('my-services-type-'.$type).' №'.$id => '',
	'Добавить отель' => ''
]);

$srv_info = $srv->_target->name .' '.$srv->_duration;

?><p><?= L('my-services-type-'.$type) ?>: <?= $srv_info ?></p>
<hr><?php

echo $this->form;


?>