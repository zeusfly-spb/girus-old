<?php

$url = $this->url([], 'admin_feedback');
?><ol class="header"><li><a href="<?= $url ?>">Отзывы</a></li></ol><?php




echo '<p>Изменение статуса недоступно.';
echo '<p>Вернуться к <a href="'.$url.'">Списку отзывов</a>';

