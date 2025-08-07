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
	'Вариант дат, квот и цен' => ''
]);

$srv_info = $srv->_target->name .' '.$srv->_duration;


$h = $this->hotel;
$hotel_info = implode(' ', [
	"«".$h->_name->default."»‎", 
	$h->_star->name,
	$h->_food->name
]);


?>
<p><?= L('my-services-type-'.$type) ?>: <?= $srv_info ?></p>
<p><?= L('my-services-form-headers-header4') ?>: <?= $hotel_info ?></p>
<hr>
<?php
echo $this->form;


?>