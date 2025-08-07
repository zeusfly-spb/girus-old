<div class="seo-comboform">
    <?php
    $isNew = $this->id === 'new';
	  $extra_links = [];
    if (!$isNew) {
      $extra_links []= '<a class="delete-combo" style="cursor: pointer; color: #F00;">Удалить</a>';
    }
    ?>

  <ol class="header">
    <?php if (isset($this->mainClassifier)) { ?>
      <li><a href="<?= $this->url([], 'admin_seodata_classifiers') ?>">Одиночные фильтры</a></li>
      <li><a href="<?= $this->mainClassifier->url ?>"><?= $this->mainClassifier->name ?></a></li>
      <li><?= $this->mainClassifier->itemName ?></li>
    <?php
      if (isset($this->mainClassifier->originalUrl)) {
          $extra_links []= '<a href="'.$this->mainClassifier->originalUrl.'">Смотреть оригинал</a>';
      }
    } else if ($this->masks) { ?>
      <li><a href="<?= $this->url([], 'admin_seodata_masks') ?>">Маски</a></li>
    <?php } else { ?>
      <li><a href="<?= $this->url([], 'admin_seodata_combos') ?>">Комбо-фильтры</a></li>
    <?php } ?>
    <li><?= $isNew ? 'Новый' : '#'.$this->id ?></li>
  </ol>
    <?php
    if (count($extra_links) > 0) {
      ?><p><?= join('<span style="display: inline-block; padding: 0 15px;"> | </span>', $extra_links) ?></p><?php
    }
    ?>
<?php
echo $this->form;
?>
</div>

<script type="text/javascript">
<?php $this->jsStart(); ?>
(function() {
  var $selects = $('.seo-comboform select');
  var $linkField = $('input#link');
  function maybeDisableLink() {
    var hasAnyVal = $selects.filter(function(i, n) {
      return n.value === '-1';
    }).length
    $linkField.attr('disabled', hasAnyVal > 0);
  }
  $selects.on('change', maybeDisableLink)
  maybeDisableLink();

  $('.delete-combo').on('click', function () {
    if (confirm("Вы действительно хотите удалить этот фильтр?")) {
      $.ajax({
        method: "POST",
        url: "<?= $this->url(['id' => $this->id], 'admin_seodata_combo_delete') ?>",
        data: {id: <?= $this->id ?>},
        dataType: "json"
      }).done(
        function(r) {
          if (r.id) {
            document.location.href = $('ol.header a').last().attr('href')
          } else {
            alert("Не удалось удалить фильтр: " + r.error)
          }
        }
      )
    }
  })
})();
<?php $this->jsEnd(); ?>
</script>

