<?php 

?><ol class="header">
  <li><a href="<?php echo $this->url([], 'admin_region'); ?>">Направления</a></li>
  <li><?php echo $this->item->_name->default; ?></li>
</ol><?php 
echo $this->form; 


$urlAdd = $this->url(['id' => $this->item->id], 'admin_target_add');
?><h3>Направления в этом регионе</h3>

<p><a class="btn btn-default" href="<?= $urlAdd ?>">Добавить направление</a>


<?php

if(empty($this->targets)) return;

$langs = TextModel::$LANG;

?><table class="table">
<tr>
	<th>Код</th>
	<?php foreach($langs as $lang): ?>
		<th>Название <?= $lang ?></th>
	<?php endforeach; ?>
	<th>Seo-ссылка</th>
	<th>Обложка</th>
	<th>Описание</th>
</tr><?php


foreach ($this->targets as $t){
	$url = $this->url(['id'=>$t->id], 'admin_target_edit');
	?><tr class="target">
	<td><?= $t->id ?></td>
	<?php
	foreach($langs as $lang) {
		$name =  !empty($t->_name->$lang) ? $t->_name->$lang : '-';
		echo '<td><a href="'.$url.'">'.$name.'</a></td>';
	}
	?>
	<td><?= $t->link ?></td>
	<td class="text-center"><?= empty($t->img) ? '-' : '+' ?></td>
	<td class="text-center"><?= empty($t->info) ? '-' : '+' ?></td>
	</tr><?php
}


