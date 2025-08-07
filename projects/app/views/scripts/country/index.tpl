<?php ?>
<ol class="header">
	<li>Страны</li>
</ol>
<p class="help">Список стран используется при создании  заявки на оформление визы

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_country_add'); ?>">Добавить</a>


<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего стран: '.count($this->list);
$langs = TextModel::$LANG;

?><table class="table">
	<tr>
		<th>Код</th>
		<th>Виза</th>
		<?php foreach($langs as $lang): ?>
			<th>Название <?= $lang ?></th>
		<?php endforeach; ?>
		
	</tr>
<?php
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_country_edit');
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	echo '<td>'.($l->visa ? 'Да':'Нет').'</td>';
	foreach($langs as $lang) {
		$name =  !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '<td><a href="'.$url.'">'.$name.'</a></td>';
	}
	echo '</tr>';
}
echo '</table>';

?>
