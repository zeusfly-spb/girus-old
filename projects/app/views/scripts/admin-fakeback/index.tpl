<?php 

$t = $this->service;
if(empty($t)){
	?><ol class="header"><li>Отзывы +</li></ol>
	<p class="help">
		Чтобы добавить отзыв для новой услуги, 
		в разделе "Услуги" найдите тур или экскурсию, 
		и на странице услуги неажмите кнопку «Отзывы +»
	<?php
}else{

	$urlFake = $this->url([], 'admin_fakeback');
	$name =  $t->_type.' '.$t->_town->name.' -> '.$t->_target->name;
	$urlSeller = $this->url(['id'=>$t->seller], 'admin_seller_view');
	$urlService = $this->url(['id'=>$t->id, 'service' => $t->type],'admin_service_edit');
	$urlSite = $urlService;

	?><ol class="header">
		<li><a href="<?= $urlFake ?>">Отзывы +</a></li>
		<li><?= $name ?></li>
	</ol>
	<p>Услуга : <a href="<?= $urlService ?>"><?= $name ?></a>
	<br>Поставщик: <a href="<?= $urlSeller ?>"><?= $t->_seller->orgname ?></a>
	<br>Страница сайта: <a href="<?= $urlSite  ?>">Открыть</a>



	<p><a href="#" class="btn btn-default add-button">Добавить отзыв</a>
	<div class="add-form"><?= $this->form ?></div>
	
	<script><?php $this->jsStart(); ?>
	$(function() {
		$('.add-button').click(function(e){
			e.preventDefault();
			$('.add-button').hide()
			$('.add-form').show();	
		})
		$('.add-form').hide();	
	})

	<?php $this->jsEnd(); ?></script><?php

	?><style type="text/css"></style><?php


	
}






if(empty($this->list)){
	echo '<p>Список отзывов пуст';
	return;
}

echo '<p>Всего отзывов: '.count($this->list);

?><table class="table">
	<tr>
		<th>Код</th><?php
		if(empty($t)){
			?><td>Услуга</td><?php
		}
		?>
		<th>Дата</th>
		<th>ФИО</th>
		<th>Оценка</th>
		<th>Отзыв</th>
		<th></th>
	</tr>
<?php
if(empty($t)){
	$url = $this->url([], 'admin_fakeback');
}else{
	$url = $this->url(['id'=>$t->id], 'admin_fakeback_edit');
}
foreach($this->list as $l){

	$surl = $this->url(['id'=>$l->service], 'admin_fakeback_edit');
	?><tr>
	<td><?= $l->id ?></td><?php
	if(empty($t)){
		?><td>
		<a href="<?= $surl ?>"><?= 
				ServiceModel::getTypeName($l->service_type).' '.
				$l->target_name .' -> '.$l->town_name 
		?></a>
		</td><?php
	}
	?><td><?= $this->stars(5, $l->rating) ?></td>
	<td><?= $l->_date ?></td>
	<td><?= $l->name ?></td>
	<td><?= $l->msg ?></td>
	<td class="text-right">
		<a class="btn btn-default btn-sm" href="<?= $url.'?delete='.$l->id ?>">Удалить</a>
	</td>
	</tr><?php
}
?></table>
<style type="text/css">
.stars{
	color: #337ab7;
	display: inline-block;
}
.stars i + i{
	margin-left: 5px; 	
}
</style><?php


