<?php 
L('my');
echo $this->myMenu($this->userType, $this->selectMenu);
?><h1 class="text-center"><?= L('my-promo-code') ?></h1>
<div class="col"><?php


if($this->success){
	?><div class="alert alert-success" role="alert">
		<?= L('my-promo-success') ?>
		<?= $this->success ?>
	</div><?php
	$backClass = "btn-primary";
}else{
	?><div class="alert alert-warning" role="alert"><?= $this->error ?></div><?php
	echo $this->formPromo;
	$backClass = "btn-default";
}

?><br><p class="text-center">
	<a href="<?= $this->urlOrder ?>" class="btn <?= $backClass ?>"> 
		<?= L('my-viewvisa-btnback') ?>
	</a>
</p>
</div>
<style>
.col{
	max-width: 400px;
	margin: 0 auto;
}
</style>
