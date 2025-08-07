<?php

$this->headScript()->appendFile("/js/admin.js?t=".time());
$item = $this->item;

$type = $this->type;
$type_name = $this->type_name;

$url = $this->url([], 'admin_tematics');
$urlType = $this->url(['type'=>$type], 'admin_tematics_type');

?><ol class="header">
  <li><a href="<?= $url ?>">Тематики</a></li>
  <li><a href="<?= $urlType ?>"><?= $type_name ?></a></li>
  <li><?php echo $item->_name->default; ?></li>
</ol>

<p>&nbsp;&nbsp;<?= $this->seoDataLinks ?></p>
<?php



echo $this->form;

