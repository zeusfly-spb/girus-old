<?php
/*
echo $this->myMenu(UserModel::SELLER, 'seller_services');


$services = ServiceModel::getTypes();
foreach($services as $type => $info){
	list($name, $names) = $info;

	echo '<h3>'.$names.'</h3>';
	$count = $this->serviceCount[$type];
	if($count){
		$url = $this->url(['service' => $type],'seller_service_list');
	 	echo '<p>Всего предложений: '.$count;
	 	echo '<br><a href="'.$url.'">Показать список</a>';
	}else{
		echo '<p>У Вас нет ни одного предложения.';
	}
	$url = $this->url(['service' => $type],'seller_service_add');
	echo '<br><a href="'.$url.'">Добавить предложение</a>';
}
*/


