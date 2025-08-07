<?php

echo $this->sellerMenu('seller_services');
echo $this->sellerHeader([
	'Услуги' => $this->url([], 'seller_services'),
	'Туры' => $this->url([], 'seller_tour'),
	'Изменить статус' => '',
]);

$url = $this->url(['id'=>$this->tour_id], 'seller_tour_edit');
echo '<p>Изменение статуса недоступно.';
echo '<p>Вернуться на <a href="'.$url.'">страницу тура</a>';

