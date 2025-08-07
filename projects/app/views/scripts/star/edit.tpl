<?php 
$acmd = $this->acmd;
$acmd_url = $this->url(['id'=>$acmd->id], 'admin_acmd_edit');

?><ol class="header">
  <li><a href="<?= $this->url([], 'admin_acmd') ?>">Размещение</a></li>
  <li><a href="<?= $acmd_url ?>"><?= $acmd->_name->default ?></a></li>
  <li><?= $this->item->_name->default ?></li>
</ol><?php 
echo $this->form; 

