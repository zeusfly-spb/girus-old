<?php
$addTour = $this->url(['type' => 'tour'], 'admin_seosearch_add');
$addExcursion = $this->url(['type' => 'excursion'], 'admin_seosearch_add');
$tourPageUrl = $this->url(['type' => 'tour'], 'admin_seosearch_service');
$excursionPageUrl = $this->url(['type' => 'excursion'], 'admin_seosearch_service');
?>

<p>
	<a class="btn btn-default" href="<?= $addTour ?>">Добавить ссылку для туров</a>
	<a class="btn btn-default" href="<?= $addExcursion ?>">Добавить ссылку для экскурсий</a>
	<a class="btn btn-default" href="<?= $tourPageUrl ?>">
      <?= AdminSeosearchController::$actionNamesByServiceType['tour']?>
  </a>
	<a class="btn btn-default" href="<?= $excursionPageUrl ?>">
      <?= AdminSeosearchController::$actionNamesByServiceType['excursion']?>
  </a>
</p>
