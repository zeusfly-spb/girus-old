<?php 
L('events'); 

?>
<h2 class="submenu"><ul><?php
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
?><li>
	<a href="/ru/howitworks">
		<?= L('events-howitworks-header') ?>
	</a>
</li>
	</ul></h2>


<div class="event-list row"><?php

foreach ($this->list as $l){
	$img =  '/img/transparent.png';
	if(!empty($l->_gallery)) $img = $l->_gallery[0]->_img;
	$style = 'background-image:url('.$img.')';

	$url = $this->url(['id'=>$l->id], 'article');
	?><a href="<?= $url ?>" class="col-xs-12 col-sm-6 col-md-4 ol-lg-3 col">
	<div class="event row">
		<div class="event-img">
			<div class="img" style="<?= $style ?>"></div>
		</div>
		<div class="event-info">
			<div class="header"><?= $l->header ?></div>
			<div class="teaser"><?= $l->teaser ?></div>
			<div class="date"><?= $l->_date ?></div>
		</div>
	</div>
	</a><?php
}
?></div>
<style>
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
		content:url("../img/dd_dark.svg");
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
</style>
<?php
