<?php

?><ol class="header"><li>Направления</li></ol>
<p class="help">
		Список направлений используется при создании, отображении и поиске услуг.
</p><?php

$urlAdd = $this->url([], 'admin_region_add');
?><p><a class="btn btn-default" href="<?= $urlAdd ?>">
	Добавить регион
</a><?php

if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

$langs = TextModel::$LANG;


?><table class="table">
	<tr>
		<th>Код</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
		<th>Обложка</th>
		<th>Описание</th>
	</tr>
<?php
foreach($this->list as $r){
	$url = $this->url(['id'=>$r->id], 'admin_region_edit');
	?><tr class="region">
	<td><?= $r->id ?></td>
	<?php
	foreach($langs as $lang) {
		$name =  !empty($r->_name->$lang) ? $r->_name->$lang : '-';
		echo '<td><a href="'.$url.'">'.$name.'</a></td>';
	}
	?>
	<td class="text-center"><?= empty($r->img) ? '-' : '+' ?></td>
	<td class="text-center"><?= empty($r->info) ? '-' : '+' ?></td>
	</tr><?php

	foreach ($r->targets as $t){
		$url = $this->url(['id'=>$t->id], 'admin_target_edit');
		?><tr class="target">
		<td><?= $t->id ?></td>
		<?php
		foreach($langs as $lang) {
			$name =  !empty($t->_name->$lang) ? $t->_name->$lang : '-';
			echo '<td><a href="'.$url.'">'.$name.'</a></td>';
		}
		?>
		<td class="text-center"><?= empty($t->img) ? '-' : '+' ?></td>
		<td class="text-center"><?= empty($t->info) ? '-' : '+' ?></td>
		</tr><?php
	}
}
if($this->noregion){
	$colspan = 4 + count($langs);
	?><tr class="region text-danger"><td colspan="<?= $colspan ?>>"><h3>Регион не настроен</h3></td></tr><?php
	foreach ($this->noregion as $t){
		$url = $this->url(['id'=>$t->id], 'admin_target_edit');
		?><tr class="target">
		<td><?= $t->id ?></td>
		<?php
		foreach($langs as $lang) {
			$name =  !empty($t->_name->$lang) ? $t->_name->$lang : '-';
			echo '<td><a href="'.$url.'">'.$name.'</a></td>';
		}
		?>
		<td class="text-center"><?= empty($t->img) ? '-' : '+' ?></td>
		<td class="text-center"><?= empty($t->info) ? '-' : '+' ?></td>
		</tr><?php
	}


}



echo '</table>';

?>
<style>
.table .region a{
	font-size:120%;
	font-weight: bold;
}
.table .target a{
	margin-left: 20px;
}
.table img{
	max-height: 50px;
}
.table>tbody>tr>td{
	vertical-align: middle;
}
</style>
