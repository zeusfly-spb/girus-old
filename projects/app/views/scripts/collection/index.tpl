<?php ?>
<ol class="header">
	<li>Коллекции</li>
</ol>
<p class="help">Список используется при создании, отображении и поиске тура для поля "Коллекции".

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_collection_add'); ?>">Добавить</a>

<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего коллекций: '.count($this->list);
$langs = TextModel::$LANG;
?><table class="table">
	<tr>
		<th>Код</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
		<th>Seo-ссылка</th>
		<th>На главной</th>
		
	</tr>
<?php
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_collection_edit');
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	foreach($langs as $lang) {
		echo '<td><a href="'.$url.'">';
		echo !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '</a></td>';
	}
	echo '<td>'.$l->link.'</td>';
	echo '<td>'.($l->top ? 'Да' :'-').'</td>';
	
	echo '</tr>';
}
echo '</table>';

?>
