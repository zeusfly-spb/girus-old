<?php 
$item = $this->item;
?><ol class="header">
  <li><a href="<?php echo $this->url([], 'admin_section'); ?>">Подразделы</a></li>
  <li><?php echo $item->_name->default; ?></li>
</ol><?php 
echo $this->form; 



