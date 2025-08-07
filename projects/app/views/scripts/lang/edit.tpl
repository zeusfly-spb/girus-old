<?php ?>
<ol class="header">
  <li><a href="<?php echo $this->url([], 'admin_lang'); ?>">Языки</a></li>
  <li><?php echo $this->item->_name->default; ?></li>
</ol>
<?php echo $this->form; ?>