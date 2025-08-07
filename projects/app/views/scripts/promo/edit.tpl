<?php ?>
<ol class="header">
  <li><a href="<?php echo $this->url([], 'admin_promo'); ?>">Промокоды</a></li>
  <li><?php echo $this->item->id; ?></li>
</ol><?php 
if($this->item->used){
	$url= $this->url([], 'admin_orders').'?SEARCH=Поиск&promo='.urlencode($this->item->id);
	?><p>Этот промокод был использован:
		<a href="<?= $url ?>">
			посмотреть заявки(<?= $this->item->used ?> шт)
		</a>
	</p><?php

}


echo $this->form; 


