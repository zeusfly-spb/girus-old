<?php
$this->headScript()->appendFile("/js/ml.js?t=".time());
?>
<p class="nav-links">
<?php
foreach ($this->classifiers as $cl) {
  if (!$cl->active) { ?>
    <a href="<?=$cl->href?>"><?= $cl->name ?></a>
  <?php } else { ?>
    <b><?= $cl->name ?></b>
<?php
  }
}
?>
</p>
<p class="nav-links">
	<?php
	foreach ($this->types as $typ) {
		if (!$typ->active) { ?>
          <a href="<?=$typ->href?>"><?= $typ->name ?></a>
    <?php } else { ?>
      <b><?= $typ->name ?></b>
			<?php
		}
	}
	?>
</p>

<style type="text/css">
  .nav-links  a, .nav-links b {
      display: inline-block;
      margin-right: 16px;
  }
  .ml-table-form label {
      display: none !important;
  }
</style>
<?php
$dataMl = $this->isCommon ? null : ' data-ml="'.htmlentities(json_encode(['langs' => TextModel::$LANG])).'" '
?>
<form method="post" action="" <?= $dataMl ?> class="ml-table-form">
  <table class="table">
    <tr>
      <th width="300"><?= $this->classifierName ?></th>
      <th>Ссылка</th>
      <?php if (!$this->isCommon) {
        ?>
        <th>Title</th>
        <th>Description</th>
        <?php
      }
      ?>
    </tr>
    <?php foreach ($this->items as $item) { ?>
      <tr>
        <td>
          <?php if (isset($item->url)) { ?>
            <a href="<?=$item->url?>">[<?=$item->id ?>] <?= LF($item) ?></a>
          <?php } else { ?>
            [<?=$item->id ?>] <?= LF($item) ?>
          <?php } ?>
        </td>
        <td>
          <input name="link[<?= $item->id ?>]" value="<?= $item->link ?? '' ?>" class="form-control" />
        </td>
        <?php
        if (!$this->isCommon) {
        ?>
        <td>
          <input
            type="hidden"
            name="title[<?=$item->id ?>]"
            value="<?= htmlentities( $item->title ?? '{}') ?>"
            class="form-control"
            data-ml="{&quot;type&quot;:&quot;text&quot;}"
          />
        </td>
        <td>
          <input
            type="hidden"
            name="description[<?=$item->id ?>]"
            value="<?= htmlentities( $item->description ?? '{}') ?>"
            class="form-control"
            data-ml="{&quot;type&quot;:&quot;text&quot;}"
            id="title"
          />
        </td>
        <?php
		    }
        ?>
      </tr>
    <?php } ?>
  </table>

  <input type="submit" name="OK" id="OK" value="Сохранить" class="btn-primary btn pull-right">
</form>
