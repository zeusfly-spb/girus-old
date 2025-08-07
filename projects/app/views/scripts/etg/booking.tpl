<?php 

?><h1 class="text-center">Бронирование отеля</h1>
<div class="page"><?php
if(empty($this->book)){
	echo '<p>Заказ не найден';
	return;
}


$b = $this->book;


?><div class="hotel">
	<div class="hotel_name"><?= $b->info->hotel_name ?></div>
	<div class="hotel_addr"><?= $b->info->hotel_addr ?></div>
	<div class="room_name"><?= $b->info->room_name ?></div>
	<div class="checkin">Срок: с <?= $b->info->checkin ?> по  <?= $b->info->checkout ?></div>
	<div class="cost">Стоимость: <?= $b->info->cost ?></div>
</div><?php




if($b->status == 'complete'){
	?><div class="alert alert-success">
		<b>Бронирование успешно завершено.</b>
	</div><?php
	if($this->cancelError){
		?><div class="alert alert-warning"><?= $this->cancelError ?></div><?php
	}else if($this->cancelUrl){
		?><p class="">
			<form action="<?= $this->cancelUrl ?>" method="post">
				<input type="submit" class="btn btn-default" name="CANCEL" 
					value="Отменить бронирование">
			</form>
		</p><?php
	}


}else if($b->status == 'canceled'){
	?><div class="alert alert-warning">
		<b>Бронирование отменено</b>: 
	</div><?php
}else if($b->status == 'error'){
	?><div class="alert alert-warning">
		<b>Бронирование отменено</b>:
		<br><?= $b->message ?>
	</div><?php
}else{
	?><div class="alert alert-info">
		<b>Производится бронирование</b>
		<br>Текущий статус: <?=  $b->message ?>
		<div class="progress">
		  <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
		  </div>
		</div>
		<?= $this->form3ds ?>
	</div><?php
	$this->headScript()->captureStart();
	if(!empty( $this->form3ds)){
		 ?>
		 $(function(){
			var form = $("form.3ds")
			form.submit();
		})
		<?php 
	}else{
		?>
		setTimeout(function(){
			location.reload();
		}, 5000);
		<?php
	}
	$this->headScript()->captureEnd(); 
}
/*	
?><p class="">
<a class="btn btn-default" href="<?= $this->url([], 'hotels') ?>">Поиск других отелей</a>
</p><?php
*/
//echo '<pre>';print_r($this->book);echo '</pre>';

?></div>
<style type="text/css">

.page {
    max-width: 500px;
    margin: 10px auto;
}

.alert form{
	text-align: center;	
}
.alert{
	max-width: 600px;
	margin: 30px 0;
}
.hotel {
    background: #F2F2F2;
    border-radius: 8px;
    padding: 30px 30px 15px;
    margin: 30px 0;
}
.hotel_name{
	color: #337ab7;
    font-size: 20px;
    font-weight: bold;
}
.room_name {
    font-weight: bold;
}
</style>