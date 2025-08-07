<?php 
//$this->placeholder('top')->captureStart(); 
//echo $this->partial('index/search_form.tpl', ['search' => $this->search]);
//$this->placeholder('top')->captureEnd(); 
$title = 'Гиды';

echo '<h2>'.$title.'</h2>';

if(empty($this->list)){
	echo '<p>Ничего не найдено. Попробуйте поискать другие варианты';
	return; 
}

echo $this->next;


echo $this->partial('index/list.tpl', ['list' => $this->list, 'next'=>$this->next, 'isPartner' => $this->isPartner]);






?><script><?php $this->jsStart(); ?>
$(function(){
	$(document).on('click', 'a.btn-next', function(e){
		e.preventDefault();
		var a = $(this), url = a.attr('href');
		a.delay(500).queue(function() { $(this).addClass('loading') });
		
		$.get(url)
		 .done(function(res){
		 	res = $(res)
		 	var items = res.find('.service-list .service');
		 	console.log("load", items.length)
		 	$('.service-list').append(items)//.masonry('appended', items);
		 	$('.list-next').replaceWith(res.find('.list-next'))
		 }) 
	})
	
})



<?php $this->jsEnd(); ?></script><?php

?><style>
	.list-next{
		text-align:center;
	}

	.btn-next{
		display: inline-block;
		width: 90px;
		height: 60px;
		border-radius: 4px;
		border: 2px solid #333;
		color:#333;
		text-decoration: none!important;
		font-size: 16px;
		line-height: 56px;

	}
	.btn-next.loading{
		background-repeat: no-repeat; 
		background-position: center center;
		background-image: url(/img/loader.gif);
		color: transparent;
		border-color: #ddd;
	}


	.tour-list{
		margin:70px -15px 0;
	}
	.tour{
		width: 370px;
		padding-bottom: 30px;
	}
	.tour .img{
		height: 300px;
		border-radius: 8px;
		position: relative;
		background-color: #eee;
	}



	.tour .img .rating{
		position: absolute;
		left: 30px;
		top: 30px;
	}
	.tour .info{
		position: relative;
		border-radius: 8px;
		margin-top: -30px; 
		z-index: 100;
		padding:35px 30px 30px; 
		background: #F2F2F2;
		line-height: 30px;
	}
	.tour .info .name{
		font-weight: bold;
		font-size: 25px;
	}
	.tour .info .params > div{
		display: inline-block;
		margin-right: 30px;
	}
	.tour .info .params i{
		margin-right: 15px;
	}
	
	.tour .info .teaser{
		padding-left: 15px;
		margin: 0;
	}

	

	h2{
		font-weight: bold;
		font-size: 45px;
		line-height: 55px;
		text-align: center;
		margin-top: 90px; 
	}
	.sort{
		margin-top:22px;
		text-align: center;
	}
	.sort > div{
		display: inline-block;
		margin: 0 15px; 
	}
	.sort a{
		color: #333;
		text-decoration: none!important;
		border-bottom: 1px solid transparent;
		cursor: pointer;
	}
	.sort .active a{
		border-bottom: 1px dashed #333;
	}
	.sort a:hover{
		border-bottom: 1px solid #333;
	}

	
</style>

