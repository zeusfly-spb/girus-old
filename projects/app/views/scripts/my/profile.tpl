<?php
$type = $this->userType;
echo $this->myMenu($type, $type.'_profile');

?><h3><?= L('my-profile-personal') ?></h3><?php
echo $this->forms->profile;

?><h3><?= L('my-profile-password') ?></h3><?php
echo $this->forms->password;


if($this->org){
	?><h3><?= L('my-profile-company') ?></h3>
	<div class="row">
		<div class="col-sm-1"><?= L('auth-field-orgname') ?></div>
		<div class="col-sm-11"><?php echo $this->org->orgname; ?></p></div>
	</div>
	<div class="row">
		<div class="col-sm-1"><?= L('auth-field-inn') ?></div>
		<div class="col-sm-11"><?php echo $this->org->inn; ?></p></div>
	</div>
	<p><?= L('my-profile-help') ?></p><?php
}

