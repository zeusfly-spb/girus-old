<?php 
$type  = ServiceModel::getTypeNames($this->item->type);
$link = $this->item->link;
?>
<ol class="header">
	<li><a href="<?= $this->url([], 'admin_seosearch') ?>">Seo-ссылки</a></li>
	<li><?= $type ?></li>
	<li><?= $link ?></li>
</ol>

<div class="text-muted">
	Для подстановки текущего года в текстовых полях используйте шaблон <code>%YEAR%</code><br>
	Можно сформировать ссылку автоматически: <a href="#" class="auto-link">сформировать</a>
</div>

<?php echo $this->form; ?>

<script><?php $this->jsStart(); ?>
$(function(){
	$('.auto-link').click(function(e) {
		e.preventDefault();
		var fields = ['target', 'category', 'collection']
		var result = []
		for (var i = 0; i < fields.length; i++){
			var selector = 'form select#'+fields[i]+' option:selected';
			var text = $(selector).text();
			if(! text) continue;
			text = lib.translit(text).toLowerCase().replace(/[^a-z0-9_-]+/g,'-');
			result.push(text)
		}
		$('form input#link').val(result.join("/"));
	})
})
<?php $this->jsEnd(); ?></script><?php