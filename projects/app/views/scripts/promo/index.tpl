<?php ?>
<ol class="header">
	<li>Промокоды</li>
</ol>

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_promo_add'); ?>">Добавить</a>


<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего кодов: '.count($this->list);

?><table class="table">
	<tr>
		<th>Промокод</th>
		<th>Статус</th>
		<th>Скидка</th>
		<th>Действует на</th>
		<th>Срок действия</th>
		<th>Лимит</th>
		<th>Использован</th>
		<th></th>
	</tr>
<?php
foreach($this->list as $l){
	
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	echo '<td>'. $l->_status.'</td>';
	echo '<td>'.$l->_value.' '.$l->_unit.'</td>';
	echo '<td>'.$l->_service_type.'</td>';
	echo '<td>'.$l->_expired.'</td>';
	echo '<td>'.$l->_count.'</td>';
	echo '<td>'.$l->used.'</td>';
	$url = $this->url(['id'=>$l->id], 'admin_promo_edit');
	echo '<td><a class="btn btn-default btn-sm" href="'.$url.'">Открыть</a></td>';
	echo '</tr>';
}
echo '</table>';

?>
