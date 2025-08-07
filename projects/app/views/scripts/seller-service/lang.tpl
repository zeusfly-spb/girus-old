<?php

$L = [

	'add'=>  LS('form-button-add'),
	'delete'=> LS('form-button-delete'),
	'selectvariants'=> LS('form-selectvariants'),
	'inputtext'=>  LS('form-inputtext'),
	'selectfile'=> LS('form-selectfile'),
	
	'dragfilehere' => LS('form-dragfilehere'),
	'replacefile' => LS('form-replacefile'),
	'deletefile' => LS('form-deletefile'),
	'newtab' => LS('form-newtab'),


	

	'place'=> LS('my-services-form-place'),
	'price'=> LS('my-services-form-price'),
	'discount'=> LS('my-services-form-discount'),

	'termswitch' => LS('my-services-form-termswitch'),
	'fineoff' => LS('my-services-form-fineoff'),
	'fineon' => LS('my-services-form-fineon'),
	'fine100' => LS('my-services-form-fine100'),
	'finebefore' => LS('my-services-form-finebefore'),
	'finedays' => LS('my-services-form-finedays'),
	'fineelse' => LS('my-services-form-fineelse'),



	'programadd'=> LS('my-services-form-programadd'),
	'programhead'=> LS('my-services-form-programhead'),



	'datesbulk' => LS('my-services-form-datesbulk'),
	'bulkadd' => LS('my-services-form-bulkadd'),
	'bulkdelete' => LS('my-services-form-bulkdelete'),
	'datesreset' => LS('my-services-form-datesreset'),
	'datesnext' => LS('my-services-form-datesnext'),
	'bulkstart' => LS('my-services-form-bulkstart'),
	'bulkstop' => LS('my-services-form-bulkstop'),
	'bulkwdays' => LS('my-services-form-bulkwdays'),
	'months' => LString::getMonths(),
	'wdays' => LString::getWeekDays(),

	'hhmm'=> LS('my-services-form-hhmm'),

	'error' =>[
		'allreqyured' =>  LS('form-error-allreqyured'),
		'firstrequired' => LS('my-services-msg-firstrequired'),
		'fillrequired' => LS('my-services-msg-fillrequired'),
		'pricereuired' => LS('my-services-msg-pricereuired'),
		'priceinvalid' => LS('my-services-msg-priceinvalid'),
		'discountinvalid' => LS('my-services-msg-discountinvalid'),
		'discounttoobig' => LS('my-services-msg-discounttoobig'),
		'periodrequired' => LS('my-services-msg-periodrequired'),
		'wdaysrequired' => LS('my-services-msg-wdaysrequired'),
		'dateformat' => LS('my-services-msg-dateformat'),
		'curryear' => LS('my-services-msg-curryear'),
	],

];

?><script><?php $this->jsStart(); ?>
L = <?= json_encode($L); ?>
<?php $this->jsEnd(); ?></script><?php




