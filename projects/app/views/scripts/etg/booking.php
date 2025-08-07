<?php 

?><h1>Бронирование отеля</h1><?php
if(empty($this->book)){
	echo '<p>Заказ не найден';
	return;
}
if($this->cancelUrl){
	?><p>Отменить бронирование
	<form mehod="post">
		<input type="submit" name="cancel" class="btn btn-default" value="Отменить бронирование">
	</form>
	<?php
}

echo '<pre>';print_r($this->book);echo '</pre>';
