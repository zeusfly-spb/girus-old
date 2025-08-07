<?php
$formRoute = $this->masks ? 'admin_seodata_mask_form' : 'admin_seodata_combo_form';
$addWord = $this->masks ? 'маску' : 'ссылку';

if ($this->masks) {
	echo $this->partial('admin-seo-data/masks-nav.tpl');
?>
  <ol class="header">
    <li>Маски для фильтров</li>
  </ol>
<?php
}
?>
<p>
  <a class="btn btn-default" href="<?= $this->url(['id' => 'new'], $formRoute) ?>?type=tours">Добавить <?= $addWord ?> для туров</a>
  <a class="btn btn-default" href="<?= $this->url(['id' => 'new'], $formRoute) ?>?type=excursions">Добавить <?= $addWord ?> для экскурсий</a>
</p>
<form method="post" action="">
  <table class="table">
    <tr>
      <th>Ссылка</th>
      <th width="300">Фильтры</th>
      <th>Title</th>
      <th>Description</th>
    </tr>
    <?php
    foreach ($this->items as $item) {
      $filter = [];
      foreach($item->classifiers as $k => $v) {
		    $filter[] = '<span class="text-muted">' . $k . ':</span> ' . LF($v);
	    }
      $filter = implode('<br>', $filter);
      ?>
      <tr>
        <td>
            <a href="<?= $this->url(['id' => $item->id], $formRoute) ?>">
            <?= $item->link ?: $item->id ?>
            </a>
        </td>
        <td><?= $filter ?></td>
        <td><?= LF($item, "title") ?></td>
        <td><?= LF($item, "description") ?></td>
      </tr>
    <?php } ?>
  </table>
</form>
