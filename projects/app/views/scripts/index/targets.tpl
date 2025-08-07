<?php

$this->placeholder('top')->captureStart();
echo $this->partial('index/search_form.tpl', ['search' => $this->search]);
$this->placeholder('top')->captureEnd();



?><h2 class="title"><?= L('targets-header')?></h2>

<?php
echo '<div class="target-list">';
	echo '<div class="targets">';
	foreach($this->list as $l){
		$url = $this->seoUrl(["target" => $l->id]);
		?><div class="target">
			<div class="cover" style="background-image:url(<?= $l->_rimg[$this->currentRoute()] ?>)">
				<a href="<?php echo $url; ?>"  class="info">
					<div class="name"><?= LF($l) ?></div>
					<div class="cost">
						<?= L('stuff-minprice') ?>
						<span class="curr">
							<?= $l->_search->pricemin ?> ₽
						</span>
					</div>
				</a>
			</div>
		</div><?php
	}


	echo '</div>';
	if($this->next){
		?><div class="list-next">
		<a class="btn-next" href="<?= $this->next ?>"></a>
		</div><?php
	}

echo '</div>';




$this->headScript()->appendFile('/js/masonry.pkgd.min.js');
?><script><?php $this->jsStart(); ?>
$(function(){
	var masonry = $('.targets').masonry({
		itemSelector: '.target',
		//columnWidth: 360,
		gutter: 0,
		resize: true
	});
	$(document).on('click', 'a.btn-next', function(e){
		e.preventDefault();
		var a = $(this), url = a.attr('href');
		a.addClass('loading')

		$.get(url)
		 .done(function(res){
		 	res = $(res)
		 	var items = res.find('.targets .target');
		 	$('.targets').append(items).masonry('appended', items);
		 	//masonry.masonry('reloadItems');
		 	$('.list-next').replaceWith(res.find('.list-next'))
		 })
	})

})



<?php $this->jsEnd(); ?></script><?php

?><style type="text/css">

.bx-wrapper .bx-pager {
	padding-bottom: 35px;
}

.target-list{
	margin: 70px -15px 0;
}

.target{
	width: 400px;
	display: block;
	position: relative;
	/*padding: 0 15px 30px  15px;*/
	padding: 0;
	margin-right: 0;
}

.target .cover{
	position: relative;
	/*width: 370px;*/
	height: initial;
	height: 620px;
	border-radius: 8px;
	box-shadow: 0px 25px 25px rgba(0, 0, 0, 0.2);
}

.target .info{
	display: block;
	position: absolute;
	bottom: 30px;
	right: 30px;
	left: 30px;
	padding: 25px 30px 20px;
	border-radius: 4px;
	background: linear-gradient(180deg, #286BB3 0%, #69ACDF 100%);
	color: #fff;
	line-height: 30px;
	text-decoration: none!important;
}
.target .info .name{
	font-weight: bold;
	font-size: 25px;
	margin-bottom: 5px;

}
.target .info .cost{
	position: relative;
}
.target .info .cost:after{
	content: "";
	position: absolute;
	right: 0;
	top: 8px;

	width: 30px;
	height: 16px;

	background-repeat: no-repeat;
	background-position: center center;
	background-image: url(/img/arrow-right.svg);
}

</style>
