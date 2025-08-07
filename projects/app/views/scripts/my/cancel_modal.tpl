<?php
$l = $this->order;
$terms = $l->_terms->getAnnulmentTerms();
if($l->visa && $l->visa->status != VisaModel::READY)
	$terms[] = 'Аннуляция визовой поддержки со штрафом   '.$l->visa->cost.' ₽';



?><div class="modal fade modal-cancel" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				<h4 class="modal-title">Аннулировать заявку</h4>
			</div>
			<div class="modal-body">
				<p>Пожалуйста, подтвердите аннулирование заявки.</p>
				<?php if($l->pay): ?>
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
				<?php endif; ?>
			</div>
			<div class="modal-footer">
				<a class="btn btn-default" data-dismiss="modal">Отмена</a>
				<a class="btn btn-primary" href="<?= $this->urlCancel ?>">Аннулировать</a>
			</div>
		</div>
	</div>
</div><?php


	