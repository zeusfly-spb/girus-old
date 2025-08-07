<?php
$this->headLink()->appendStylesheet("/css/tour.css".'?t='.time());

$id = $this->srv->id;
$service = $this->service;
$url = $this->url(['service' => $service, 'id'=>$id ], 'admin_service_edit');
$seller = $this->srv->_seller;

?><ol class="header">
	<li><a href="<?= $this->url(['service' => $service], 'admin_service')?>"><?= ServiceModel::getTypeNames($service) ?></a></li>
	<li><?= ServiceModel::getTypeName($service) ?> № <?= $id ?></li>
	<li>Поставщик: <a href="<?= $this->url(array('id'=>$seller->id), 'admin_seller_view') ?>"><?= $seller->orgname ?></a></li>

</ol><?php
// fakeback
$urlFakeback = $this->url(['id' => $id], 'admin_fakeback_edit');
?><a href="<?= $urlFakeback ?>" class="btn btn-default">Отзывы +</a><?php



switch($this->srv->status){
	case ServiceModel::CREATE: 
		?><h3>Текущий статус услуги: Редактирование</h2>
		<p>Поставщик заполняет информацияю об услуге, но еще не отправил ее на проверку.<?php
		break;
	case ServiceModel::CHECK: 
		
		$urlBack = $this->url(
			['id'=>$id, 'service'=>$service, 'status'=>ServiceModel::BACK], 
			'admin_service_status'
		);
		
		?><h3>Текущий статус услуги: Проверка</h2>

		<p>Необходимо проверить информацию об услуге, введенную поставщиком.
		<br>При наличии ошибок верните услугу на доработку поставщику.
		<p><a class="btn btn-default" href="<?php echo $urlBack; ?>">Вернуть</a><?php

		if($this->isPricesComplete){
			$urlPublic = $this->url(
					['id'=>$id, 'service'=>$service, 'status'=>ServiceModel::ACTIVE], 
					'admin_service_status'
			);

			?><p>Если замечений к поставщику нет и комиссии настроены, опубликуйте услугу на сайте:
			<p><a class="btn btn-primary" href="<?php echo $urlPublic; ?>">Опубликовать</a><?php
		}else{
			?><p>Для публикации услуги необходимо настроить комиссии для партнеров.<?php
			
		}
		?><h3>Комиссии для партнеров</h3><?php
		$this->headScript()->appendFile("/js/tour.js?t=".time());
		$iReady = '<i class="far fa-check-circle"></i> ';
		$iNone = '<i class="far fa-question-circle"></i> ';
		$vars = count($this->forms) > 1;
		foreach ($this->forms as $f){
			list($title, $form, $offer) = $f;
			echo '<h4>';
			if($vars)
				echo '<p>'.$title.'</p>';
			if($offer->prices_partner)
				echo ' <div class="text-success">'.$iReady ."Комиссии настроены.<div>";
			else
				echo ' <div class="text-danger">'.$iNone .'Комиссии не настроены!<div>';
			echo '</h4>';
			//echo '<div style="max-width:800px">';
			echo $form;
			//echo '</div>';
		}

		break;
	case ServiceModel::BACK: 
		?><h3>Текущий статус услуги: Отклонено</h2>
		<p>Поставщик исправляет информацияю об услуге, но еще не отправил ее на проверку.
		<?php
		break;
	case ServiceModel::ACTIVE: 
		$urlLock = $this->url(['id'=>$id, 'service' => $service, 'status'=>ServiceModel::ALOCK], 'admin_service_status');
		?><h3>Текущий статус услуги: Опубликовано</h2>
		<p>Информация об услуге опубликована на сайте и доступна для оформления заявок.
		<br>Чтобы временно убрать услугу с сайта, вы можете заблокировать его:
		<p><a class="btn btn-primary" href="<?php echo $urlLock; ?>">Заблокировать</a><?php
		

		?><h3>Рейтинг услуги</h2>
		<p>Услуги с максимальным рейтингом (5) выводтся на главной странице в блоке "Лучшие предложения".
		<form method="post" class="form-inline">
		<div class="form-group">
		<?php 
		$val = $this->srv->rating;
		for ($i=0; $i <=5 ; $i++){ 
			?><label class="radio-inline">
				<input type="radio" name="rating" value="<?= $i ?>" 
				<?= ($val == $i  ? 'checked' : '') ?> >
				<?= $i ?>
			</label><?php
		}
		?></div>
		<input type="submit" class="btn btn-primary" name="RATING" value="Сохранить">
		</form>
		<style>.radio-inline{margin-right: 10px;} </style>
		<?php

		break;

	case ServiceModel::ALOCK: 
		$urlActive = $this->url(['id'=>$id, 'service' => $service, 'status'=>ServiceModel::ACTIVE], 'admin_service_status');
		?><h3>Текущий статус услуги: Заблокировано администратором</h2>
		<p>Вы можете разблокировать услугу, и она снова будет доступен на сайте:
		<p><a class="btn btn-primary" href="<?php echo $urlActive; ?>">Разблокировать</a>
		<?php
		break;
	case ServiceModel::SLOCK: 
		?><h3>Текущий статус услуги: Заблокировано поставщиком</h2>
		<p>Поставщик досрочно снял услугу с публикации. <?php
		break;

	case ServiceModel::STOP: 
		?><h3>Текущий статус: Завершено</h2>
		<p>Продажи услуги завершились, предложение автоматически снято с публикации.<?php
		break;
}
echo $this->serviceView(false, $this->srv);	

