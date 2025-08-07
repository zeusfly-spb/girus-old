<?php
$this->placeholder('top')->captureStart();
$current_route = $this->currentRoute();
$services = $this->servicesContent();
?>
<div class="services-wrapper col-xs-12 col hidden-xs hidden-sm">
	<div class="list"><?php
		foreach($services as $service){
			list($route, $icon, $name) = $service;
			$url = empty($route) ? '#' : $this->url([], $route);
		?><a href="<?= $url ?>">
			<span class="icon">
				<img src="../img/icons/<?= $icon ?>">
			</span>
			<span class="name">
				<?= $name ?>
			</span>
		</a><?php
		}
	?>
	</div>
</div>
<div class="slogan-wrapper col-xs-12 col">
	<div class="centered-block">
		<div class="brand-block">
			<span>
				<?= L('layout-brand') ?>
			</span>
		</div>
		<div class="slogan-block">
			<h1>
				<?= L('layout-slogan') ?>
			</h1>
		</div>
	</div>
</div>
<?php
echo $this->partial('index/search_form.tpl', ['search' => $this->search, 'total'=>$this->total]);
$this->placeholder('top')->captureEnd();
$urlSearch = $this->url([], 'tours');
?>

<!-- БЛОК ЛУЧШИЕ ПРЕДЛОЖЕНИЯ ДЛЯ НОВОГО ДИЗАЙНА -->
<div class="target-wrapper">
	<?php
		if(! empty($this->tours))
	{
	?>
	<h2 class="title">
		<?= L('index-headers-best') ?>
	</h2>
	<div class="target-list">
		<div class="targets-slider">
			<?php
			foreach ($this->tours as $l)
			{
			$price = $this->isPartner ? $l->price_partner : $l->price;
			$url = $urlSearch.'/'.$l->id.'#minprice='.$price;
			$img =  $l->_rimg['tours'];
			?>
			<div class="target">
				<div class="pre_wrapper">
					<a class="wrapper" href="<?= $url ?>">
						<div class="price-part">
							<div class="__background" style="background-image:url(<?= $img ?>)"></div>
							<div class="__price">
								<span>
									<?= L('stuff-minprice') ?> <?= $price ?> ₽
								</span>
							</div>
						</div>
						<div class="info-part">
							<div class="__destination"><?php
								if(! empty($l->_name->ru)){
									$name = prepareName($l->_name->ru, 25);
								?><span><?= $name ?></span><?php
								}
							?>
							</div>
							<div class="__tours"><?php
								if(! empty($l->teaser)){
									// ограничимваем длину текста тизера
									$teaser = prepareTeaser(LF($l, 'teaser'), 60);

									foreach ($teaser as $line){
										?><span><?= $line ?></span><?php
									}
								}
							?></div>
							<div class="location">
								<img src="/img/location mark.png">
								<span><?= LF($l->_target) ?></span>
							</div>
						</div>
					</a>
				</div>
			</div>
			<?php
					}
					?>
		</div>
		<a class="all_targets" href="/ru/tour">
			<?= L('index-alltargets') ?>
		</a>
	</div>
	<?php
		}
function prepareTeaser($text, $maxTeaser){
	$teaser = explode("\n", "$text");

	if(empty($maxTeaser))
		return $teaser;

	$len = 0;
	$lines = [];
	foreach ($teaser as $line){
		$newlen = $len + mb_strlen($line);

		if($len && $newlen > $maxTeaser)
			break;

		$len = $newlen;
		$lines[] = mb_substr($line, 0, $maxTeaser);
	}

	return $lines;
}

function prepareName($text, $maxLength){
	if(empty($maxLength))
		return $text;

	return mb_substr($text, 0, $maxLength);
} ?>
</div>

<div class="advantages-wrapper row">
	<div class="col-xs-6 col-md-3 col">
		<div class="safety-payment">
			<div class="icon"></div>
			<div class="header"><?= L('advantages-payment-header') ?></div>
			<div class="text"><?= L('advantages-payment-text') ?></div>
		</div>
	</div>
	<div class="col-xs-6 col-md-3 col">
		<div class="service-quality">
			<div class="icon"></div>
			<div class="header"><?= L('advantages-quality-header') ?></div>
			<div class="text"><?= L('advantages-quality-text') ?></div>
		</div>
	</div>
	<div class="col-xs-6 col-md-3 col">
		<div class="no-extra-charges">
			<div class="icon"></div>
			<div class="header"><?= L('advantages-charges-header') ?></div>
			<div class="text"><?= L('advantages-charges-text') ?></div>
		</div>
	</div>
	<div class="col-xs-6 col-md-3 col">
		<div class="convenient-search">
			<div class="icon"></div>
			<div class="header"><?= L('advantages-search-header') ?></div>
			<div class="text"><?= L('advantages-search-text') ?></div>
		</div>
	</div>
</div>
<?php
if(! empty($this->collections)){
?>
<!-- БЛОК КОЛЛЕКЦИЙ ДЛЯ НОВОГО ДИЗАЙНА (ДЛЯ МАЛЕНЬКИХ ЭКРАНОВ) -->
<div class="target-wrapper collection-wrapper hidden-sm hidden-md hidden-lg">
	<h2 class="title">
		<?= L('index-headers-collections') ?>
	</h2>
	<span class="sub-title">
		<?= L('index-subheaders-collections') ?>
	</span>
	<div class="target-list">
		<div class="collection-slider-small">
			<?php
			$remnant = $this->collections;
			$collectionLength = count($remnant);
			$offset = 4;
			$chosen = [];

			while($collectionLength > 0)
			{
				if($collectionLength <= $offset){
					$chosen = $remnant;
					$remnant = [];
				}
				else {
					$chosen = array_slice($remnant, 0, $offset, true);
					$remnant = array_slice($remnant, $offset, $collectionLength - $offset, true);
				}

				$collectionLength = count($remnant);
			?>
			<div class="target">
				<div class="pre_wrapper">
					<div class="wrapper">
						<div class="row">
							<?php
				$index = 1;

				foreach($chosen as $item)
				{
              $url = $this->seoUrl(['collection' => $item->id]);
							$total_tours = new LNumber($item->_search->total,'number-tour');
							$colClass = ($index == 1 or $index == 4) ? 'col-xs-12 col' : 'col-xs-6 col';
							$index++;
							?>
							<div class="<?php echo $colClass; ?>">
								<div class="tile-wrapper">
									<a class="tile-background" href="<?php echo $url; ?>" style="<?= $item->_rimg && $item->_rimg[$current_route] ? 'background-image:url('.$item->_rimg[$current_route].')' : ''?>">
										<span class="name"><?= LF($item) ?></span>
										<span class="number-of"><?= $total_tours ?></span>
									</a>
								</div>
							</div>
							<?php
							}
							?>
						</div>
					</div>
				</div>
			</div>
			<?php
			}
			?>
		</div>
		<a class="all_targets" href="/ru/targets">
			<?= L('index-alltargets') ?>
		</a>
	</div>
</div>

<!-- БЛОК КОЛЛЕКЦИЙ ДЛЯ НОВОГО ДИЗАЙНА (ДЛЯ СРЕДНИХ И БОЛЬШИХ ЭКРАНОВ) -->
<div class="target-wrapper collection-wrapper hidden-xs">
	<h2 class="title">
		<?= L('index-headers-collections') ?>
	</h2>
	<span class="sub-title">
		<?= L('index-subheaders-collections') ?>
	</span>
	<div class="target-list">
		<div class="collection-slider-large">
			<?php
			$remnant = $this->collections;
			$collectionLength = count($remnant);
			$offset = 5;
			$chosen = [];

			while($collectionLength > 0)
			{
				if($collectionLength <= $offset){
					$chosen = $remnant;
					$remnant = [];
				}
				else {
					$chosen = array_slice($remnant, 0, $offset, true);
					$remnant = array_slice($remnant, $offset, $collectionLength - $offset, true);
				}

				$collectionLength = count($remnant);
			?>
			<div class="target">
				<div class="pre_wrapper">
					<div class="wrapper">
						<div class="row">
				<?php
				$index = 1;

				foreach($chosen as $item)
				{
          $url = $this->seoUrl(['collection' => $item->id]);
					$total_tours = new LNumber($item->_search->total,'number-tour');
					$colClass = $index > 2 ? 'col-sm-4 col' : 'col-sm-6 col';
					$index++;
				?>
							<div class="<?php echo $colClass; ?>">
								<div class="tile-wrapper">
									<a class="tile-background" href="<?php echo $url; ?>" style="<?= $item->_rimg && $item->_rimg[$current_route] ? 'background-image:url('.$item->_rimg[$current_route].')' : ''?>">
										<span class="name"><?= LF($item) ?></span>
										<span class="number-of"><?= $total_tours ?></span>
									</a>
								</div>
							</div>
							<?php
							}
							?>
						</div>
					</div>
				</div>
			</div>
			<?php
			}
			?>
		</div>
		<a class="all_targets" href="/ru/tour">
			<?= L('index-alltargets') ?>
		</a>
	</div>
</div>
<?php
}
?>

<div class="map-wrapper">
	<?php
	if(! empty($this->sights) )
	{
		$lang="en_US";
		$lang="ru_RU";
		$apiKey = 'cd500dd8-7570-409e-a9e0-eba2d078a0bb';
		$urlMapsApi = "https://api-maps.yandex.ru/2.1/?apikey=$apiKey&lang=$lang";
		$this->headScript()->appendFile($urlMapsApi);
		$this->headScript()->appendFile('/js/map.js');

	?>
	<div class="map-and-title">
		<div class="title-wrapper">
			<h2 class="title">
				<?= L('index-headers-map') ?>
			</h2>
			<div class="switcher-wrapper">
				<span>
					<?= L('index-subheaders-map') ?>
				</span>
				<span>
					<?= L('index-subheaders-list') ?>
				</span>
				<label class="switch">
					<input type="checkbox">
					<span class="slider round"></span>
				</label>
			</div>
		</div>
		<div id="sightmap" class="sightmap hidden-sm hidden-md hidden-lg">
			<div class="map-title">
				<img src="../img/map_title.svg">
			</div>
		</div>
		<div id="sightmap-small" class="sightmap-small hidden-xs hidden-md hidden-lg">
			<div class="map-title">
				<img src="../img/map_title.svg">
			</div>
		</div>
		<div id="sightmap-big" class="sightmap-big hidden-xs hidden-sm">
			<div class="map-title">
				<img src="../img/map_title.svg">
			</div>
		</div>
		<?php
		?>
		<div class="sights clearfix">
			<?php
			foreach ($this->sights as $l)
			{
				$count = new LNumber($l->_search->total,'number-tour');
        $url = $this->seoUrl(['sight' => $l->id]);
				$elem = 'sight'.$l->id;
				$data = [
					'name'=> LF($l),
					'text'=> LF($l, 'info'),
					'img'=>$l->_img,
					'count'=> "$count",
					'url'=> $url,
					'geo'=> $l->geo,
					'elem'=> $elem,
				];
				$data = htmlentities(json_encode($data, JSON_UNESCAPED_UNICODE));
        // data-toggle="modal" data-target="#sight-modal"
			?>
				<a href="<?= $url ?>" class="sight col-xs-12 col-sm-6 col-md-4 col" id="<?= $elem ?>" data-sight="<?php echo $data; ?>">
					<div class="img cover round" style="background-image:url(<?php echo $l->_rimg[$current_route]; ?>)"></div>
					<div class="info">
						<div class="name">
							<?= LF($l) ?>
						</div>
					</div>
				</a>
				<?php
				$l->name.= " ".$l->name;
			}
			?>
		</div>
	</div>
		<div id="sight-modal" class="sight-modal modal fade">
			<div class="content">
				<div class="img cover"></div>
				<div class="info">
					<div class="close-area">
						<span class="close" data-dismiss="modal"></span>
					</div>
					<div class="name"></div>
					<div class="text"></div>
					<div class="sale">
						<a href="#" class="btn-split">
							<span class="count"> 111</span>
							<span class="btn-next"></span>
						</a>
					</div>
				</div>
			</div>
		</div>
	<?php
	} ?>
</div>

<!-- БЛОК ПОДПИСКИ НА РАССЫЛКУ ДЛЯ НОВОГО ДИЗАЙНА -->
<div class="mail-form-wrapper">
	<div class="message"></div>
	<div class="background">
		<div class="title-block">
			<h1>
				<?= L('index-mailform-header') ?>
			</h1>
			<span>
				<?= L('index-mailform-subheader') ?>
			</span>
		</div>
		<div class="form-block">
			<div class="form-fields-wrapper">
				<div class="form-field">
					<input type="text" name="name" placeholder="<?= L('index-mailform-name') ?>">
				</div>
				<div class="form-field">
					<input type="text" name="email" placeholder="<?= L('index-mailform-email') ?>">
				</div>
			</div>
			<div class="subscription-err hidden-md hidden-lg"></div>
			<div class="button">
				<div>
					<?= L('index-mailform-button') ?>
				</div>
			</div>
		</div>
		<div class="subscription-err hidden-xs hidden-sm"></div>
	</div>
</div>

<!-- БЛОК ТАБОВ С ХЕШТЕГАМИ ДЛЯ НООВГО ДИЗАЙНА -->
<!--<div class="tabs-lists-wrapper">
	<div class="dropdown tabs hidden-md hidden-lg">
		<a data-toggle="dropdown" href="#">Популярные регионы</a>
		<ul class="dropdown-menu" role="menu" aria-labelledby="dLabel">
			<li>Популярные регионы</li>
			<li>Виды отдыха</li>
			<li>По сезонам</li>
			<li>Экскурсии</li>
			<li>Многодневные</li>
		</ul>
	</div>
	<ul class="tabs hidden-xs hidden-sm">
		<li class="active-tab">Популярные регионы</li>
		<li>Виды отдыха</li>
		<li>По сезонам</li>
		<li>Экскурсии</li>
		<li>Многодневные</li>
	</ul>
	<div class="lists">
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
		<span class="list-item">#Название</span>
	</div>
</div>-->

<div class="text-wrapper">
	<div class="background">
		<div class="header">
			<h1>
				<?= L('layout-brand') ?>
			</h1>
		</div>
		<div class="text">
			<?= L('index-text') ?>
		</div>
		<div class="button">
			<a href="<?= $this->url([], 'tours') ?>">
				<?= L('index-textbutton') ?>
			</a>
		</div>
	</div>
</div>
<?php
$this->headScript()->appendFile('/js/jquery.bxslider.min.js');
	$this->headLink()->appendStylesheet('/css/jquery.bxslider.min.css');
	?><script><?php $this->jsStart(); ?>
		$(function(){
			$('.targets-slider').bxSlider({
				mode: 'horizontal',
				slideWidth: 320,
				slideMargin: 0,
				minSlides: 1,
				maxSlides: 3,
				moveSlides: 0,
				adaptiveHeight: true,
				touchEnabled: false,
				responsive: true,
				controls: true,
				pager: false,
				infiniteLoop: false,
				hideControlOnEnd: true,
				shrinkItems: true
			});

			$('.collection-slider-small').bxSlider({
				mode: 'horizontal',
				slideWidth: 1106,
				slideMargin: 0,
				minSlides: 1,
				maxSlides: 1,
				moveSlides: 1,
				adaptiveHeight: true,
				touchEnabled: false,
				responsive: true,
				controls: true,
				pager: false,
				infiniteLoop: false,
				hideControlOnEnd: true,
				shrinkItems: false
			});

			$('.collection-slider-large').bxSlider({
				mode: 'horizontal',
				slideWidth: 1106,
				slideMargin: 0,
				minSlides: 1,
				maxSlides: 1,
				moveSlides: 1,
				adaptiveHeight: true,
				touchEnabled: false,
				responsive: true,
				controls: true,
				pager: false,
				infiniteLoop: false,
				hideControlOnEnd: true,
				shrinkItems: false
			});

			$('.sights').on('click', 'a', function(e){
        if ($('.sights').css('display') === 'block') {
          return;
        }
				e.preventDefault();
				var data = $(this).data('sight'),
           $modal = $('#sight-modal')
				console.log("scrollTop", $(document).scrollTop());
				$('.sight-modal .name').text(data.name);
				$('.sight-modal .text').text(data.text);
				$('.sight-modal .count').text(data.count);
				$('.sight-modal .img').css('background-image', 'url(../'+data.img+')');
				$('.sight-modal .sale a').attr('href', data.url);
				$('.sight-modal').show()
						.offset({ top:  $(document).scrollTop() + 10, left: 0 })

        $modal.modal()
			});

			var btn = $('.form-block .button');
			btn.on('click', function (){
				var msg = $('.mail-form-wrapper .message');
				var iname = $('.form-block input[name="name"]');
				var iemail = $('.form-block input[name="email"]');
				var name = iname.val().replace(/\s+/, ' ').trim();
				var email = iemail.val().replace(/\s/, '');
				var err = $('.subscription-err');

				if (!$.trim(name)) {
					err.text('Укажите свое имя');
					iname.focus();

					return
				}
				else if (invalidName(name)) {
					err.text('Недопустимые символы. Только латинские и русские буквы, знаки: " \' ", " . ", " - " и пробел');
					iname.focus();

					return
				}
				else
					err.empty();

				if (!$.trim(email)) {
					err.text('Введите адресс электронной почты');
					iemail.focus();

					return
				}
				else if (invalidEmail(email)) {
					err.text('Введите корректный адресс электронной почты');
					iemail.focus();

					return
				}
				else
					err.empty();

				btn.prop('disabled', true);
				$.post('/ru/subscribe',{name:name, email:email})
						.always(function(){
							btn.prop('disabled', false);
						})
						.done(function(res){
							message(res ===  'OK' ? 'Вы успешно подписаны' : 'Извините, сервис временно недоступен')
						})
						.fail(function(){
							message('Извините, сервис временно недоступен')
						});

				function message(text){
					msg.html('<div>'+text+'</div>').show().delay(3000).hide('fast');
				}
			})
		});
<?php $this->jsEnd(); ?></script>
