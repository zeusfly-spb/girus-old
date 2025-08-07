<?php
?><ol class="header">
	<li>Кабинет администратора</li>
</ol>
<p>Разделы кабинета:
<?php
$menu =  $this->adminMenu()->getMenu(); 


?><div class="row"><?php

foreach($menu as $name => $submenu){
	?>
	<div class="col-md-4">
		<div class="panel panel-default">
		<div class="panel-heading">
			<h3 class="panel-title">
				<?= $name ?>: 
			</h3>
		</div>
		<div class="list-group"><?php
		foreach($submenu as $sname => $sroute){
			if($name == 'Услуги')
				$url =  $this->url(['service' => $sroute], 'admin_service');
			else
				$url =  $this->url([], $sroute);
			
			?><a class="list-group-item" href="<?= $url ?>"><?= $sname ?></a><?php
		}
		?></div></div>
	</div>
	<?php
	
}

?>
<style type="text/css">

</style>