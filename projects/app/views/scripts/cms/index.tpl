<?php ?>
<ol class="header">
	<li>Статьи</li>
</ol>
<p class="help">Статьи для раздела "События"

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_cms_add'); ?>">Добавить</a>


<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего статей: '.count($this->list);
$sections = $this->section;

?><table class="table">
	<tr>
		<th>Раздел</th>
		<th>Код</th>
		<th>Статус</th>
		<th>Дата</th>
		<th>Заголовок</th>
		<th></th>
	</tr>
<?php
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_cms_edit');
	?><tr>
		
	<td><?= $sections[$l->section] ?></td>
	<td><?= $l->id ?></td>
	<td><?= $l->_status ?></td>
	<td><?= $l->_date ?></td>
	<td><?= $l->header ?></td>
	<td class="text-right">
		<a class="btn btn-default btn-sm" href="<?= $url ?>">Открыть</a>
	</td>
	</tr><?php
}
echo '</table>';

?>
