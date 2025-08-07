<?php


$url = $this->url(['id'=>$thid->id], 'admin_order');
?><ol class="header">
	<li><a href="<?= $this->url([], 'admin_orders')?>">Заявки</a></li>
	<li><a href="<?= $url ?>">Заявка № <?= $l->id ?></a></li>
	<li>Изменить стату</li>

</ol><?php



echo '<p>Изменение статуса недоступно.';
echo '<p>Вернуться на <a href="'.$url.'">страницу заявки</a>';

