<?php
$user = $this->obj;
$uid = $user->id;


$status_icon = [
	UserModel::ACTIVE => '<span class="text-success"><i class="far fa-check-circle"></i> Активен<span>',
	UserModel::LOCKED => '<span class="text-danger"><i class="fas fa-ban"></i> Заблокирован<span>',
	UserModel::CHECK => '<span class="text-info"><i class="far fa-question-circle"></i> Проверка<span>',
];



?>
<ol class="header">
  <li><a href="<?php echo $this->url([], $this->route_list); ?>"><?php echo $this->title; ?></a></li>
  <li><?php echo $user->email; ?></li>
</ol><?php
?>
<div class="line"><div class="name">Фио</div><div class="value"><?= $user->name ?></div></div>
<div class="line"><div class="name">Email</div><div class="value"><?= $user->email ?></div></div>
<div class="line"><div class="name">Телефон</div><div class="value"><?= $user->phone ?></div></div>
<?php
if($user->type != 'client'){
	?>
	<div class="line"><div class="name">Компания</div><div class="value"><?= $user->orgname ?></div></div>
	<div class="line"><div class="name">ИНН</div><div class="value"><?= $user->inn ?></div></div>
	<?php
}
?>
<div class="line"><div class="name">Регистрация</div><div class="value"><?= $user->_ctime ?></div></div>
<div class="line"><div class="name">Статус</div><div class="value"><?= $status_icon[$user->status] ?></div></div>
<div class="line"><div class="name">Действия</div>
	<div class="value"><?php
	$actions = [
		UserModel::ACTIVE => [UserModel::LOCKED, 'Заблокировать'],
		UserModel::LOCKED => [UserModel::ACTIVE, 'Разблокировать'],
		UserModel::CHECK  => [UserModel::ACTIVE, 'Подтвердить регистрацию']
	];
	list($status, $name) = $actions[$user->status];
	$url = $this->url(['id'=> $uid, 'status'=>$status], $this->route_status);
	?><a class="btn btn-primary" href="<?= $url ?>"><?= $name ?></a>
    <?php if ($this->mutantLink) {
    ?><a href="<?= $this->mutantLink?>" target="_blank">войти в кабинет</a><?php
    }
    ?>
	</div>
</div><?php



if($this->services){
	?><h3>Услуги:</h3><?php
	if(empty($this->services->total(0))){
		?><p>услуг нет<?php
	}else{
		$report = $this->services;
		//echo $report->toHtml();
		$xlist = $report->getX()->getList(true);
		$ylist = $report->getY()->getList(true);
		$vlist = $report->getValues();
		// http://getinruss.rj.j-vista.ru/admin/tour?status=check&seller=&sort=id+desc&target=&food=&star=&SEARCH=%D0%9F%D0%BE%D0%B8%D1%81%D0%BA




		echo '<table class="table table-condensed table-compact table-crossreport">';
		echo '<tr><th>Услуга / Статус / Количество</th>';
		foreach($xlist as $x)
			echo '<th class="text-center">'.$x->name.'</th>';
		echo '<th class="text-center">Итого</th>';
		echo '</tr>';
		foreach($ylist as $y){
			echo '<tr>';
			echo '<th>'.$y->name.'</th>';
			foreach($xlist as $x){
				$v = $report->value($x->key, $y->key, 0);
				if($v === null){
					$v = '-';
				}else{
					$url = $this->url(['service'=>$x->key], 'admin_service');
					$url .= '?SEARCH=1&seller='.$user->id.'&status='.$y->key;
					$v = '<a href="'.$url.'">'.$v.'</a>';
				}
				echo '<td>'.$v.'</td>';
			}
			$v = $report->ytotal($y->key, 0);
			if($v === null) $v = '-';
			echo '<td>'.$v.'</td>';
			echo '</tr>';
		}
		echo '<tr><th>Итого</th>';
		foreach($xlist as $x){
			$v = $report->xtotal($x->key, 0);
			if($v === null){
				$v = '-';
			}else{
				$url = $this->url(['service'=>$x->key], 'admin_service');
				$url .= '?SEARCH=1&seller='.$user->id;
				$v = '<a href="'.$url.'">'.$v.'</a>';
			}
			echo '<td>'.$v.'</td>';
		}
		$v = $report->total(0);
		if($v === null) $v = '-';
		echo '<td>'.$v.'</td>';
		echo '</tr>';
		echo '</table>';


	}
}

?><h3>Заявки:</h3><?php
if(empty($this->orders)){
	?><p>Заявок нет<?php
}else{
	?><table class="table table-compact table-summary">
	<tr>
		<th class="text-left">Статус</th>
		<th class="text-center">Количество</th>
		<th class="text-center">Сумма</th>
		<th class="text-center">Среднее</th>
		<th class="text-center">Первая</th>
		<th class="text-center">Последняя</th>
	</tr><?php
	foreach($this->orders as $l){
		$header = 'Итого';
		if($l->status != 'total')
			$header = OrderModel::getStatusName($l->status);
		?><tr class="row-<?= $l->status ?>">
			<td class="text-left"><?= $header ?></td>
			<td class="text-center"><?= $l->count ?></td>
			<td class="text-center"><?= $l->cost ?>  ₽ </td>
			<td class="text-center"><?= $l->cost ?>  ₽</td>
			<td class="text-center"><?= $l->_mintime  ?></td>
			<td class="text-center"><?= $l->_maxtime ?></td>
		</tr><?php
	}
	?></table><?php

	$key = $user->type == UserModel::SELLER ? 'seller' : 'user';
	$url = $this->url([], 'admin_orders').'?SEARCH=1&'.$key.'='.$user->id;
	?><a href="<?= $url ?>">Показать заявки</a><?php
}





/*********** переписка ***********/


?><div class="messages">
<h3>Переписка с пользователем:</h3>
<p><?php
if($this->msgRead){
	$url = $this->url(['id'=> $uid], $this->route_user).'?read='.urlencode($this->msgRead);
	?><a class="btn btn-primary" href="<?= $url ?>"><i class="far fa-check-circle"></i> Просмотрено</a> <?php
}
?><a class="btn btn-primary btn-write" href="#"><i class="far fa-comment"></i> Написать</a>
<div class="msg-form"><?= $this->msgForm ?></div><?php

if(! empty($this->msgList)){

	foreach($this->msgList as $l){
		$isUser = ($l->author == MsgModel::USER);
		$cls = ($isUser && empty($l->rtime)) ? 'bg-success' : '';
		echo '<div class="msg  '.$cls.'" data-msg="'.$l->id.'">';
		echo '<div class="msg-header">';
		echo '<span class="msg-author">';
		echo $isUser ? 'Пользователь' : 'Администратор ('.$l->_admin_name.')';
		echo '</span>, ';
		echo '<span class="msg-time">'.$l->_ctime.'</span>';
		echo '</div>';

		echo '<div class="msg-text">'.$l->msg.'</div>';
		echo '<div class="msg-read">';

		if($isUser){
			if($l->rtime)
				echo '<i class="far fa-check-circle"></i> Прочитано '.$l->_rtime.',  администратор '.$l->_admin_name;
		}else{
			echo $l->rtime ? '<i class="far fa-check-circle"></i> Прочитано '.$l->_rtime : 'Не прочитано' ;
		}
		echo '</div>';

		echo '</div>';
	}
}

$this->jsStart(); ?>
$(function(){
	var sent = location.hash.substring(1);
	if(sent != ''){
		$('[data-msg="'+sent+'"]').addClass('bg-warning')
		location.hash = '';
	}
	$('.btn-write').click(function(e){
		e.preventDefault()
		$(this).hide();
		$('.msg-form').show();
	})
})
<?php $this->jsEnd();


?><style>



.table-list td{
	padding: 4px 8px;
}
.table-list th {
	padding: 4px 8px 4px 0;
	font-weight: normal;
	color: #777;
}

.msg-form{
	display: none;
	margin-bottom: 20px;
}

.messages{
	margin:20px 0;
}
.msg {
	margin-bottom: 20px;
	padding: 10px;
	border-top: 1px solid #eee;
}

.msg-header{
	color: #777;
}
.msg-author{
	font-weight:bold;
}
.msg-time{
}
.msg-text{
	white-space: pre-line;
	padding: 10px 0;
}


.msg-read{
	color: #777;
	font-size: 85%;
	margin-top: 5px;
}

.table-summary{
	margin-bottom: 5px;
}
.row-total{
	font-weight: bold;
	border-bottom: 1px solid #ddd;
}
.table-crossreport td{
	text-align: center;
	min-width: 100px;
}
</style>




