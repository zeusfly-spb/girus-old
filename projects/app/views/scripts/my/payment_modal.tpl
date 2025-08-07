<?php
$l = $this->order;

$terms = $l->_terms->getAnnulmentTerms();

if($l->visa){
	if($l->visa->status != VisaModel::READY)
		$visa_fine = $l->visa->cost.' ₽';
	else if($l->visa->white)
		$visa_fine = ($this->visaPrice->rub * $l->qty) .' ₽';
	else
		$visa_fine = '100% стоимости заявки';

	$terms[] =  'Аннуляция визовой поддержки со штрафом '.$visa_fine;
}



// по умолчанию предлагаем сумму след платежа
// ограничиваем ми и макс сумму платежа
$next_pay = $l->next_pay - $l->pay;
$max_pay = $l->cost - $l->pay;
$min_pay = 1;
if($l->_next_delta <= 60*60)
	$min_pay = $next_pay;
$pay_help = $min_pay  ==  $max_pay ? '' : "(от $min_pay до  $max_pay ₽)";

?><div class="modal fade modal-payment" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title">Оплатить заявку</h4>
			</div>
			<div class="modal-body">
				<div class="form-horizontal">
					<div class="form-group">
						<label class="col-sm-4 control-label">Сумма платежа</label>
						<div class="col-sm-4">
							<div class="input-group">
								<input type="text" class="form-control input-pay text-right" 
									value="<?= $next_pay ?>" 
									data-min="<?= $min_pay ?>" data-max="<?= $max_pay ?>">
								<span class="input-group-addon">₽</span>
							</div>
						</div>
						<div class="col-sm-4 pay-help"><?= $pay_help ?></div>
					</div>
				</div>
				<div class="error text-center text-danger small" style="display: none">Сумма указана неверно!</div>
				<p>Условия оплаты и аннулирования:</p>
				<ul class="terms text-info"><?php
					foreach($terms as $line) 
						echo '<li>'.$line.'</li>';
					
				?></ul>
				<div class="checkbox">	
					<label>
						<input type="checkbox" class="agree"> 
						Подтверждаю свое согласие с условиями.
					</label>
				</div>
				
			</div>
			<div class="modal-footer">
				<a class="btn btn-default" data-dismiss="modal">Отмена</a>
				<a class="btn btn-primary" href="<?= $this->urlPayment ?>">Оплатить</a>
			</div>
		</div>
	</div>
</div><?php
