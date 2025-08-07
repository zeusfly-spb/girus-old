<?php ?>
<ol class="header">
  <li><a href="<?php echo $this->url([], 'admin_country'); ?>">Страны</a></li>
  <li><?php echo $this->item->_name->default; ?></li>
</ol>
<?php echo $this->form; ?>