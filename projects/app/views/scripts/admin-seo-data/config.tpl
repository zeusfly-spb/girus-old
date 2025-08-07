<h3>Индексируемые комбинации фильтров</h3>
<form method="post" action="">
<?php
foreach ($this->types as $tk => $type) {
	?>
  <div
    class="seo-config"
    data-classifiers="<?= htmlentities(json_encode($type['classifiers'])) ?>"
    data-type="<?= $tk ?>"
  >
	<h4><?= $type['label'] ?></h4>
  <table class="table">
    <thead>
      <tr>
        <?php foreach ($type['classifiers'] as $cl) {?>
        <th><?= $cl->name ?></th>
        <?php } ?>
        <th></th>
      </tr>
    </thead>
    <tbody>
    <?php
    foreach ($type['values'] as $vi => $val) {
      ?>
      <tr data-vi="<?=$vi?>">
      <?php
      foreach ($type['classifiers'] as $cl) {
        $checked = in_array($cl->keyword, $val);
        ?>
        <td>
          <input name="<?=$tk?>[<?=$vi?>][<?=$cl->keyword?>]" type="checkbox" <?= $checked ? 'checked' : '' ?>>
        </td>
        <?php
      }
      ?><td><a class="drop">удалить</a><?php
      ?>
      </tr>
      <?php
    }
    ?>
    </tbody>
  </table>
  <input type="button" value="Добавить правило" class="btn-primary btn add-rule">
  </div>
  <?php
}
?>
<input type="submit" name="OK" id="OK" value="Сохранить" class="btn-primary btn pull-right">
</form>

<script type="text/javascript">
<?php $this->jsStart(); ?>
$(function () {
  $('.add-rule').click(function (e) {
    const $block = $(this).closest('.seo-config')
    const typ = $block.data('type')
    const classifiers = $block.data('classifiers')
    const $tbody = $block.find('tbody')
    const vi = Number($block.find('tr').last().data('vi') || 0) + 1;
    const $tr = $(`<tr data-vi="${vi}">`)
    classifiers.forEach((cl) => {
      $tr.append(`<td><input name="${typ}[${vi}][${cl.keyword}]" type="checkbox" /></td>`)
    })
    $tr.append('<td><a class="drop">удалить</a></td>')
    $tbody.append($tr)
  })
  $('.seo-config').on('click', '.drop', function(e) {
    const $tr = $(e.target).closest('tr');
    $tr.remove();
  });
})
<?php $this->jsEnd(); ?>
</script>
