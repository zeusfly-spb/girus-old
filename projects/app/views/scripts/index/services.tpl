<?php 
 L('services');
 L('servicepage');


$this->placeholder('top')->captureStart(); 
echo $this->partial('index/search_form.tpl', ['search' => $this->search]);
$this->placeholder('top')->captureEnd(); 
	
$services = $this->servicesContent();

?><h2 class="title"><?= L('servicepage-header') ?></h2>
<div class="service-list"><?php
foreach($services as $service){
	list($route, $icon, $name) = $service;
	$text =  count($service) > 3 ? $service[3] : ''; 

	$url = empty($route) ? '#' : $this->url([], $route);
	?><div class="service-item">
		<a class="block-link" href="<?= $url ?>">
		<div class="service-card">
			<div class="service-icon"><img src="/img/icons/<?= $icon ?>"></div>
			<div class="service-name"><?= $name ?></div>
			<div class="service-text"><?= $text ?></div>
			<a class="service-link" href="<?= $url ?>"><?= L('servicepage-link')?></a>
		</div>	
		</a>
	</div><?php
}
?></div><?php

?><style type="text/css">
.service-list{
	margin: 70px 0;
}
.service-item{
}


a.block-link{
	text-decoration: none!important;	
	color:inherit;
}
.service-card{
	width: 370px;
	background: #F2F2F2;
	border-radius: 8px;
	padding: 50px 30px 30px;
	margin-bottom: 30px; 
}
.service-card:hover{
	box-shadow: 0px 25px 25px rgba(0, 0, 0, 0.4);	
}
.service-icon{
	width: 120px;
	height: 120px;
	border-radius: 50%; 
	background: linear-gradient(180deg, #286BB3 0%, #69ACDF 100%);
	margin: 0 auto;	
	text-align: center;
	line-height: 130px;	
}
.service-name{
	text-align: center;
	font-weight: bold;
	font-size: 25px;
	line-height: 30px;
	margin: 16px 0 20px;
}
.service-text{
	margin: 20px 0 40px;
}
.service-link{
	display: block;
	text-align: center;
}

</style><?php

$this->headScript()->appendFile('/js/masonry.pkgd.min.js');
?><script><?php $this->jsStart(); ?>
$(function(){
	var masonry = $('.service-list').masonry({
		itemSelector: '.service-item',
		//columnWidth: 360,
		gutter: 30,
		resize: true
	});

})
<?php $this->jsEnd(); ?></script><?php


