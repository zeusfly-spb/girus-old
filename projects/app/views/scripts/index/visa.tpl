<?php 

?><h2 class="title"><?= L('visa-header') ?></h2><?php
$text = L('visa-text'); 

$text = preg_replace(
	'/(https?:\S+)/u', 
	'<a href="$1" target="_blank">ссылка</a>', 
	$text
);

echo $text;

