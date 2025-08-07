<?php 
L('events'); 


?><h2 class="submenu"><ul><?php 
$section = $this->section;
foreach ($this->sections as $s){
	$selected = $s->id == $section->id;
	$cls = $selected ? 'active' : '';
	$url = $this->url(['section'=>$s->id], 'section');
	?><li class="<?= $cls ?>">
		<a href="<?= $url ?>">
			<?= LF($s) ?>
		</a>
	</li><?php 
}
?>
		<li>
			<a href="/ru/howitworks">
				<?= L('events-howitworks-header') ?>
			</a>
		</li></ul></h2><?php

$l = $this->item;
if($l->header){
	?><h3><?= $l->header ?></h3><?php
}

?><div class="event">
		<div class="date"><?= $l->_date ?></div>
		<div class="teaser"><?= $l->teaser ?></div>
		<div class="content"><?= $l->content ?></div>
</div><?php


if(!empty($l->_gallery)){
	$this->headScript()->appendFile('/js/service-gallery.js?t='.time());
	?><div class="gallery" data-gallery=""><?php
	foreach ($l->_gallery as $g){
		?><img src="<?= $g->_img ?>" ><?php
	}
	?></div><?php
} 


?><style type="text/css">

.event{
	margin: 30px 0;
}
.event .date{
	Qmargin-bottom: 10px;
}
.event .teaser{
	margin-bottom: 20px;
	color: #666;
}
.event .content h2{
   font-size: 20px;
}

.gallery > img{
	width: 100%;
	height: auto; 
	margin-bottom: 30px; 
}

.gallery{
	margin: 0 auto;
}
.gallery-view{
	position: relative;
	background-color: #fff;
	background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
}
.gallery-nav{
	position: relative;
	max-width: 768px; 
	margin: 0 auto;
}
.gallery-prev,.gallery-next{
	position: absolute;
	display: block;
	width: 60px;
	height: 60px;
	background-position: center center;
    background-repeat: no-repeat;
	border-radius: 4px;
	cursor: pointer;
	z-index: 500;
} 

.gallery-prev{
	background-image: 
		url(/img/arrow-left.svg),
		linear-gradient(180deg, #286BB3 0%, #69ACDF 100%);
}
.gallery-next{
	background-image: 
		url(/img/arrow-right.svg),
		linear-gradient(180deg, #286BB3 0%, #69ACDF 100%);
}
.gallery-list{
	position: relative;
	overflow: hidden;
	width: 710px;
	height: 120px;
	margin: 10px auto;
}
.gallery-wrap{
	position: absolute;
	white-space: nowrap;
}
.gallery-icon{
	display: inline-block;
	width: 170px;
	height: 120px;
	background-size: cover;
	background-position: center center;
	background-repeat: no-repeat;
	margin-right: 10px;
	cursor: pointer;
}
.gallery-icon.selected, 
.gallery-icon:hover{
	filter: brightness(0.5);

}

.gallery-view{ height: 400px; }
.gallery-prev{ top:-215px;left:-10px;}
.gallery-next{ top:-215px;right: -10px;}
.gallery-list{ display: none;}

@media (min-width: 768px){
	.gallery-view{ height: 570px;}
	.gallery-list{ display: block;}
	.gallery-prev{ top:30px;left:0;}
	.gallery-next{ top:30px;right: 0;}
}

.content-section {
	padding: 36px 18px;
}

 .search-section {
	 box-shadow: 0 4px 16px rgba(0, 0, 0, 0.05);
 }

.search-section,
.search-section .gradient,
.search-section .smoke{
	background: none;
}

.search-section .search-form-wrapper{
	display: none;
}

.burger-menu span {
	border: 1px solid #20244A;
}

header nav .phone-wrapper,
header nav .currency-wrapper,
header nav .currency-wrapper a,
header nav .phone-wrapper a{
	color: #20244A
}

header nav .currency-wrapper .dropdown img, #side-menu .language .dropdown img{
	content:url("../../../img/dd_dark.svg");
}

header nav .currency-wrapper .account a{
	color: #FF6F1E;
}

@media(min-width: 992px)
{
	.content-section{
		padding: 87px;
	}
}

</style><?php
