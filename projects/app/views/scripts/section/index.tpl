<?php ?>
<ol class="header">
	<li>Подразделы</li>
</ol>
<p class="help">Подразделы статей.

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_section_add'); ?>">Добавить</a>

<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего подразделов: '.count($this->list);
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
	$url = $this->url(['id'=>$l->id], 'admin_section_edit');
	echo '<tr class="parent"><td>'.$l->id.'</td>';
	foreach($langs as $lang) {
		$name =  !empty($l->_name->$lang) ? $l->_name->$lang : '-';
		echo '<td><a href="'.$url.'">'.$name.'</a></td>';
	}
	echo '</tr>';

}
?></table>

