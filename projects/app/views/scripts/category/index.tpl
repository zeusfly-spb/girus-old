<?php ?>
<ol class="header">
	<li>Категории</li>
</ol>
<p class="help">Список используется при создании, отображении и поиске тура для поля "Категория".

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_category_add'); ?>">Добавить</a>

<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего категорий: '.count($this->list);
$langs = TextModel::$LANG;
?><table class="table">
	<tr>
		<th>Код</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
		<th>Тип</th>
	</tr>
<?php
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_category_edit');
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	foreach($langs as $lang) {
		echo '<td><a href="'.$url.'">';
		echo !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '</a></td>';
	}
	echo '<td>'.$l->_service_type.'</td>';
	echo '</tr>';
}
echo '</table>';

?>
