<?php ?>
<ol class="header">
	<li>Питание</li>
</ol>
<p class="help">Список используется при создании, отображении и поиске тура для поля "Тип питания".

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_food_add'); ?>">Добавить</a>


<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего типов питания: '.count($this->list);
$langs = TextModel::$LANG;
?><table class="table">
	<tr>
		<th>Код</th>
		<th>Сокращение</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
	</tr>
<?php
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_food_edit');
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	echo '<td>'.$l->code.'</td>';
	foreach($langs as $lang) {
		echo '<td><a href="'.$url.'">';
		echo !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '</a></td>';
	}
	echo '</tr>';
}
echo '</table>';

?>
