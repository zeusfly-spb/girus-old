<?php /*
<ol class="header">
	<li>Направления</li>
</ol>
<p class="help">Список направлений используется при создании, отображении и поиске услуги "Тур" .

<p><a class="btn btn-default" href="<?php echo $this->url([], 'admin_target_add'); ?>">Добавить</a>


<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего направлений: '.count($this->list);

?><table class="table">
	<tr>
		<th>Код</th>
		<th>Обложка</th>
		<th>Название</th>
		<th>На главной</th>
		
	</tr>
<?php
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_target_edit');
	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	echo '<td><img src="'.$l->_img.'"></td>';
	echo '<td><a href="'.$url.'">'.$l->name.'</a></td>';
	echo '<td>'.($l->top ? 'Да':'Нет').'</td>';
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
*/
