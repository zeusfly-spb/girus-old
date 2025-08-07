<?php
// return;
?>
<ol class="header">
	<li><a href="<?= $this->list_url ?>"><?= $this->list_title ?></a></li>
	<li><a href="<?= $this->item_url ?>"><?php echo $this->item->_name->default; ?></a></li>
	<li>Привязанные <?= mb_strtolower($this->serviceTypeNamePlural) ?></li>
</ol>
<style type="text/css">
#insert_list_modal {
    position: fixed;
    width: 700px;
    height: 450px;
    padding: 20px;
    background: #FFF;
    top: calc((100vh - 450px)/2);
    right: calc((100vw - 700px)/2);
    box-shadow: 5px 5px 25px rgb(0 0 0 / 40%);
    border: 1px solid #CCC;
    border-radius: 3px;
    display: none;
}
#insert_list_modal.visible {
    display: flex;
}
#insert_list_modal label {
    display: block;
}
#insert_list_modal textarea {
    display: block;
    height: 330px;
    width: 100%;
}

#insert_list_modal .preview_item {
    font-size: 12px;
    margin-bottom: 5px;
}
#insert_list_modal .preview_item.active a {
    font-weight: bold;
}
#insert_list_preview {
    width: 50%;
    max-height: 330px;
    margin-left: 10px;
    overflow: auto;
}
</style>
<div style="position: relative; margin: 15px 0">
  <button id="insert_list" class="btn-primary btn">Вставить списком</button>
  <div id="insert_list_modal">
    <div style="width: 50%;">
      <label><textarea placeholder="Ссылки или ID, с новой строки"></textarea></label>
      <button id="insert_list_cancel" class="btn-secondary btn">Отмена</button>
      <button id="insert_list_run" class="btn-primary btn" disabled>Поставить галочки</button>
    </div>
    <div id="insert_list_preview">
      ничего не выбрано
    </div>
  </div>
</div>

<script><?php $this->jsStart(); ?>
  $(function() {
    var $m = $('#insert_list_modal'),
        $t = $m.find('textarea'),
        $preview = $('#insert_list_preview'),
        $run = $('#insert_list_run'),
        getItems = function() {
          var added = {}
          return $t.val().split("\n").map(function(v) {
            var idm = v.trim().match(/\d+/)
            if (!idm) {
              return
            }
            var id = idm[0]
            if (added[id]) {
              return
            }
            const $input = $(`input[id="${id}"]`)
            if (!$input.length) {
              return
            }
            var $row = $input.closest('tr'),
                name = $row.find('label').text(),
                checked = !!$row.find('input').get(0).checked
            added[id] = true
            console.log(id, $row.find('input').get(0).checked)
            return {id, name, checked};
          }).filter(Boolean)
        },
        updateItems = function () {
          var items = getItems();
          if (items.length === 0) {
            $preview.text('ничего не выбрано')
            $run.attr('disabled', true)
          } else {
            $preview.html(items.map(function (item) {
              return `<div class="preview_item ${item.checked ? 'active' : ''}"><b>${item.id}</b> <a href="/ru/tour/${item.id}">${item.name}</a></div>`
            }).join("\n"))
            $run.attr('disabled', null)
          }
        };

    $('#insert_list').on('click', function () {
      $m.addClass('visible')
      $t.focus();
    })
    $('#insert_list_cancel').on('click', function () {
      $m.removeClass('visible')
    })
    $t.on('input', updateItems)
    $run.on('click', function() {
      var items = getItems();
      for (var i = 0; i < items.length; i++) {
        $(`input[id="${items[i].id}"]`).get(0).checked = true
      }
      $m.removeClass('visible')
    })
    $('#classifier_binding_table').on('change', updateItems)
  })
<?php $this->jsEnd(); ?></script>

<form action="" method="post">
	<table class="table" id="classifier_binding_table">
		<tr>
			<th>ID</th>
			<th></th>
			<th>Услуга</th>
		</tr>
		<?php
		foreach ($this->services as $service) {
			?>
			<tr>
				<td>
					<a href="<?= $service->url ?>" target="_blank"><?=$service->id?></a>
				</td>
				<td>
					<input
						id="<?=$service->id?>"
						type="checkbox"
						name="on[<?=$service->id?>]"
						<?= $service->on ? ' checked="checked"': "" ?>
					/>
				</td>
				<td><label for="<?=$service->id?>"><?= LF($service, "name") ?></label></td>
			</tr>
			<?php
		}
		?>
	</table>

	<input type="submit" name="OK" id="OK" value="Сохранить" class="btn-primary btn pull-right">
</form>
