<?php
echo $this->render('seller-service/common.tpl');	

$service = $this->service;
echo $this->sellerHeader([
	LS('my-services-header') => $this->url([], 'seller_services'),
	LS('my-services-type-'.$service) => $this->url(['service' => $service], 'seller_service_list'),
	LS('form-button-add') => '',
]);


if($this->langs){

	?><h4>Выбор языка</h4>
	<p>Укажите языки, на которых будут доступна услуга:
	

	<div class="form-langs text-center">
		<?php	
		foreach ($this->langs as $l){
			?><div class="item">
				<label>
					<input type="checkbox" value="<?= $l->id ?>">
					<?= $l->_name->default ?>
				</label> 
			</div><?php
		}
		?>
		<div class="submit">
			<form method="post">
			<input type="hidden" name="langs" id="langs">
			<button class="btn btn-primary">Выбрать</button>
			</form>
		</div>
	</div>

	<p>Информация об услуга будет опубликована в версиях сайта для выбранных языков.
	При выборе английского языка услуга автоматически публикуется на всех инстранных языках (кроме русского).
	<p>Для выбранных языков необходимо будет ввести переводы текстов описания услуги, 
		и можно будет указать отдельные цены и квоты.
	<p>Необхдимо выбрать как минимум один язык. 


	<style>
		.form-langs{
			max-width: 1050px;
			margin: 30px auto;
		}
		.form-langs .item{
			width: 150px;
			display: inline-block;
		}
		
		.form-langs .submit{
			margin-top: 20px;
			
		}
	</style>
	<script><?php $this->jsStart(); ?>
	$(function(){
		$('.form-langs form').submit(function (e){
			var list = []  
			$('.form-langs').find(':checked').each(function(){
				list.push($(this).val());
			})
			if(list.length){
				$(this).find('#langs').val(JSON.stringify(list))
			}else{
				lib.showAlert("Ошибка!", "Необходимо выбрать минимум один язык")
				e.preventDefault()
			}

		})
	})
	<?php $this->jsEnd(); ?></script><?php
	return;
}

echo $this->form;

?><style>
.quotes1, .quotes1{

}
</style>