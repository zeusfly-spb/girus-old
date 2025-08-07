<?php ?>
<ol class="header">
	<li>Размещение</li>
</ol>
<p class="help">Список используется при создании, отображении и поиске тура для поля "Размещение".

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_acmd_add'); ?>">Добавить</a>

<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего вариантов размещения: '.count($this->list);
$langs = TextModel::$LANG;
?><table class="table">
	<tr>
		<th>Код</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
	</tr>
<?php
$stars = $this->stars;
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_acmd_edit');
	echo '<tr class="parent"><td>'.$l->id.'</td>';
	foreach($langs as $lang) {
		$name =  !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '<td><a href="'.$url.'">'.$name.'</a></td>';
	}
	echo '</tr>';
	$acmd = $l->id;
	foreach ($stars as $l){
		if($l->acmd != $acmd)
			continue;
		$url = $this->url(['id'=>$l->id], 'admin_star_edit');
		echo '<tr class="child"><td>'.$l->id.'</td>';
		foreach($langs as $lang) {
			$name =  !empty($l->_name->$lang) ? $l->_name->$lang : '-';
			echo '<td><a href="'.$url.'">'.$name.'</a></td>';
		}
		echo '</tr>';
	}


}
?></table>

<style>
	
.table>tbody>tr.parent>td{
	font-weight: bold;
}

.table>tbody>tr.child>td{
	padding-left: 24px;
}
</style>


