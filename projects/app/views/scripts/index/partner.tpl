<?php
?>
<div class="no-search-page">
	<div class="header-part-wrapper row">
		<div class="col-xs-12 col">
			<h4><?= L('partner-header') ?></h4>
			<h1><?= L('index-headers-joinus') ?></h1>
		</div>
		<div class="text-part col-xs-12 col-md-6 col">
			<div>
				<p>
					<?= L('partner-text') ?>
				</p>
				<p>
					Пройдите, пожалуйста, регистрацию и получите доступ к вашему личному кабинету
					и специальным нетто ценам на услуги (цены, доступ к которым Вам будет предоставлен после регистрации,
					опубликованы уже за вычетом агентской комиссии).
				</p>
			</div>
			<div>
				<a data-toggle="modal" data-target="#login-modal" onclick="showRegister('partner')" class="btn btn-default">
					<?= L('partner-add') ?>
				</a>
			</div>
		</div>
		<div class="img-part hidden-xs hidden-sm col-xs-12 col-md-6 col"></div>
	</div>
	<div class="tiles-part-wrapper row">
		<div class="col-xs-12 col title">
			<h3><?= L('seller-title') ?></h3>
			<h6><?= L('seller-subtitle') ?></h6>
		</div>
		<!-- ПЛИТКА ПАРТНЕРОВ С КАРТИНКАМИ -->
		<div class="col-xs-12 col tiles">
			<?= L('partner-partners') ?>
			<!--	<div class="partner-tile">
                    <div>
                        <a style="background: url('../img/convenient%20search%20icon.png') no-repeat center" href=""></a>
                    </div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="partner-tile">
                    <div></div>
                </div>
                <div class="add-partner">
                    <div data-toggle="modal" data-target="#login-modal" onclick="showRegister('seller')">
                        <div class="add-icon hidden-xs hidden-sm"></div>
                        <div><?= L('seller-add') ?></div>
                    </div>
                </div>-->
            </div>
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