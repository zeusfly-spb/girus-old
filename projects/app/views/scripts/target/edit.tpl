<?php


$url = $this->url([], 'admin_region');
?><ol class="header">
  <li><a href="<?= $url ?>">Направления</a></li>
  <li><?php
  	if($this->region){
  		$r = $this->region;
  		$url = $this->url(['id'=>$r->id], 'admin_region_edit');
  		?><a href="<?= $url ?>"><?= $r->_name->default ?></a><?php
  	}else{
  		echo 'Регион не настроен';
  	}
  ?></li>
  <li><?= $this->item->_name->default; ?></li>
</ol>
<p>&nbsp;&nbsp;<?= $this->seoDataLinks ?></p>
<?php
echo $this->form;

