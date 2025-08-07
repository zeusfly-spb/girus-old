<?php
LS('my');
echo $this->myMenu($this->userType, $this->selectMenu);
if(empty($this->order)){
	?><p><?= L('my-viewvisa-empty') ?></p><?php
	return;
}
$id = $this->order->id;
$urlOrder =  $this->url(['id' => $id], $this->userType.'_order');

echo $this->sellerHeader([
	LS('my-orders-order').' № '.$id => $urlOrder, 
	LS('my-viewvisa-header') => ''
]);


$this->headScript()->appendFile('/js/visa.js?t='.time());
$data = htmlentities(json_encode($this->visa, JSON_UNESCAPED_UNICODE));
?><div class="visa-list" data-visa="<?= $data ?>"></div>
<p class="text-right">
	<a class="btn btn-primary" href="<?= $urlOrder ?>">
		<?= L('my-viewvisa-btnback') ?>
	</a>
</p>
<div style="display: none">
	<?= $this->render('my/visa_view.tpl'); ?>
</div><?php


