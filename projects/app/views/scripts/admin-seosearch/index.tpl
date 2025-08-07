<?php ?>
<ol class="header">
	<li>Seo-ссылки</li>
</ol>

<?php
if(empty($this->list)){
	echo '<p>Список пуст';
	return;
}

echo '<p>Всего ссылок: '.count($this->list);
#$langs = TextModel::$LANG;

?><table class="table">
	<tr>
		<th>Код</th>
		<th>Ссылка</th>
		<th>Фильтр</th>
		<th>Заголовок</th>
	</tr>
<?php
//echo '<pre>'; print_r($this->list[0]); echo '</pre>';
foreach($this->list as $l){
	$url = $this->url(['id'=>$l->id], 'admin_seosearch_edit');
	$title =  $l->_title->default;
	$link = $l->type.'/'.$l->link;
	$filter = [];
	foreach($l->_filter as $k => $v)
		$filter[] = '<span class="text-muted">'.$k.':</span> '.$v;
	$filter = implode('<br>', $filter);

	echo '<tr>';
	echo '<td>'.$l->id.'</td>';
	echo '<td><a href="'.$url.'">'.$link.'</td>';
	echo '<td>'.$filter.'</td>';




	echo '<td><a href="'.$url.'">'.$title.'</a></td>';
	echo '</tr>';
}
echo '</table>';


?>
<style>
.table>tbody>tr>td{
	vertical-align: middle;
}
</style>
