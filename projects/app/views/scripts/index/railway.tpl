<?php 



// аэроэкспресс
/*
Мы размещаем приложенмие на странице с адресом "https://getinrussia.ru/railway"
Соответственно, в конфигурации указали:
"domain":"getinrussia.ru"
"aviasalesLink":"https://getinrussia.ru/railway"
Никакие другие настройки не должны содержать ссылки на наш домен, правильно?




*/


$conf = $this->config();
$isTest = $conf->isTest;
$host =  $conf->host;
$host =  'getinrussia.ru';
$proto  = $this->ssl() ? 'https://' : 'http://';
$path =  $this->url([], 'railway');
$url = $proto . $host . $path;

?><h2 class="title"><?= L('railway-header') ?></h2>
<div style="margin:70px 0;min-height: 155px;">
	<div id="ufs-railway-app"></div> 
	 <script>
	 var UfsRailwayAppConfig = {
		"isHashUrl": true,
		//"appDomain": "ufs-online.ru", //Пример
		"appDomain": "<?= $host ?>",
		"basename": "<?= $path ?>", 
		"trainsUrls": "<?= $url ?>",

		"searchUrls": {
			"ru": "<?= $url ?>" //пример
		},

		"apiEndpoint": "https://api.ufs-online.ru/api/v1",
		"lang": "ru", 
		"offer": {
			"publicOfferType": "partner"
		},
		"color":"blue"
	 };
	 </script>
	 <script src="https://spa.ufs-online.ru/kupit-zhd-bilety/widget.js"></script>
</div><?php


?><h2 class="title"><?= L('railway-aeroexpress') ?></h2><?php



?>
<div style="margin:70px 0;min-height: 230px;">
	<div id="aeroexpress-app"></div> 
	<script>
	window.aeroexpressAppConfig={
		"isHashUrl": true,
		
		//"domain": "aex.ufs-online.ru", //пример
		//"aviasalesLink":"https://avia.ufs-online.ru//", //пример
		"domain": "<?= $host ?>",
		"aviasalesLink":"<?= $url ?>", //пример

		"elementId": "aeroexpress-app", 
		"currencySettings": {
			"default": "RUB", 
			"available": ["RUB",  "USD", "EUR", "GBP", "CNY"]
		},      
		"languageSettings": {
			"lang":"ru",
			"isHideLanguageSwitcher":false,
			"isHideRoutePathLanguage":false
		},
		"isHideLinkMyOrder":false,
		"showSupportInfo":false,
		"showAviasalesLink":true,
		"color":"blue",
	};
	window.aeroexpressApiConfig={
		"host": "aeroexpressapi.ufs-online.ru"
	};
	window.aeroexpressServerConfig={
		"host": "https://aex.ufs-online.ru"
	};
	</script>
	<script src="https://aex.ufs-online.ru/static/apploader.js"></script>
</div>
<?php

