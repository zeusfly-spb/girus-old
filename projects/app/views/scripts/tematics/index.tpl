<?php ?>
<ol class="header">
	<li>Тематики</li>
</ol>
<p class="help">
	Список используется при создании, отображении 
	и поиске тура для поля "Тематика".
</p>

<ul class="nav nav-tabs" role="tablist"><?php
	$type = $this->type; 
	foreach($this->types as $t => $name){
		$class = ($type == $t) ? 'active' : '';
		$url = $this->url(['type'=>$t], 'admin_tematics_type');

		?><li role="presentation" class="<?= $class ?>" >
			<a href="<?= $url ?>" role="tab"><?= $name ?></a>
		</li><?php
	}
?></ul><?php


$url = $this->url(['type' => $type], 'admin_tematics_add');


?><p><a class="btn btn-default" href="<?=  $url ?>">Добавить</a><?php

$list = $this->list;

if(empty($list)){
	echo '<p>Список пуст';
}else{

	echo '<p>Всего тематик: '.count($this->list);
	$langs = TextModel::$LANG;
	?><table class="table">
		<tr>
			<th>Код</th>
			<th>Название</th>
			<th>В категориях</th>
			<th>Перевод</th>
		</tr>
	<?php
	foreach($list as $l){
		$url = $this->url(['id'=>$l->id], 'admin_tematics_edit');
		$trans = [];
		foreach($langs as $lang){
			//if($lang == 'ru') continue;
			$text = !empty($l->_name->$lang) ? $l->_name->$lang : '-';
			$trans[] = "$lang: $text";
		}
		$trans = implode('<br>', $trans);
		
		?><tr>
		<td><?= $l->id?></td>
		<td><a href="<?= $url?>"><?= $l->_name->default ?></a></td>
		<td><ul><?php

		foreach ($l->_category as $c){
			$url = $this->url(['id'=>$c->id], 'admin_category_edit');
			?><li><a href="<?= $url ?>"><?= $c->_name->default ?></a></li><?php
		}

		?></ul></td>
		<td><?= $trans ?></td>
		</tr><?php
	}
	?></table><?php
}
?></div><?php


?>
<style>
.nav-tabs{
	margin-bottom:  20px;
}
.table ul{
	margin: 0;
	padding-left:15px; 
}	
</style>

#excursion

