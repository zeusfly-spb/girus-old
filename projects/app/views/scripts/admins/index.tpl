<ol class="header">
  <li>Сотрудники</li>
</ol>
<p>
	<a class="btn btn-primary" href="<?php echo $this->url([], 'admin_admin_add'); ?>">
		<span class="glyphicon glyphicon-plus"></span> Добавить 
	</a>
	<!--
	<a class="btn btn-default" onclick="$('#search-form').toggle()">
		<span class="glyphicon glyphicon-search"></span> Поиск 
	</a>
	-->
</p>

<?php
if(empty($this->list)){
	?><div class="alert alert-info" role="alert">Не найдено ни одного администратора</div><?php
	return;
}

$iActive = '<span class="text-success"><span class="glyphicon glyphicon-ok-circle"></span> Активен</span>';
$iLocked = '<span class="text-danger"><span class="glyphicon glyphicon-ban-circle"></span> Заблокирован</span>';
echo '<div class="list">';
foreach($this->list as $l){
	
	echo '<div class="row item">';

	echo '<div class="col-md-4">';
	echo $l->name;
	echo '</div>';

	echo '<div class="col-md-4">';
	echo $l->login;
	echo '</div>';

	echo '<div class="col-md-2">';
		echo ($l->status ? $iActive : $iLocked);
	echo '</div>';	
	echo '<div class="col-md-2 text-right">';
		$href = $this->url(['id'=>$l->id], 'admin_admin_edit');
		echo '<a class="btn btn-default" href="'.$href.'">Открыть</a>';
	echo '</div>';
	
	echo '</div>';
}
echo '</div>';


?><style>
.list{
	border-bottom: 1px solid #ddd;
}
.item{
	border-top: 1px solid #ddd;
	padding:20px 0;
}

.name{
	font-size: 18px; 
	font-weight: bold; 
}
</style>
