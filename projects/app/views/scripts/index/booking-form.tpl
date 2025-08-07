<?php

$srv = $this->srv;
$isPartner = $this->isPartner;

$this->headLink()->appendStylesheet("/css/booking-form.css".'?t='.time());
$this->headScript()->appendFile('/js/booking-form.js?t='.time());

$data = (object)[];

if(ServiceModel::isTour($srv->type)){

	$this->headScript()->appendFile('/js/booking-tour.js?t='.time());

	// отели c оферами и справочники категории и питания
	$data->star = [];
	$data->food = [];
	$data->hotels = [];
	$idx = [];
	foreach($srv->_hotels as $h){
		$r = (object)[];
		$r->name = LF($h);
		$r->info = isset($h->info) ? LF($h, 'info') : '';
		$r->food = isset($h->_food) ? LF($h->_food) : null;
		if(isset($h->_star)){
			$o = $h->_star;
			$r->star = $o->id;
			$data->star[(string)$o->id] = LF($o);
		}
		if(isset($h->_food)){
			$o = $h->_food;
			$r->food = $o->id;
			$data->food[(string)$o->id] = LF($o);
		}
		$r->offers = [];
		$data->hotels[] = $r;
		$idx[$h->id] = $r;
	}
	foreach($srv->_offers as $o){
		$r = (object)[];
		$idx[$o->hotel]->offers[] = $r;
		$r->id = $o->id;
		$r->prices = getPrices($o, $isPartner);
		if ($isPartner)
			$r->cprices = getPrices($o, false);
		$r->dates = [];
		foreach ($o->_dates as $d){
			$q = (object)[];
			$q->date = $d->date;
			$q->stock1 = $d->stock1;
			$q->stock2 = $d->stock2;
			$r->dates[] = $q;
		}
	}
	$room1 = L('orderform-room1');
	$room2 = L('orderform-room2');
	$data->places = [
		['name'=>$room2.', '.L('orderform-adult2'), 'room'=>2, 'adult'=>2, 'child'=>0],
		['name'=>$room1.', '.L('orderform-adult1'), 'room'=>1, 'adult'=>1, 'child'=>0],
		['name'=>$room2.', '.L('orderform-adult3'), 'room'=>2, 'adult'=>3, 'child'=>0],
		['name'=>$room2.', '.L('orderform-adult2child1'), 'room'=>2, 'adult'=>2, 'child'=>1],
		['name'=>$room2.', '.L('orderform-adult2child1bed'), 'room'=>2, 'adult'=>2, 'child'=>1],
		['name'=>$room2.', '.L('orderform-adult1child1'), 'room'=>2, 'adult'=>1, 'child'=>1],
	];


}else if(ServiceModel::isExcursion($srv->type)){

	$this->headScript()->appendFile('/js/booking-excursion.js?t='.time());

	// расписание
	$tt = $srv->timetable;
	if(empty($tt)){
		$data->timetable = null;
		$this->headLink()->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
		$this->headScript()->appendFile('/js/moment-with-locales.min.js', 'text/javascript');
		$this->headScript()->appendFile('/js/bootstrap-datetimepicker.min.js', 'text/javascript');
	}else{
		$data->timetable = json_decode($tt);
	}

	// Пока офер один (но хотят много)
	$o = $srv->_offers[0] ?? null;
	if ($o) {
	  $r = (object)[];
	  $r->id = $o->id;
	  $r->prices = getPrices($o, $isPartner);
	  if ($isPartner)
		  $r->cprices = getPrices($o, false);
	  $r->dates = [];
	  foreach ($o->_dates as $d) {
		  $q = (object)[];
		  $q->date = $d->date;
		  $q->stock = $d->stock;
		  $r->dates[] = $q;
	  }
	  $data->offer = $r;
  }

}else{
	// офер, языки
	$data->langs = [];
	foreach($srv->_langs as $l)
		$data->langs[] = $l->code;
}


function getPrices($offer, $isPartner){
	$val = $isPartner ? $offer->prices_partner : $offer->prices;
	$prices = [];
	foreach(json_decode($val) as $p)
		$prices[] = empty($p) ? null : $p[0];
	return $prices;
}

$data = json_encode($data, JSON_UNESCAPED_UNICODE);
$data = htmlentities($data);

?>
<div class="help-link_wrapper hidden-xs hidden-sm hidden-md">
	<a class="help-link" href="javascript:void(0)" data-toggle="modal" data-target="#help-modal" onclick="openHelpModal()" >
		<?= L('orderform-needhelpintoursearch') ?>
	</a>
</div>
<div class="form-booking">
	<div class="title-wrapper">
		<div class="title"><?= L('orderform-header') ?></div>
		<div class="direction"><?= fl($srv->_target) ?></div>
		<div class="duration"><?= $srv->_duration ?></div>
	</div>
	<div data-booking="<?= $data; ?>"></div>
	<input type="hidden" id="booking-data">
	<div class="booking-form-modal modal fade" id="booking-form-modal" data-ym-target="booking-form-modal">
		<div class="container">
		<div class="close-area">
			<span class="close" data-dismiss="modal" data-ym-target="close"></span>
		</div>
		<div class="form-area row">
			<div data-booking="<?= $data; ?>"  class="info-part col-xs-12 col-md-6 col">
				<h2><?= L('orderform-header') ?></h2>
				<div class="rate">
					<!--<div class="round">
						<div>8,2</div>
					</div>-->
					<div class="text">
						<?php if($srv->type != 'excursion'){ ?>
						Вы выбрали тур:
						<?php } else { ?>
						Вы выбрали экскурсию
						<?php } ?>
						<br>
						<?= $srv->_name->ru ?>
					</div>
				</div>
				<div class="dir-and-dur">
					<div class="direction"><?= fl($srv->_target) ?></div>
					<div class="duration"><?= $srv->_duration ?></div>
				</div>
				<div class="calender line date" data-ym-target="date-line">
				</div>
				<div class="hotels line hotel" data-ym-target="hotel-line">
				</div>
				<div class="accommodation line placement" data-ym-target="placement-line">
				</div>
			</div>
			<div class="photo-part col-md-6 col hidden-xs hidden-sm">
				<div class="tour-photo">
					<iframe width="100%" height="100%" frameborder="0" style="border:0"
							src="https://www.google.com/maps/embed/v1/directions?origin=<?= fl($srv->_town) ?>&amp;destination=<?= fl($srv->_target) ?>&amp;key=AIzaSyC-Z19X-NHa0oWbJa7d705AYZMj2Qs70hk">
					</iframe>
				</div><?php
				if($srv->type != 'excursion'){
					$photos = array_slice($srv->_gallery, 0, 2);

					foreach($photos as $photo)
					{ ?>
					<div class="tour-photo" style="background-image:url(<?php echo $photo->_img ?>)"></div>
					<?php
					}
				}?>
			</div>
			<div class="footer-part col-xs-12 col">
				<div class="price-info">
					<div class="total">
						<div class="price-title">
							<?php if($srv->type != 'excursion'){ ?>
							<span><?= L('orderform-tourcost') ?></span>
							<?php } else { ?>
							<span><?= L('orderform-excursioncost') ?></span>
							<?php } ?>
							<div class="for-all"></div>
						</div>
						<div class="per-person"></div>
						<div class="partner-price"></div>
					</div>
				</div>
				<div class="button-area">

				</div>
				<input type="hidden" id="no-redirect" name="no-redirect" value="1" />
			</div>
		</div>
		</div>
	</div>
</div>
<div class="contacts grey-panel hidden-xs hidden-sm hidden-md">
	<h2><?= L('orderform-expert') ?></h2>
	<div class="phone"><?= L('layout-contacts-phone') ?></div>
	<div class="email">
		<?= L('orderform-ourmail') ?>&nbsp;<a href="mailto:sales@getinrussia.ru"><?= L('layout-contacts-email') ?></a>
	</div>
</div>
<div class="contacts grey-panel hidden-xs hidden-sm hidden-md">
	<h2><?= L('orderform-warranties-header') ?></h2>
	<div><?= L('orderform-warranties-text') ?></div>
</div>
<?php

// тексты для JS
$keys = [
	'orderform-error-empty',
	'orderform-error-count',
	'orderform-error-child',
	'orderform-error-time',
	'orderform-error-ivalidtime',
	'orderform-total',
	'orderform-placement',
	'orderform-room1adult2',
	'orderform-closesttourdate',
	'orderform-accommodation',
	'orderform-otherdates',
	'orderform-select',
	'orderform-discardselection',
	'orderform-cancel',
	'orderform-cost',
	'orderform-from',
  'orderform-outofstock',
	'orderform-perperson',
	'orderform-partnerprice',
	'orderform-selectandbook',
	'orderform-tourcost',
	'orderform-perpersonlong',
	'orderform-buyatrip',
	'orderform-needhelpintoursearch',
	'orderform-othertime',
	'orderform-buyexcursion',

	'orderform-child3',
	'orderform-child14',

	'orderform-noqouta-header',
	'orderform-noqouta-text',
	'orderform-noqouta-email',
	'orderform-noqouta-msg',
	'orderform-noqouta-button',
];

$L = [];
foreach($keys as $key)
	$L[$key] = LS($key);

$L['number-man'] = LS('number-man');
$L['number-adult'] = LS('number-adult');
$L['number-room'] = LS('number-room');
$L['number-child'] = LS('number-child');

$L['orderform-nodate-msg'] = 'Извините, в этом отеле на выбранную дату бронирование недоступно.';
$L['orderform-nodate-alt'] = 'Доступные даты:';
$L['orderform-nodate-select'] = 'выбрать дату...';

?><script>
	window.urlBooking = "<?= $this->url([], 'booking'); ?>";
	window.urlNoQuota = "<?= $this->url([], 'noquota'); ?>";
	window.L = <?= json_encode($L) ?>
</script><?php


