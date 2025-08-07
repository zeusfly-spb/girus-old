<?php

?><ol class="header"><li>Отзывы</li></ol><?php

/*
'id' => $order->id,
'user' => $order->user,
'service' => $order->service,
'status' => self::CREATE,
'rating' => $rating,
'msg' => $text,
'ctime' => $now,
'mtime' => $now,

*/


echo '<p>';

echo '<a class="btn btn-default" onclick="$(\'#search-form\').toggle()">';
echo '<i class="fas fa-search"></i> Поиск ';
echo '</a>';


echo '<div id="search-form"  style="display:'.($this->showForm ? 'block':'none').'">';
echo $this->form;
echo '</div>';
echo '<p>Найдено записей: '.intval($this->count).'</p>';
if(empty($this->count))
	return;


echo '<div class="list-continued">';
echo '<ul class="feedback">';
//$statusHelper = $this->orderStatus();

foreach($this->list as $l){
	?><li class="clearfix">
		<div class="head">
			<div>Статус отзыва: <?php 
			switch($l->status){
				case FeedbackModel::CREATE:
					echo '<span class="text-warning"><i class="far fa-question-circle"></i> Проверка</span>';
					break;
				case FeedbackModel::ACTIVE:
					echo '<span class="text-success"><i class="far fa-check-circle"></i> Опубликовано</span>';
					break;
				case FeedbackModel::DELETE:
					echo '<span class="text-muted"><i class="fas fa-ban"></i> Удалено</span>';
					break;
			}
			?></div>
			<div>
				<a href="<?= $this->url(['id' => $l->service, 'service'=> $l->service_type],'admin_service') ?>">
					<?= $l->_service_info ?>
				</a>
			</div>
			<div>
				Заказ: 
				<a href="<?= $this->url(['id' => $l->id],'admin_order') ?>">
					<?= $l->_order_date ?>, <?= $l->order_qty ?> чел.
				</a>
			</div>	
			
			
		</div>
		<div class="item">
			<div>
				<?= $this->stars(5, $l->rating) ?>
				<span class="date"><?= $l->_ctime ?></span>
				<a class="user" href="<?= $this->url(['id' => $l->user],'admin_client_view') ?>">
					<?= $l->user_name ?>
				</a>
			</div>
			<div class="msg"><?= $l->msg ?></div>
			<div class="action text-right"><?php 
			$actions = [];
			if($l->status != FeedbackModel::DELETE) $actions[] = 'delete';
			if($l->status != FeedbackModel::ACTIVE) $actions[] = 'active';
			$name = ['active'=>'Опубликовать','delete'=>'Удалить'];
			$class = ['active'=>'btn-primary','delete'=>'btn-default'];

			foreach($actions as $action){
				$url = $this->url(['id'=>$l->id, 'status'=>$action], 'admin_feedback_status')
				?><a class="btn <?= $class[$action] ?>" href="<?= $url ?>">
					<?= $name[$action] ?>
				</a> <?php
			}
			?></div>
		</div>
		
	</li><?php
	
}
echo '</ul>';
if($this->urlNext){
	echo '<p class="text-center">';
	echo '<a class="btn btn-primary btn-next" href="'.$this->urlNext.'">Показать еще</a>';
	echo '</p>';	
}
echo '</div>';



?>
<style>
.feedback{
	list-style: none;
	margin: 0 0 20px;
	padding: 0;
	border-top: 1px solid #eee; 
}
.feedback li{
	padding: 10px 0;
	border-bottom: 1px solid #eee; 
}
.feedback .head{
	float: left;
	width: 30%
}
.feedback .item {
	margin-left: 30%; 
	padding-left: 20px; 
}
.msg{
	white-space: pre-line;
}

.stars, .date, .user{
	display: inline-block;
	margin-right: 10px; 	
}

.stars{
	color: #337ab7;
	display: inline-block;
}
.stars i + i{
	margin-left: 5px; 	
}




</style>
