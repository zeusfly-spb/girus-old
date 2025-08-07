<?php

?><ol class="header">
	<li>Перевод</li>
</ol><?php

$p = (object)['level' => 0];

if($this->isTest()){

	$url = $this->url([], 'admin_text_auto');
	echo '<a href="'.$url.'" class="btn btn-default">Загрузить ключи</a><br>';

	$url = $this->url([], 'admin_text_deploy');
	echo '<a href="'.$url.'" class="btn btn-default">Скопировать на боевой</a><br>';
}



?><p>
<div class="list-header clearfix">
	<a href="#" class="link-expand">Развернуть</a> |
	<a href="#" class="link-collapse">Свернуть</a> 
	<div class="stat"><?php
	
	$r = array_values($this->index);
	$lang = $r[0]->lang;
	foreach($lang as $l=>$c)
		echo '<span>'.$l.'</span>';
	
	?></div>
</div>
<div class="index"><?php


foreach ($this->index as $k=>$r){

	
	for($i = $p->level; $i < $r->level; $i++){
		echo '<div class="sublist l'.$i.'" id="sublist-'.$p->id.'">';
	}
	for($i = $p->level; $i > $r->level; $i--) echo '</div>';
	
	
	echo '<div class="clearfix item '.$r->type.'" id="'.$r->id.'">';
	if($r->type == 'list'){
		echo '<i class="far fa-folder"></i> '.$r->name;	
		//echo json_encode($r->lang);
	}else{
		$url = $this->url(['id'=>$r->id], 'admin_text_edit');
		echo '<i class="far fa-file-alt"></i> ';
		echo '<a href="'.$url.'">'.$r->name.'</a>';	
	}
	//echo json_encode($r->lang);
	// статистика
	echo '<div class="stat">';
	//echo $r->total;
	foreach($r->lang as $l=>$c){
		if($c == 0)
			$class = 'danger';
		else if($c == $r->total) 
			$class = 'success';
		else 
			$class = 'warning';
		
		if($c == 0) $c = '—';
		else if($r->type != 'list') $c = '+';
		echo '<span class="'.$class.'">'.$c.'</span>';
	}
	echo '</div>';
	echo '</div>';
	$p = $r;
}

echo '</div>';
/*
if($this->isTest()){
	echo '<pre>';
	foreach ($this->index as $k=>$r){
		if($r->level == 0)
			echo "\n";
		if($r->type == 'list')
			continue;
		echo "$k\n";
	} 
	echo '</pre>';
}
*/

?><script><?php $this->jsStart(); ?>
$(function(){
	
	function collapse() {
		$('.index .sublist').hide()
		//$('.index .l0').show()
		//$('.index > .item.list > i').toggleClass('fa-folder fa-folder-open') 
		$('.index > .item.list > i')
		.removeClass('fa-folder-open').addClass('fa-folder') 
	}
	function expand() {
		$('.index .sublist').show()
		iopen($('.index i')) 
	}
	function iopen(i){
		i.removeClass('fa-folder').addClass('fa-folder-open') 
		
	}


	collapse();
	expandPath(location.hash);
	function expandPath(id) {
		if(id == '') return;
		var e = $(id);
		if(e.length == 0) return;
		iopen(e.find('i'))
		$('#sublist-'+id.substring(1)).show()
		e.parents('.sublist').show().each(function(){
			console.log($(this).prev().text())
			iopen($(this).prev().find('i'))
		})
		e.css({fontWeight:'bold'});


	}




	$('a.link-expand').click(function(e){
		e.preventDefault()
		expand();
	})
	$('a.link-collapse').click(function(e){
		e.preventDefault()
		collapse();
	})


	$('.index').on('click', '.item.list', function(e){
		e.preventDefault()
		var e = $(this), 
			id = e.attr('id'),
			key = '#sublist-'+id,
			list = $('.index').find(key);
		e.find('i').toggleClass('fa-folder fa-folder-open') 
		list.slideToggle('fast');
		
	})
})
<?php $this->jsEnd(); ?></script><?php

?><style>
	.list-header{padding: 5px; }
	.item{padding: 5px; }
	.item:hover{background: #eee; }
	.list{cursor:pointer;}
	.l0{padding-left:20px;}
	.l1{padding-left:40px;}
	.l2{padding-left:60px;}
	.l3{padding-left:80px;}
	.l4{padding-left:100px;}

	.stat{
		float: right;
	}
	.stat>span{
		display: inline-block;
		min-width: 20px;
		padding: 0 5px;
		height: 20px;
		text-align: center;
		margin: 0 5px;
		border-radius: 10px;
		color: #fff;
		font-weight: bold;  
		background: #aaa;
	}

	.stat>span.success{
		background: #5cb85c;
	}
	.stat>span.warning	{
		background: #f0ad4e;
	}
	.stat>span.danger{
		background: #d9534f;

	}
	
	
</style><?php
