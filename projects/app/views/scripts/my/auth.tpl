<?php

$this->headLink()->appendStylesheet("/css/auth.css".'?t='.time());

$isClient = ($this->userType == UserModel::CLIENT);
if(! $this->part){
	$headers = [
		UserModel::CLIENT => L('my-header-client'),
		UserModel::SELLER => L('my-header-seller'),
		UserModel::PARTNER => L('my-header-partner'),
	];
	$header = $headers[$this->userType];
	?><h1 style="text-align:center;margin-bottom: 60px;">
		<?= $header ?>
	</h1><?php
}


if($this->message){
	?><div class="alert alert-info text-center" role="alert">
		<?= $this->message ?>;
	</div><?php
	return;
}


$none = 'style="display:none"';
	if($this->mode =='REGISTER'){
		$showRegister = '';
		$showLogin = $none;
		$showRestore = '';
	}else{
		$showRegister = $none;	
		$showLogin = '';
		$showRestore = '';
		if($this->mode =='RESTORE')
			$showRestore = 'open';
	}

$lheader = L('auth-login-header'); 
$rheader = L('auth-register-header');
$pheader = L('auth-restore-header');

if($isClient){

	?><div class="auth-form auth-user row">
		<?php if(! $this->order): ?>
		<div class="col-md-2"></div>
		<?php endif; ?>	
		<div class="col-md-4">
			<div class="form">
				<h3 class="clearfix">
					<div><?= $lheader ?></div>
				</h3>

				<?= $this->authForms->login ?>
				
				<div class="restore <?= $showRestore ?>">
					<a href="#" class="btn-restore"><?= $pheader ?></a>		
					<div class="form-restore">
						<h3><?= $pheader ?></h3>		
						<?= $this->authForms->restore ?>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="form">
				<h3 class="clearfix">
					<div><?= $rheader ?></div>
				</h3>
				<?= $this->authForms->register ?>
			</div>
		</div>
		<?php if($this->order): ?>
		<div class="col-md-4">
			<div class="auth-order"><?= L('auth-order') ?></div>
		</div>
	<?php endif; ?>
	</div><?php
}else{

	?><div class="auth-form auth-company">
		<div class="form"  <?= $showLogin ?>>
			<h3 class="clearfix">
				<div><?= $lheader ?></div>
				<div class="switch"><?= $rheader ?></div>
			</h3>

			<?= $this->authForms->login ?>

			<div class="restore <?= $showRestore ?>" >
				<a href="#" class="btn-restore"><?= $pheader ?></a>	
				<div class="form-restore">
					<h3><?= $pheader ?></h3>		
					<?= $this->authForms->restore ?>
				</div>
			</div>
		</div>
		<div class="form"  <?= $showRegister ?>>
			<h3 class="clearfix" >
				<div class="switch"><?= $lheader ?></div>
				<div><?= $rheader ?></div>
			</h3>
			<?= $this->authForms->register ?>
		</div>
	</div><?php
}

?><script>
<?php $this->jsStart(); ?>

$(function(){
	$('.btn-restore').click(function(e){
		e.preventDefault()
		$('.restore').addClass('open');
	})
	$('.auth-company .switch').click(function(e) {
		$('.auth-company .form').toggle()
	})
})

<?php $this->jsEnd(); 
?></script>
