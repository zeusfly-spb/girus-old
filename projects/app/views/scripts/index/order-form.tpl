<?php
// не используется

$this->headScript()->appendFile('/js/order-form.js?t='.time());

$service = $this->srv;
$t = $service->_offers[0];

$prices = $this->isPartner ? $t->prices_partner : $t->prices;
$prices = json_decode($prices);
$defaultCount  = 1;
$defaultPrice  = $prices[0][0];




$plist = [];
foreach($prices as $p) 
	$plist[] = $p ? $p[0] : null;



?><div class="form-order form-order-<?= $t->type ?>">
	<h2><?= L('orderform-header') ?></h2>
	<form method="post" action="<?= $this->url([], 'booking') ?>" >
	<input type="hidden" name="prices" value="<?= htmlentities(json_encode($plist)) ?>">
	<input type="hidden" name="price" value="<?= $defaultPrice ?>">
	<input type="hidden" name="booking" value="booking">
	<input type="hidden" name="id" value="<?= $t->id ?>">
	<input type="hidden" name="order_info">
	<input type="hidden" name="order_quota">


	<div class="order-line">
		<i><img src="/img/i/date.svg"></i>
		<select name="date" class="dd"><?php
		foreach ($t->_sale_dates as $l){
			$data = htmlentities(json_encode([
				'stock' => $l->stock + 0,
				'stock1' => $l->stock1 + 0, 
				'stock2' => $l->stock2 + 0,
			]));
			echo  '<option value="'.$l->value.'" data-stock="'.$data.'">'.$l->text.'</option>';
		}
		?></select>
	</div><?php


	if($t->type == ServiceModel::TOUR){
		$room1 = L('orderform-room1');
		$room2 = L('orderform-room2');

		// L('orderform-adult1') 

		$places = [ 
			0 => [$room2.', '.L('orderform-adult2'), 2, 2, 0],
			1 => [$room1.', '.L('orderform-adult1'), 1, 1, 0],
			2 => [$room2.', '.L('orderform-adult3'), 2, 3, 0],
			3 => [$room2.', '.L('orderform-adult2child1'), 2, 2, 1],
			4 => [$room2.', '.L('orderform-adult2child1bed'), 2, 2, 1],
			5 => [$room2.', '.L('orderform-adult1child1'), 2, 1, 1],
		];

		?>
		<div class="order-line">
			<i><img src="/img/form-user.svg"></i>
			<a href="#" class="order-place-link"><?= L('orderform-room1adult2') ?></a>
			<div class="order-place-list">
				<div><?= L('orderform-placement') ?>:</div>
				<?php
				foreach ($places as $key => $info){
					if(empty($prices[$key]))
						continue;
					list($name, $room, $adult, $child) = $info;
					$price = $prices[$key][0];
					$value = $key == 0 ? 1 : ''; 
					$data = htmlentities(json_encode([
						'id' => $key, 
						'price' => $price, 
						'room' => $room, 
						'adult' => $adult, 
						'child' => $child, 
					]));
					?><div class="order-place">
						<div class="order-place-input">
							<input type="text" placeholder="-" 
							value="<?= $value ?>" data-place="<?= $data ?>" >
						</div>
						<div class="order-place-name">
							<?= ($name.', '.$price.'  ₽') ?>	
						</div>
						
					</div><?php
				}
				?>
				<div class="order-total"></div>
			</div>

		</div><?php


	}else if($t->type == ServiceModel::EXCURSION){
		//print_r($prices); $isFixed = 

		/*
		?><div class="order-line">
			<i><img src="/img/form-user.svg"></i>
			<input class="order-mans" type="text" name="count" value="1 человек" autocomplete="off">
		</div><?php
		*/
		function inputCountText($name, $value, $minval, $unit, $extra = null){
			$data = ['minval'=> $minval, 'unit'=>$unit];
			if($extra)
				$data['extra'] = $extra;

			$data = htmlentities(json_encode($data));

			?><div class="order-line">
				<i><img src="/img/form-user.svg"></i>
				<input class="order-mans" type="text" autocomplete="off"
				name="<?= $name ?>" value="<?= $value ?>"
				data-unit="<?= $data ?>"
				>
			</div><?php
		}

		function inputCountSelect($name, $values){
			?><div class="order-line">
			<i><img src="/img/form-user.svg"></i>
			<select name="<?= $name ?>" class="dd"><?php
			foreach ($values as $key => $text)
				echo  '<option value="'.$key.'" >'.$text.'</option>';
			?></select></div><?php
		}



		// дети от 3 и 14 лет
		$child3 = $prices[7];
		$child14 = $prices[8];
		//$mznUnit = $child3 || $child14 ? LS('number-adult') : LS('number-man')


		if($prices[6]){
			// неогр кол-во человек
			inputCountText('count', $defaultCount, 1, LS('number-man'));
			if($child3)
				inputCountText('count3', 0, 0, 
					LS('number-child'), LS('orderform-child3')
				);
			if($child14)
				inputCountText('count14', 0, 0, 
					LS('number-child'), LS('orderform-child14')
				);
		}else{
			// фикс кол-во человек
			
			
			$nums = [];
			for($i = 0; $i < 6; $i++)
				if($prices[$i])
					$nums[] = $i+1;
			$list = [];
			foreach($nums as $n)
				$list["$n"] = new LNumber($n, 'number-man');
			inputCountSelect('count', $list);

			array_unshift($nums, 0);
			if($child3){
				$list = [];
				foreach($nums as $n)
					$list["$n"] = (new LNumber($n, 'number-child')).' '.LS('orderform-child3');
				inputCountSelect('count3', $list);
			}
			if($child14){
				foreach($nums as $n)
					$list["$n"] = (new LNumber($n, 'number-child')).' '.LS('orderform-child14');
				inputCountSelect('count14', $list);	
			}
		}


		?><div class="order-line">
			<i><img src="/img/i/time.svg"></i><?php
			if(! empty($service->timetable)){
				$timetable = json_decode($service->timetable);
				?><select name="time" class="dd"><?php
				foreach ($timetable as $time)
					echo  '<option value="'.$time.'" >'.$time.'</option>';
				?></select><?php
			}else{
				// выбрать время экскурсии
				?><input type="text" name="time" value="12:00"><?php
			}
		?></div><?php
		?><div class="order-line order-error"></div><?php

		$this->headLink()->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
		$this->headScript()->appendFile('/js/moment-with-locales.min.js', 'text/javascript');
		$this->headScript()->appendFile('/js/bootstrap-datetimepicker.min.js', 'text/javascript');



	}else{
		?><div class="order-line">
			<i><img src="/img/i/talk.svg"></i>
			<select name="lang" class="dd"><?php
			foreach($t->_langs as $l)
				echo  '<option value="'.$l->code.'">'.$l->code.'</option>';
			?></select>
		</div><?php

	}



?><div class="order-footer text-right">
	
	<div class="order-submit">
		<button type="submit" class="btn-split">
			<span><?= $defaultPrice ?> ₽ </span>
		</button>
	</div>
</div>
<div class="input-buffer"></div>
</form>
</div><?php



/** Диалог Исчерпана квота */
?><div class="modal modal-noquota" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span></button>
				<h4 class="modal-title"><?= L('orderform-noqouta-header') ?></h4>
			</div>
			<div class="modal-body">
				<?= L('orderform-noqouta-text') ?>
				<div>
					<form action="<?= $this->url([], 'noquota') ?>" method="post">
						<div class="form-group">
							<label><?= L('orderform-noqouta-email') ?></label>
							<input type="text" name="email" class="form-control">
						</div>
						<div class="form-group">
							<label><?= L('orderform-noqouta-msg') ?></label>
							<textarea name="text" class="form-control"></textarea>
						</div>
						<div class="text-right">
							<button type="submit" class="btn btn-primary" >
								<?= L('orderform-noqouta-button') ?>
							</button>
						</div>
					</form>
				</div>
				
			</div>
		</div>
	</div>
</div><?php
// тексты для JS
$keys = [
	'orderform-error-empty',
	'orderform-error-count',
	'orderform-error-child', 
	'orderform-error-time',
	'orderform-error-ivalidtime',
	'orderform-total',
];
$L = [];
foreach($keys as $key) $L[$key] = LS($key);
$L['number-man'] = LS('number-man');
$L['number-room'] = LS('number-room');
?><script>
	window.L = <?= json_encode($L) ?>
</script><?php




		








