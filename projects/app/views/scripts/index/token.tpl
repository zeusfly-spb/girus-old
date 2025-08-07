<?php ?>
<div class="row">
	<div class="col-md-6 col-md-offset-3"><?php 
	if($this->form){
		?><h1><?= L('auth-restore-header') ?></h1><?php
		echo $this->form;
	}else if($this->error){
		?><div class="alert alert-warning" role="alert"><?= $this->error ?></div><?php
	}
	?></div>
</div>