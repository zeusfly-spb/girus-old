<?php
L('my');
echo $this->myMenu($this->userType, $this->selectMenu);
$isSeller =  ($this->userType == UserModel::SELLER);


$l = $this->order;
if(empty($l)){
	echo '<p>'.L('my-orders-notfound') ;
	return;
}
if($isSeller)
	echo $this->sellerHeader([
		LS('my-orders-header') => $this->url([], $this->route_orders),
		L('my-orders-order').' № '.$l->id => ''
	]);
else
	echo '<h2>'.L('my-orders-order').' № '.$l->id.'</h2>';




if($this->showpay){
	$cls = $this->showpay->success ? 'alert-success' : 'alert-warning';
	?><div class="alert <?= $cls ?>" role="alert"><b><?php
	if($this->showpay->success)
		echo  L('my-orders-item-paysyccess');
	else
		echo  L('my-orders-item-payfailed');
	echo '.</b> ';
	echo L('my-orders-item-paysum').': ';
	echo $this->showpay->pay->value .' ₽';
	?></div><?php
}




function line($name, $value){
	echo '<div class="line clearfix">';
	echo '<div class="name">'.$name.'</div>';
	echo '<div class="value">'.$value.'</div>';
	echo '</div>';

}

line(L('my-orders-item-number'), $l->id);
$url = $this->url(['id' => $l->service], $l->service_type);
$link = '<a href="'.$url.'" class="small">'.L('my-orders-item-link').'</a>';
line(L('my-orders-item-service'),$l->_service_type.': '. $l->_service_info.'<br>'.$link);
line(L('my-orders-item-date'), $l->_date);

$isTrip = ServiceModel::isTrip($l->service_type);

foreach($l->details as $pair){
	list($name, $val) = $pair;
	line($name, $val);
}

// текущий статус и история
$statusHelper = $this->orderStatus();
$status = $statusHelper->getStatus($l);
$history = $statusHelper->getHistory($l);
?><div class="line clearfix">
	<div class="name"><?= L('my-orders-item-status') ?></div>
	<div class="value">
		<div class="status <?= $status->class ?>">
			<i class="<?= $status->icon ?>"></i> <?= $status->name ?>
		</div>
		<div class="substatus"><?= $status->info ?></div>
		<a class="toggle-history" data-toggle="collapse" href="#statuses">
			<?= L('my-orders-item-showhistory') ?>
		</a>
		<div id="statuses" class="collapse">
			<table class="table table-compact"><?php
			foreach($history as $h){
				?><tr class="<?= $h->class ?>">
					<td><i class="<?= $h->icon ?>"></i></td>
					<td><?= $h->time ?></td>
					<td><?= $h->name ?></td>
				</tr><?php
			}
			?></table>
		</div>
	</div>
</div><?php


//L('my-orders-item-nonpayed')
if($l->promo){
	line(L('my-promo-code'), $l->promo);
}else if($this->formPromo){
	line(L('my-promo-code'), $this->formPromo);
}





line(L('my-orders-item-cost'), $l->cost.' ₽');


$payFinish = [];
$payWait = [];
$payWaitSum = 0;
foreach($this->payments as $p){
	if($p->status == PaymentModel::STARTED){
		$payWait[] = $p;
		$payWaitSum += $p->value;
	}else{
		$payFinish[] = $p;
	}
}


// Сумма и история платежей

?><div class="line clearfix">
	<div class="name"><?= L('my-orders-item-payed') ?></div>
	<div class="value"> <?= $l->pay ?> ₽ <?php
		if(! empty($payFinish)){
			?><a class="toggle-history" style="display: inline;" 
				data-toggle="collapse" href="#payComplete"
				><?= L('my-orders-item-payments') ?></a>
			<div id="payComplete" class="collapse">
			<?php paymentTable($this, $payFinish); ?>
			</div><?php
		}
	?></div>
</div><?php

function paymentTable($view, $payments){
	?><table class="table table-compact"><?php
	$ps = $view->paymentStatus();
	foreach($payments as $p){
		$st = $ps->getStatus($p);
		?><tr class="<?= $st->class ?>">
			<td><i class="<?= $st->icon ?>"></i></td>
			<td><?= $p->_ctime ?></td>
			<td class="text-right"><?= $p->value ?> ₽</td>
			<td class="text-left"><?php
			if($p->status == PaymentModel::STARTED){
				$r = json_decode($p->yd_start);
				if($p->type == PaymentModel::YANDEX)
					$url = $r->confirmation->confirmation_url;
				else
					$url = $r->PaymentURL;
				?><a href="<?= $url?>" class="btn btn-primary">
					<?= L('my-orders-item-btnpay') ?>
				</a><?php
			}
		?></td>
		</tr><?php
	}
	?></table><?php
}




// Оплата заявки 
if($l->status == OrderModel::BOOKED){
	line(L('my-orders-item-nonpayed'), ($l->cost - $l->pay).' ₽');
	
	$day = 60 * 60 * 24;
	$warn = ($l->_next_delta <= $day);

	$next_time = preg_replace('/ 00:00:00$/', '', $l->_next_time);
	$next_pay = $l->next_pay - $l->pay;
	$value = $next_pay.' ₽ к '.$next_time;

	if($warn)
		$value .= '<div class="delta text-danger"> <i class="fas fa-exclamation-circle"></i> ';
	else
		$value .= '<div class="delta text-muted">';
	$value .= L('my-orders-item-paytime').' '.$this->talkTimeout($l->_next_delta);
	$value .= '</div>';

	line(L('my-orders-item-nextpay'), $value);
	//$plan = print_r($plan, true);
	//line('График оплаты', $plan);


	if($payWaitSum){
		?><div class="line clearfix">
			<div class="name"><?= L('my-orders-item-paywait') ?></div>
			<div class="value">
				<?=  $payWaitSum ?> ₽
				<?php paymentTable($this, $payWait); ?>
			</div>
		</div><?php
	}else{



		if(! empty($this->urlPayment)){
			line('', '
			<p class="text-success">
			Остались вопросы? 
			<br>Хотите уточнить порядок отмены или изменения бронирования? 
			<br>Уточнения по программе тура? Мы всегда на связи! 
			<a href="mailto:sales@getinrussia.ru">sales@getinrussia.ru</a>
			</p>');



			line('', '<a class="btn btn-lg btn-payment '.($warn? 'btn-danger':'btn-primary').'">'.
				L('my-orders-item-btnpay').
				'</a>'
			);
			echo $this->partial('my/payment_modal.tpl', ['order'=>$l, 'urlPayment'=> $this->urlPayment, 'visaPrice' => $this->visaPrice]);
		


		}
	}






}
// Скачать ваучер
if(! empty($this->urlVoucher)){
	line(L('my-orders-item-voucher'), 
		'<a class="btn btn-default" href="'.$this->urlVoucher.'">'. 
			L('my-orders-item-vouchergo').
		'</a>'
	);
}
// Отмена заявки 
if(! empty($this->urlCancel)){
	line('', '<a class="btn btn-default btn-cancel">'. 
			L('my-orders-item-btncancel').
			'</a>'
	);
	?>
	<p class="pay-terms">
		Для оплаты Вы будете перенаправлены на платежный шлюз банка. Соединение с платежным шлюзом и передача информации
		осуществляется в защищенном режиме с использованием протокола шифрования SSL. В случае, если Ваш банк
		поддерживает технологию безопасного проведения интернет-платежей Verified By Visa, MasterCard SecureCode, MIR
		Accept, J-Secure, для проведения платежа также может потребоваться ввод специального пароля.
		Настоящий сайт поддерживает 256-битное шифрование. Конфиденциальность сообщаемой персональной информации
		обеспечивается банком-эквайером. Введенная информация не будет предоставлена третьим лицам, за исключением
		случаев, предусмотренных законодательством РФ. Проведение платежей по банковским картам осуществляется в строгом
		соответствии с требованиями платежных систем МИР, Visa Int., MasterCard Europe Sprl, JCB.
	</p>
	<?php
	echo $this->partial('my/cancel_modal.tpl', ['order'=>$l, 'urlCancel'=> $this->urlCancel]);
}



// Штраф
$fine = [];
if($l->fine) 
	$fine[] = $l->fine.' ₽ '.L('my-orders-item-finecancel');
if($l->visa_fine) 
	$fine[] = $l->visa_fine.' ₽ '.L('my-orders-item-finevisa');;
if(! empty($fine))
	line(L('my-orders-item-fine'), implode('<br>', $fine));

// Возврат
if($l->back > 0){
	if($l->status == OrderModel::CANCELED){
		line(L('my-orders-item-backed'), $l->back.' ₽');
	}else{
		line(L('my-orders-item-backsum'), $l->back.' ₽');
	}
}
// Данные покупателя
if($isSeller && ! empty($l->_user)){
	line(L('my-orders-messages-user'), $l->_user->name);
	line(L('auth-field-phone'), $l->_user->phone);
	line(L('auth-field-email'), $l->_user->email);
}

// Виза
if(! $isSeller){
	if($l->visa){
		$route_visa =  $this->userType.'_order_visa';
		$urlView =  $this->url(['id' => $l->id], $route_visa);

		?><h3><?= L('my-visa-header') ?></h3>
		<p><?= L('my-visa-order') ?>:
			<a href="<?= $urlView ?>">
				<?= L('my-visa-show') ?> <span class="badge"><?= $l->visa->qty ?></span>
			</a>
		<?php

		if($l->status == OrderModel::CANCELED || $l->status == OrderModel::CANCELING){
			?><p><?= L('my-visa-canceled') ?><?php

		}else if($l->visa->status == VisaModel::READY){
			if($l->visa->white){
				?><p><?= L('my-visa-prepay') ?>
					<?= $this->visaPrice->eur ?>€ 
					<?= L('my-visa-perperson') ?>.
				<br><?= L('my-visa-total') ?> 
				<?= $this->visaPrice->rub ?>₽  <?= L('my-visa-course') ?>.<?php
				$visa_cost = $this->visaPrice->rub * $l->visa->qty;
			}else{
				?><p><?= L('my-visa-fullpay') ?> (<?= $l->cost ?> ₽) <?php
				$visa_cost = $l->cost;
			}
			$prepayment = $visa_cost - $l->pay;
			?><br><?= L('my-visa-need') ?> <?= $prepayment ?> ₽.<?php
			
			$route_cancel =  $this->userType.'_order_visa_cancel';
			$urlCancel =  $this->url(['id' => $l->id], $route_cancel);

			?><p><?= L('my-visa-canceltext') ?>:<br>
			<a href="<?= $urlCancel ?>" class="btn btn-default"
				onclick="return confirm('<?= L('my-visa-cancelconfirm') ?>')"
			><?= L('my-visa-cancelbutton') ?></a>
			<?php
		}else if($l->visa->status == VisaModel::PAYED){
			?><p><?= L('my-visa-process') ?><?php
		}else if($l->visa->status == VisaModel::PAYED){
			?><p><?= L('my-visa-complete') ?><?php
		}
	}else if($l->isCanVisaOrder ){
		$route_add = $this->userType.'_order_visa_add';
		$url =  $this->url(['id' => $l->id], $route_add);
		?><h3><?= L('my-visa-header') ?></h3><?php
		line(L('my-visa-header'), 
			'<a href="'.$url.'" class="btn btn-primary">'.L('my-visa-button').'</a>'
		);
	}
}




// отзывы
if($this->feedback){
	$f = $this->feedback;
	?><h3>Ваш отзыв</h3>
	<div class="feedback">
		<div>
			<?= $f->_cdate ?>
			<?= $this->stars(5, $f->rating) ?>

		</div>
		<div class="msg" ><?= $f->msg ?></div>
	</div><?php



}else if($this->formFeedback){
	?><h3><?= L('my-orders-feedback-header') ?></h3><?php
	echo $this->formFeedback;
}

// переписка 




?><h3><?= 
	L($this->isSeller ?'my-orders-messages-withclient' : 'my-orders-messages-withseller') 
?></h3><?php
echo $this->msgForm;
if(! empty($this->msgList)){
	$author = [
		'me' =>  L('my-orders-messages-me'),
		'seller' => L('my-orders-messages-seller'),
		'user' => L('my-orders-messages-user'),
	];
	foreach($this->msgList as $l){
		$cls = $l->_unread ? 'bg-success' : '';
		?><div class="msg <?= $cls ?>" id="msg<?= $l->id ?>">
			<div class="msg-header">
				<span class="msg-author"><?= $author[$l->_author] ?></span>, 
				<span class="msg-time"><?= $l->_ctime ?></span>
			</div>
			<div class="msg-text"><?= $l->msg ?></div>
		</div><?php
	}
}
?></div><?php
if($this->msgRead){
	?><script><?php $this->jsStart(); ?>
	$(function(){
		$.get('<?= $this->msgRead ?>')
	})
	<?php $this->jsEnd(); ?></script><?php

}


?><div class="pay-overlay"></div>
<style>
.pay-overlay{
	display: none;
	position: fixed;
	z-index: 2000;
	top:0;left: 0;right: 0;bottom: 0;
	background: rgba(0,0,0,0.3)
}

.promo-form{
	max-width: 310px;
}

</style><?php
// modal = 1050



?><script><?php $this->jsStart(); ?>
$(function(){
	initModal($('.btn-payment'), $('.modal-payment'));
	initModal($('.btn-cancel'), $('.modal-cancel'));
	function initModal(btn, modal){
		modal.find('.agree').change(function(e){
			modal.find('.btn-primary').toggleClass('disabled', ! $(this).prop('checked'))
		})
		btn.click(function(){
			modal.find('.agree').prop('checked', false).triggerHandler('change')
			modal.modal();
		})
	}

	function getPaymentSum(){
		var input = $('.modal-payment .input-pay'), 
			min = parseInt(input.data('min')),
			max = parseInt(input.data('max')),
			str = input.val().trim(),
			val = parseInt(str),
			valid = (str.match(/^[0-9]+$/) && min <= val && val <= max) 
		return valid ? val : NaN;

	}

	$('.modal-payment .btn-primary').click(function(e){
		e.preventDefault()
		
		var val = getPaymentSum()
		console.log("paymnet click", val)
		$('.modal-payment .error').toggle(isNaN(val))
		if(isNaN(val)) return;
		var url = $('.modal-payment .btn-primary').attr('href')
		console.log("paymnet send...")
		$('.pay-overlay').show();
		$('.modal-payment').modal('hide');
		$.get(url, {sum:val})
			.done(function(data) {
				console.log("RESPONSE", data)
				data = $.parseJSON(data)
				console.log("RESPONSE", data)
				if(data.error)
					showError()
				else
					processPayment(data)
			})
			.fail(function() {
				showError()
			})
			.always(function() {
			});
	})
	function processPayment(data){
		if(data.type == 'redirect'){
			location = data.url
		}else if(data.type == 'form'){
			var form = $(data.form).appendTo(document.body);
			form.trigger('submit')
		}else{
			console.log('unexpected response');
		}

	}
	function showError(text){
		text = text || "Извините, сервис временно недоступен"
		alert(text);
	}

	$('.toggle-history').click(function(e){
		$(this).hide();
	})
	
})
<?php $this->jsEnd(); ?></script><?php

?><style>
h3{font-weight: normal}

.feedback .stars{
	color: #337ab7;
	display: inline-block;
	margin-left: 20px; 
}
.feedback .stars i + i{
	margin-left: 5px; 	
}
.feedback .msg{
	white-space: pre-line;
}

.substatus{
	font-size: 85%;
}

.line{
	margin-bottom: 10px;
}
.line .name{
	float: left;
	width: 180px;
}
.line .value{
	margin-left: 200px;
}


.modal-cancel .terms{
	max-height: 200px;
	overflow-y: auto;
}
.modal-payment .pay-help{
	font-size:85%;
	color:#777;
	line-height:34px;
}	
.table-compact{
	width: auto;
}
.toggle-history{
	font-size: 85%; 
	display: block;
}

.messages{
	margin:20px 0;
}
.msg{
	border-top: 1px solid #ccc;
	padding: 10px;
	margin-top: 20px;
}
.msg-header{
	color: #777;
}
.msg-author{
	font-weight:bold;
}
.msg-time{
}
.msg-text{
	white-space: pre-line;
} 
	
.btn-payment,  .btn-cancel{
	width: 200px;
}


</style>
<?php
// echo '<pre>'; print_r($l); echo '</pre>';
