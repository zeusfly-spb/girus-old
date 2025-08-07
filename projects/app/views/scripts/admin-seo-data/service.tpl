<?php
echo $this->partial('admin-seo-data/masks-nav.tpl');
?>


<ol class="header">
	<!--<li><a href="<?= $this->url([], 'admin_seosearch') ?>">Seo</a></li>-->
	<li><?= AdminSeoDataController::$actionNamesByServiceType[$this->type] ?></li>
</ol>


<div class="text-muted">
  <p>Доступные подстановки:</p>
  <ul>
    <li><code>%YEAR%</code>&nbsp;&mdash; до ноября&nbsp;&mdash; текущий год, с ноября по декабрь&nbsp;&mdash; текущий-следующий;</li>
    <li><code>%NAME%</code>&nbsp;&mdash; название тура или экскурсии;</li>
    <li><code>%TARGET%</code>&nbsp;&mdash; название направления тура или экскурсии;</li>
    <li><code>%PHONE%</code>&nbsp;&mdash; телефон;</li>
</div>
<br />
<?php
echo $this->form;
