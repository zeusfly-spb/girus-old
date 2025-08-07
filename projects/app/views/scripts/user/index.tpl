<?php ?><ol class="header">
  <li><?php echo $this->title; ?></li>
</ol>

<p>
	<a class="btn btn-default" onclick="$('#search-form').toggle()">
		<span class="glyphicon glyphicon-search"></span> Поиск 
	</a>
</p>
<style>
.table	.details{
	color:#999;
}
.table .count.sup{
	position: absolute;
	left: auto;	
    right:  -15px;
    top: -8px;
}

.form-group-status,
.form-group-search,
.form-group-sort, 
.form-group-msg{
	width: 50%;
	padding:  0 5px;
	float: left;
}

	
</style>




<?php

echo '<div id="search-form"  style="display:'.($this->showForm ? 'block':'none').'">';
echo $this->form;
echo '</div>';
echo '<p>Найдено пользователей: '.$this->count.'</p>';
if(empty($this->count)) return;

$isOrg = $this->type != UserModel::CLIENT;
$isSeller = $this->type == UserModel::SELLER;



?>
<div class="table-continued table-condensed">
<table class="table">
<thead><tr>
		<th>Код</th>
		<th>Статус</th>
		<th class="text-center">Сообщения</th>
		<th class="text-center">Заявки</th><?php
		if($isSeller){
			?><th>Услуги</th><?php
		}
		?><th>ФИО, email, телефон</th><?php
		if($isOrg){
			?><th>Компания, ИНН</th><?php
		}
		?><th>Регистрация</th>
		
		<th></th>
	</tr>
</thead><?php




$status_icon = [
	UserModel::ACTIVE => '<span class="text-success"><i class="far fa-check-circle"></i> Активен<span>',
	UserModel::LOCKED => '<span class="text-danger"><i class="fas fa-ban"></i> Заблокирован<span>',
	UserModel::CHECK => '<span class="text-info"><i class="far fa-question-circle"></i> Проверка<span>',
];


foreach($this->list as $l){
	$url = $this->url(array('id'=>$l->id), $this->route_user);
	//$ctime = preg_replace('/(\S+) (\S+)/', '<div>$1</div><div class="text-muted">в $2</div>', $l->_ctime);
	?><tr>
	<td><?= $l->id ?></td>
	<td><?= $status_icon[$l->status] ?></td>
	<td class="text-center">
		<a href="<?= $url ?>" title="Переписка с пользователем" style="position: relative">
			<i class="far fa-comment"></i>
			<span class="count sup count-<?= $l->msg_user ?>"><?= $l->msg_user ?></span>
		</a>
	</td>
	<td class="text-center"><?= $l->ord_count ? $l->ord_count :  '-' ?></td><?php
	if($isSeller){
		?><td class="text-center"><span style="position: relative;"><?php 
			$stat = $l->_service_stat;
			if($stat  && $stat->count){
				echo $stat->count;
				?><span class="count sup count-<?= $stat->wait ?>"><?= $stat->wait ?></span><?php
			}else{
				echo '-';
			}
		?></span></td><?php
	}
	?>
	<td>
		<?= $l->name ?>
		<div class="details"><?= $l->email.' '.$l->phone ?></div>
	</td><?php
	if($isOrg){
		?><td><?= $l->orgname ?>
			<div class="details"><?= $l->inn ?></div>
		</td><?php
	}
	?><td><?= $l->_ctime ?></td>
	
	<td><a class="btn btn-default" href="<?= $url ?>">Открыть</a></td>
	</tr><?php	

}
?></table><?php
if($this->urlNext){
	?><p class="text-center"><a class="btn btn-primary btn-next" href="<?= $this->urlNext ?>">Показать еще</a></p><?php
}
?></div>



