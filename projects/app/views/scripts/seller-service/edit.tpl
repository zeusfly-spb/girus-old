<?php
echo $this->render('seller-service/common.tpl');


$srv = $this->srv;
$id = $srv->id;
$type = $srv->type;


echo $this->sellerHeader([
	LS('my-services-header')  => $this->url([], 'seller_services'),
	LS('my-services-type-'.$type) => $this->url(['service' => $type], 'seller_service_list'),
	LS('my-services-type-'.$type).' №'.$id => '',
]);

echo '<div class="service-'.$type.'">';



?><h3>
	<?= L('my-services-currentstatus') ?>:
	<?= L('my-services-status-'.$this->srv->status) ?>
</h3>
<p><?php

$action = null;
$newstatus =null;
switch($this->srv->status){
	case TourModel::CREATE:
		$required = $this->validationResult;
		if(empty($required)){
			echo L('my-services-statusinfo-create');
			$action = L('my-services-action-check');
			$newstatus = TourModel::CHECK;
		}else{
			echo L('my-services-statusinfo-init');
			echo '<ul><li>'.implode('<li>', $required).'</ul>';
		}
		break;
	case TourModel::CHECK:
		echo L('my-services-statusinfo-check');
		break;
	case TourModel::BACK:
		echo L('my-services-statusinfo-back');
		$action = L('my-services-action-check');
		$newstatus =TourModel::CHECK;
		break;
	case TourModel::ACTIVE:
		echo L('my-services-statusinfo-active');
		$action = L('my-services-action-lock');
		$newstatus =TourModel::SLOCK;
		break;
	case TourModel::SLOCK:
		echo L('my-services-statusinfo-slock');
		$action = L('my-services-action-unlock');
		$newstatus =TourModel::ACTIVE;
		break;
	case TourModel::ALOCK:
		echo  L('my-services-statusinfo-alock');
		break;
	case TourModel::STOP:
		echo L('my-services-statusinfo-stop');
		break;
}
if($action){
	$params = ['service'=>$type, 'id'=>$id, 'status'=>$newstatus];
	$url = $this->url($params, 'seller_service_status');
	?><p><a class="btn btn-primary" href="<?= $url ?>"><?= $action ?></a><?php
}


if($this->isEditable){

	?><hr><h3><?= L('my-services-form-headers-header1') ?></h3><?php
	echo $this->form;

	?><hr><h3><?= L('my-services-form-headers-header2') ?></h3><?php
	echo $this->formParams


	?><hr><h3><?= L('my-services-form-headers-header2') ?></h3><?php
	echo $this->formInfo;




	if(ServiceModel::isTour($type)){
		/*
		один отель один офер - форма отеля, форма офера и плашка вариантов
		один отель много оферов - форма отеля, таблица оферов и плашка вариантов
		много отелей много оферов - таблиа отеле+офров и кнопки внутри
		*/
		$offers = $this->offers;
		$hotels = $this->hotels;

		if(count($hotels) > 1){
			// много отелей,  и много оферов
			// таблиа отелей и офров с кнопками
			?><hr><h3><?= L('my-services-form-headers-header6') ?></h3><?php

			foreach ($hotels as $hotel){

				$url = $this->url(
					['service'=>$type, 'id'=>$id, 'hid' => $hotel->id],
					'seller_service_hotel'
				);

				?><div class="panel panel-default">
					<div class="panel-heading">
						<?= L('my-services-form-headers-header4') ?>
						«<a href="<?= $url ?>" ><?= $hotel->_name->default; ?></a>»‎
					</div>
					<div class="panel-body"><?php
						showHotelInfo($hotel);
						?><div class="text-right" style="margin:0 -7px 10px;">
							<a href="<?= $url ?>" class="btn btn-default">
								<?= L('form-button-open') ?>
							</a>
						</div>

						<div style="margin:0 -15px;"><?php
							showOfferTable($this, $hotel, true);
						?></div>
					</div>
				</div><?php
			}


			// плашка для добавления отеля
			$urlAddHotel = $this->url(['service'=>$type, 'id'=>$id], 'seller_service_hotel_add');
			$addText = L('form-button-add');


			?><div class="panel panel-default">
				<div class="panel-heading">Добавить отель</div>
				<div class="panel-body">
					<p class="pull-left">
						Если доступен другой вариант размещения,
						добавьте новый отель, цены, даты и квоты:
					</p>
					<div class="text-right" style="margin:0 -7px 10px 0;">
						<a href="<?= $urlAddHotel ?>" class="btn btn-default">
							<?= L('form-button-add') ?>
						</a>
					</div>
				</div>
			</div><?php



		}else{
			// один отель, один или несколько оферов
			$hotel = $this->hotels[0];

			?><hr><h3><?= L('my-services-form-headers-header4') ?></h3><?php
			try{
				echo $this->formHotel;
			}catch(Exception $ex){
				echo "<pre>$ex</pre>";
			}

			if(count($offers) == 1){
				?><hr><h3><?= L('my-services-form-headers-header5') ?></h3><?php
				echo $this->formOffer;
			}else{
				// список оферов в отеле
				?><h3><?= L('my-services-form-headers-header5') ?></h3><?php
				showOfferTable($this, $hotel, false);

			}
			// плашка для добавления вариантов

			$urlAddHotel = $this->url(['service'=>$type, 'id'=>$id], 'seller_service_hotel_add');
			$urlAddOffer = $this->url(
				['service'=>$type, 'id'=>$id, 'hid' => $hotel->id],
				'seller_service_hotel_offer_add'
			);
			$addText = L('form-button-add');

			?><h3><?= 'Варианты тура' ?></h3>
			<p>Если цены отличаются для некоторых дат (например, в новогодние каникулы),
				добавьте другой вариант цен:
			<a class="btn btn-default" href="<?= $urlAddOffer ?>"><?= $addText ?></a>

			<p>Если доступен другой вариант размещения, добавьте новый отель, цены, даты и квоты:
			<a class="btn btn-default" href="<?= $urlAddHotel ?>"><?= L('form-button-add') ?></a>
			<?php
		}

	}else{
		?><hr><h3><?= L('my-services-form-headers-header5') ?></h3><?php
		echo $this->formOffer;
	}

	if($this->formImgs){
		?><hr><h3><?= L('my-services-form-headers-header3') ?></h3><?php
		echo $this->formImgs;
	}




}else{
	echo $this->serviceView(true, $this->srv);
}
echo '</div>';
?><style>

.hotel-info-view{
	Qwhite-space: pre-line;
	font-size: 14px;
	line-height: 1em;
}


.panel-body hr{
	border-top: 1px solid #ddd;
	margin-left: -15px;
	margin-right: -15px;
}

.panel-body .btn {
    min-width: 100px;
}
.panel-body .table{
	margin-bottom: 0;
}


.table-offers>tbody>tr>th{
    color: #777;
    font-weight: 400;

}

</style><?php


function showHotelInfo($h){

	$params = [];
	$params['my-services-form-star'] = empty($h->_star) ? null : $h->_star->name;
	$params['my-services-form-food'] = empty($h->_food) ? null : $h->_food->name;

	if(! empty($h->_name->default))
		$params['my-services-form-hotelinfo'] = $h->_name->default;

	echo '<ul class="list-inline">';
	foreach ($params  as $key => $val){
		echo '<li><span class="text-muted">';
		echo L($key);
		echo ':</span> ';
		if(empty($val))
			echo '<span class="text-danger">не указано<span>';
		else
			echo $val;
		echo '</li>';
	}
	echo '</ul>';

	if(! empty($h->_info->default)){
		?><div class="hotel-info-view " id="hotelinfo<?= $h->id ?>">
			<?= $h->_info->default ?>
		</div><?php
	}


}



function showOfferTable($view, $hotel, $addButton){
	$offers = $view->offers;
	$srv = $view->srv;
	$id = $srv->id;
	$type = $srv->type;

	?><table class="table table-offers">
	<tr>
	<th>Даты</th>
	<th>Цены</th>
	<th>Квота 2</th>
	<th>Квота 1</th>
	<th></th>
	</tr><?php

	foreach ($offers as $offer){
		$off = $offer['off'];
		$list = array_values($offer['langs']);
		//echo '<pre>';print_r($list); die();
		$offer = $list[0];



		//echo '<pre>';print_r($offer); die();
		if($offer->hotel != $hotel->id)
			continue;

		$url = $view->url(
			['service'=>$type, 'id'=>$id, 'oid' => $off],
			'seller_service_offer'
		);


		?><tr>
		<td><?= dates2string($offer) ?></td>
		<td><?php
			foreach ($list as $l)
				echo $l->_lang_code.': '.price2string($l).'<br>';
		?></td>
		<td><?php
			foreach ($list as $l)
				echo $l->_lang_code.': '.$l->quota1.'<br>';
		?></td>
		<td><?php
			foreach ($list as $l)
				echo $l->_lang_code.': '.$l->quota2.'<br>';
		?></td>
		<td class="text-right">
			<a class="btn btn-default" href="<?= $url ?>">Открыть</a>
		</td>
		</tr><?php
	}

	if($addButton){
		$url = $view->url(
			['service'=>$type, 'id'=>$id, 'hid' => $hotel->id],
			'seller_service_hotel_offer_add'
		);
		?><tr >
			<td colspan="5"  class="text-right">
				<a class="btn btn-default" href="<?= $url ?>"><?= L('form-button-add') ?></a>
			</td>
		</tr><?php
	}


	?></table><?php

}






function price2string($offer){
	return "от ".$offer->price." ₽";
}

function dates2string($offer){
	//print_r($offer->_dates);die();
	$dates = [];
	foreach($offer->_dates as $key => $val)
		$dates[] = $val->_date;
	$count = count($dates);
	$min = $dates[0];
	$max = $dates[$count-1];
	if($count == 1)
		 return $min;
	if($count == 2)
		 return $min.', '.$max;
	return $min.' - '.$max;
}





?><style>
	.table-offers .btn{
		min-width: 100px;
	}
	.ml-form > .nav	{
		margin-bottom: 10px;
	}
	.ml-form >.nav>li.ml-tab>a {
		padding: 5px 10px;
	}

	.input-program input {
	    margin-bottom: 10px;
	}

	.input-program .image{
		margin-top: 30px;
	}
</style><?php
