<?php 


function getCount($list, $type, $name){
	foreach ($list as $l)
		if($l->type == $type && $l->name == $name)
			return $l->value;
	return 0;
}

$counters = $this->counters;

$userTypes = [
	'seller' => 'Поставщики',
	'partner' => 'Партнеры',
	'client' => 'Покупатели', 
];

$list = [];
foreach($userTypes as $type => $name){
	$url = $this->url([], "admin_$type").'?SEARCH=1&msg=unread';
	$count = getCount($counters, 'msg', $type);
	$list[] = [$count, $name, $url];
}
echo $this->counterButtons($list, '<i class="far fa-comment"></i>', 'Новые сообщения', 'Новых сообщений нет');


$list = [];
foreach($userTypes as $type => $name)
	if($type != 'client'){
		$url = $this->url([], "admin_$type").'?SEARCH=1&status=2';
		$count = getCount($counters, 'user', $type);
		$list[] = [$count, $name, $url];
	}
echo $this->counterButtons($list, '<i class="far fa-user"></i>', 'Новые пользователи', 'Новых пользователей нет');


$count = getCount($counters, 'feedback','client');
if($count){
	$url = $this->url([], "admin_feedback").'?SEARCH=1&status=create';
	$list = [[$count, 'Отзывы', $url]];
	echo $this->counterButtons($list, '<i class="far fa-flag"></i>', 'Новые отзывы', 'Новых отзывов нет');
}

$count = getCount($counters, 'order','back');
if($count){
	$url = $this->url([], "admin_orders").'?SEARCH=1&status=canceling';
	$list = [[$count, 'Заявки на вывод', $url]];
	echo $this->counterButtons($list, '<i class="far fa-flag"></i>', 'Возврат средств', 'Заявок нет');
}

$types = ServiceModel::getTypes();
$list = [];
foreach($types as $type => $names){
	$name = $names[0];
	$count = getCount($counters, 'service', $type);
	$url = $this->url(['service' => $type], "admin_service").'?SEARCH=1&status=check';
	$list[] = [$count, $name, $url];
}
echo $this->counterButtons($list, '<i class="far fa-sun"></i>', 'Новые услуги', 'Новых услуг нет');



?>