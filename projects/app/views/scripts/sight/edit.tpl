<?php ?>
<ol class="header">
  <li><a href="<?php echo $this->url([], 'admin_sight'); ?>">Достопримечательности</a></li>
  <li><?php echo $this->item->_name->default; ?></li>
</ol>
<div style="margin-bottom: 20px;">
  <a href="<?= $this->url(['type' => 'tour', 'id' => $this->item->id], 'admin_sight_services')?>">Связанные туры</a>
  &nbsp;&nbsp;<?= $this->seoDataLinks ?>
</div>
<?php echo $this->form; ?>
