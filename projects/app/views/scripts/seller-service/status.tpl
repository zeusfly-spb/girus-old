<?php

echo $this->myMenu(UserModel::SELLER, 'seller_services');

$service = $this->service;
echo $this->sellerHeader([
	'Услуги' => $this->url([], 'seller_services'),
	ServiceModel::getTypeNames($service) => $this->url(['service' => $service], 'seller_service_list'),
	ServiceModel::getTypeName($service).' №'.$this->tour->id => '',
	'Изменить статус' => '',
]);


$url = $this->url(['id'=>$this->id, 'service' = $service], 'seller_service_edit');
echo '<p>Изменение статуса недоступно.';
echo '<p>Вернуться на <a href="'.$url.'">страницу тура</a>';

