<?php ?>
<ol class="header">
	<li>Достопримечательности</li>
</ol>
<p class="help">Список для карты на главной странице.

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_sight_add'); ?>">Добавить</a>


<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего достопримечательностей: '.count($this->list);
$langs = TextModel::$LANG;

?><table class="table">
	<tr>
		<th>Код</th>
		<th>Фотография</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
		<th>Координаты</th>
	</tr>
<?php
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_sight_edit');
	$map = 'http://maps.yandex.ru/?text='.preg_replace('/ /', '',  $l->geo);
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	echo '<td><img src="'.$l->_rimg[$this->currentRoute()].'"></td>';
	foreach($langs as $lang) {
		$name =  !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '<td><a href="'.$url.'">'.$name.'</a></td>';
	}

	echo '<td><a href="'.$map.'" target="_map" title="Показать на картах Яндекс">карта</a></td>';
	echo '</tr>';
}
echo '</table>';

?>
<style>
.table img{
	max-height: 50px; 
}
.table>tbody>tr>td{
	vertical-align: middle;	
}
</style>