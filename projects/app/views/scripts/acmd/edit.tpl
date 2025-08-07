<?php 
$item = $this->item;
?><ol class="header">
  <li><a href="<?php echo $this->url([], 'admin_acmd'); ?>">Размещение</a></li>
  <li><?php echo $item->_name->default; ?></li>
</ol><?php 
echo $this->form; 






?><h3>Варианты этого размещения</h3><?php

$urlAdd = $this->url(['id'=>$item->id], 'admin_star_add');

?><p><a class="btn btn-default" href="<?= $urlAdd  ?>">Добавить</a><?php

$stars = $this->stars;
if(empty($stars)){
	echo '<p>Список вариантов пуст';
	return;
}

$langs = TextModel::$LANG;
?><table class="table">
	<tr>
		<th>Код</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
	</tr>
<?php
foreach ($stars as $l){
	$url = $this->url(['id'=>$l->id], 'admin_star_edit');
	echo '<tr class="child"><td>'.$l->id.'</td>';
	foreach($langs as $lang) {
		$name =  !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '<td><a href="'.$url.'">'.$name.'</a></td>';
	}
	echo '</tr>';
}
?></table><?php
