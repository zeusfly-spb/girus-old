<?php 

$conf = $this->config();
$isTest = $conf->isTest;
$host =  $conf->host;
$host =  'getinrussia.ru';
$proto  = $this->ssl() ? 'https://' : 'http://';
$path =  $this->url([], 'avia');
$url = $proto . $host . $path;

?><h2 class="title"><?= L('avia-header') ?></h2>
<div style="margin:70px 0;min-height: 155px;">
	<div id='ufs-avia-app'></div>
		<script>
	var UfsAviaAppConfig = {
		"isHashUrl":true,
		"apiEndpoint":"https://api.ufs-online.ru/api/v1",
		"basename":"<?= $path ?>", //пример
		"assetsUrl":"https://spa.ufs-online.ru/aviator-app/assets.json",
		"appDomain":"<?= $host ?>" //пример
	};
	</script>
	<script src='https://spa.ufs-online.ru/aviator-app/widget.js'></script>
	<style>
		.av-search{
			background: #fff;
			border: 1px solid #d2d2d2;
		}
		.av-search__dropdown,
		.av-search__datepicker-set, 
		.av-search__textinput-wrap,
		.av-tip__popup

		{
			border: 1px solid #d2d2d2;
		}
		.av-search__label{
			color: #333;
		}
	</style>
</div><?php 


