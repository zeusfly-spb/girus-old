<?php ?>
<ol class="header">
	<li>Кол-во участников</li>
</ol>
<p class="help">Список используется при создании, отображении и поиске мероприятия для поля "Количество участников".

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_partcount_add'); ?>">Добавить</a>

<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего вариантов кол-ва участников: '.count($this->list);
$langs = TextModel::$LANG;
?><table class="table">
	<tr>
		<th>Код</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
		<th>Тип услуги</th>
	</tr>
<?php
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_partcount_edit');
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	foreach($langs as $lang) {
		echo '<td><a href="'.$url.'">';
		echo !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '</a></td>';
	}
	$types = array_values($l->_service_type);
	echo '<td>'.implode(', ',$types).'</td>';
	echo '</tr>';
}
echo '</table>';

?>
