<?php
$masksPageUrl = $this->url([], 'admin_seodata_masks');
$tourPageUrl = $this->url(['type' => 'tour'], 'admin_seodata_service');
$excursionPageUrl = $this->url(['type' => 'excursion'], 'admin_seodata_service');
?>

<style type="text/css">
.mask-nav a {
    display: inline-block;
    margin-right: 16px;
}
</style>

<p class="mask-nav">
	<a href="<?= $masksPageUrl ?>">
		Маски для фильтров
	</a>
	<a href="<?= $tourPageUrl ?>">
		<?= AdminSeoDataController::$actionNamesByServiceType['tour']?>
	</a>
	<a href="<?= $excursionPageUrl ?>">
		<?= AdminSeoDataController::$actionNamesByServiceType['excursion']?>
	</a>
</p>
