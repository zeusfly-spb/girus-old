<?php
?>
<div class="no-search-page">
	<div class="header-part-wrapper row">
		<div class="col-xs-12 col">
			<h4><?= L('seller-header') ?></h4>
			<h1><?= L('index-headers-joinus') ?></h1>
		</div>
		<div class="text-part col-xs-12 col-md-6 col">
			<div>
				<p>
					<?= L('seller-text') ?>
				</p>
				<p>
					Заполните, пожалуйста, прилагаемую анкету Поставщика, и наши специалисты свяжутся
					с Вами для согласования перечня услуг, которые будут выгружены на реализацию на площадке нашего Сервиса.
				</p>
			</div>
			<div>
				<a href="/files/Договор Туроператор 2020.docx" class="btn btn-default">
					<?= L('seller-download') ?>
				</a>
				<a data-toggle="modal" data-target="#login-modal" onclick="showRegister('seller')" class="btn btn-default">
					<?= L('seller-add') ?>
				</a>
			</div>
		</div>
		<div class="img-part col-xs-12 col-md-6 col hidden-xs hidden-sm"></div>
	</div>
</div>
<style>
	.search-section{
		background: #20244A none;
	}

	.search-section .gradient, .search-section .smoke{
		background: none;
	}

	.search-section .search-form-wrapper{
		display: block;
	}

	@media (min-width: 992px)
	{
		.search-section .search-form-wrapper {
			display: none;
		}
	}
</style>