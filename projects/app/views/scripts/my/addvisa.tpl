<?php
echo $this->myMenu($this->userType, $this->selectMenu);
if(empty($this->order)){
	?><p><?= L('my-addvisa-disable') ?></p><?php
	return;
}


$this->headLink()->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
$hs = $this->headScript();
$hs->appendFile('/js/moment-with-locales.min.js', 'text/javascript');
$hs->appendFile('/js/bootstrap-datetimepicker.min.js', 'text/javascript');
$hs->appendFile('/js/visa_add.js?t='.time());






$countries = '<option value="">'.L('my-addvisa-skip');
foreach ($this->country as $l)
	$countries .= '<option value="'.$l->id.'" data-visa="'.$l->visa.'">'.$l->name;
?>
<div class="visa-order">
	<form method="post" class="submit">
		<input type="hidden" name="data">
	</form>
	<div class="step step-country">
		<h3><?= L('my-addvisa-header1') ?></h3>
		<p><?= L('my-addvisa-text1') ?>:
		<div class="form-country form-horizontal"><?php
			for($i = 1; $i <= $this->order->qty; $i++){
				?><div class="form-group">
					<label for="c<?= $i ?>" class="col-sm-2">
						<?= $i ?> <?= L('my-addvisa-person') ?>:
					</label>
					<div class="col-sm-10">
						<select name="c<?= $i ?>" id="c<?= $i ?>" class="form-control">
							<?= $countries ?>
						</select>
					</div>
				</div><?php
			}
		?><div class="form-group form-group-count">
				<label class="col-sm-2"><?= L('my-addvisa-total') ?>:</label>
				<div class="col-sm-10">
					<p class="form-control-static value"></p>
				</div>
			</div>

		</div>
		<div class="terms panel panel-default">
			<div class="panel-heading"><?= L('my-addvisa-terms-header') ?></div>
			<div class="panel-body">
				<div class="terms-white">
					<?= L('my-addvisa-terms-white') ?>
				</div>
				<div class="terms-black">
					<?= L('my-addvisa-terms-black') ?>
				</div>
			</div>
			<div class="panel-footer text-center">
				<label>
					<input type="checkbox" class="agree">
					<?= L('my-addvisa-terms-agree') ?>
				</label>
			</div>
		</div>
		<div class="row step-nav">
			<div class="col-md-2 text-left">
				<button class="btn-default btn step-prev">
					<i class="fas fa-long-arrow-alt-left"></i>
					<?= L('my-addvisa-btnback') ?>
				</button>
			</div>
			<div class="col-md-8">
			</div>
			<div class="col-md-2 text-right">
				<button class="btn-primary btn step-next">
					<?= L('my-addvisa-btnnext') ?> 
					<i class="fas fa-long-arrow-alt-right"></i>
				</button>
			</div>	
		</div>
	</div>
	<div class="step step-visa">
		<h3><?= L('my-addvisa-header2') ?> <span class="visa-progress"></span></h3>
		<p>
			<?= L('my-addvisa-text2') ?> № <span class="visa-number"></span>, 
			<?= L('my-addvisa-country') ?>: <span class="visa-country"></span>
		<form class="visa-form">
			<div class="form-group">
				<label for="f1">1. Nationality</label>
				<input type="text" name="f1" id="f1" class="form-control">
				<span class="help-block">
					If you had USSR or Russian nationality at some time please indicate when you lost it
				</span>
			</div>
			<div class="form-group">
				<label for="f2">2. Surname</label>
				<input type="text" name="f2" id="f2" class="form-control">
				<span class="help-block">as in passport</span>
			</div>
			<div class="form-group">
				<label for="f3">3. First name, other names, patronymic names</label>
				<input type="text" name="f3" id="f3" class="form-control">
				<span class="help-block">as in passport</span>
			</div>
			<div class="form-group">
				<label for="f4">4. Date of birth</label>
				<input type="text" name="f4" id="f4" class="form-control">
				<span class="help-block">dd/mm/yy</span>
			</div>
			<div class="form-group">
				<label for="f5">5. Sex</label>
				<div>
					<label class="radio-inline"><input type="radio" name="f5" value="M">M</label>
					<label class="radio-inline"><input type="radio" name="f5" value="F">F</label>
				</div>
			</div>
			<div class="form-group">
				<label for="f61">6. Passport No</label>
				<input type="text" name="f61" id="f61" class="form-control">
			</div>
			<div class="form-group">
				<label for="f62">Date of issue</label>
				<input type="text" name="f62" id="f62" class="form-control">
				<span class="help-block">dd/mm/yy</span>
			</div>
			<div class="form-group">
				<label for="f63">Expires on</label>
				<input type="text" name="f63" id="f63" class="form-control">
				<span class="help-block">dd/mm/yy</span>
			</div>
			<div class="form-group">
				<label for="f7">7. Purpose of visit</label>
				<input type="text" name="f7" id="f7" class="form-control">
				</div>
			<div class="form-group">
				<label for="f8">8. Category and type of visa</label>
				<input type="text" name="f8" id="f8" class="form-control">
			</div>
			<div class="form-group">
				<label for="f9">9. Number of entries</label>
				<div class="multicheckbox">
					<label><input type="radio" name="f9" value="Single entry">Single entry</label>
					<label><input type="radio" name="f9" value="Double entry">Double entry</label>
					<label><input type="radio" name="f9" value="Multiple entry">Multiple entry</label>
				</div>
			</div>
			<div class="form-group">
				<label for="f10">10. Date of entry into Russia</label>
				<input type="text" name="f10" id="f10" class="form-control">
				<span class="help-block">dd/mm/yy</span>
			</div>
			<div class="form-group">
				<label for="f11">11. Date of exit from Russia</label>
				<input type="text" name="f11" id="f11" class="form-control">
				<span class="help-block">dd/mm/yy</span>
			</div>
			<div class="form-group">
				<label for="f121">12. How many times have you been to Russia?</label>
				<input type="text" name="f121" id="f121" class="form-control">
			</div>
	
			<div class="form-group">
				<label>Date of last trip to Russia:</label><br>
				<label for="f122">from</label>
				<input type="text" name="f122" id="f122" class="form-control">
				<span class="help-block">dd/mm/yy</span>
			</div>
			<div class="form-group">
				<label for="f123">till</label>
				<input type="text" name="f123" id="f123" class="form-control">
				<span class="help-block">dd/mm/yy</span>
			</div>
			<div class="form-group">
				<label for="f13">13. Name of host organisation you intend to visit?</label>
				<input type="text" name="f13" id="f13" class="form-control">
				<span class="help-block">
					for tourists – name and reference number of host travel company, 
					for business visas – name of host organisation and destination city, 
					for private visas - full name and address of host
				</span>
			</div>
			<div class="form-group">
				<label for="f14">14. Route of journey</label>
				<textarea name="f14" id="f14" rows="2" class="form-control" cols="80"></textarea>
				<span class="help-block">points of destination</span>
			</div>
			<div class="form-group">
				<label for="f151">15. Do you have health insurance that is valid in Russia?</label>
				<div class="multicheckbox">
					<label><input type="radio" name="f151" value="Yes">Yes</label>
					<label><input type="radio" name="f151" value="No">No</label>
				</div>
			</div>
			<div class="form-group">
				<label for="f152">Provide details?</label>
				<input type="text" name="f152" id="f152" class="form-control">
			</div>
			<div class="form-group">
				<label for="f161">
					16. Children under 16 years and other relatives written 
					in your passport and travelling with you:
				</label>
				<div class="multicheckbox">
					<label><input type="radio" name="f161" value="No">No</label>
					<label><input type="radio" name="f161" value="Yes">Yes</label>
				</div>
			</div>
			<div class="form-group">
				<label for="f162">Surname, first name, date of birth (dd/mm/yy), your home address</label>
				<textarea name="f162" id="f162" rows="5" class="form-control" cols="80"></textarea>
			</div>
			<div class="form-group">
				<label for="f17">17. Other names used in the past</label>
				<input type="text" name="f17" id="f17" class="form-control">
				<span class="help-block">maiden, religious, etc.</span>
			</div>
			<div class="form-group">
				<label for="f18">18. Your permanent address, telephone, fax, email</label>
				<textarea name="f18" id="f18" rows="2" class="form-control" cols="80"></textarea>
			</div>
			<div class="form-group">
				<label for="f19">19. Your place of birth</label>
				<input type="text" name="f19" id="f19" class="form-control">
				<span class="help-block">
					if you were born in Russia, specify when and 
					which country you have immigrated to
				</span>
			</div>
			<div class="form-group">
				<label for="f20">20. Name of employer, address, tel, fax, email</label>
				<input type="text" name="f20" id="f20" class="form-control">
				<span class="help-block">name of employer, address, tel, fax, email</span>
			</div>
			<div class="form-group">
				<label for="f21">21. Do you currently have relatives in Russia?</label>
				<input type="text" name="f21" id="f21" class="form-control">
				<span class="help-block">
					please indicate their full names, relation degree, dates of birth, address
				</span>
			</div>
			
		</form>
		<div class="text-center">
			<a href="#" class="form-reset"><?= L('my-addvisa-reset') ?></a><br>
			<?php if($this->isTest()): ?>
				<a href="#" class="form-test text-muted small">
					[заполнить тестовыми данными]
				</a>
			<?php endif ?>
		</div>
		<div class="row step-nav">
			<div class="col-md-2 text-left">
				<button class="btn-default btn step-prev">
					<i class="fas fa-long-arrow-alt-left"></i>
					<?= L('my-addvisa-btnback') ?>
				</button>
			</div>
			<div class="col-md-8">
				<div class="validation-error text-danger text-center">
				<?= L('my-addvisa-errors') ?>
				</div>
			</div>
			<div class="col-md-2 text-right">
				<button class="btn-primary btn step-next">
					<?= L('my-addvisa-btnnext') ?> 
					<i class="fas fa-long-arrow-alt-right"></i>
				</button>
			</div>	
		</div>
	</div>

	<div class="step step-submit">
		<h3><?= L('my-addvisa-header3') ?></h3>
		<p><?= L('my-addvisa-text3') ?>

		<div class="visa-list"></div>

		<div class="panel panel-default">
			<div class="panel-heading"><?= L('my-addvisa-terms-header') ?></div>
			<div class="panel-body terms"></div>
		</div>


		<div class="row step-nav">
			<div class="col-md-2 text-left">
				<button class="btn-default btn step-prev">
					<i class="fas fa-long-arrow-alt-left"></i>
					<?= L('my-addvisa-btnback') ?>
				</button>
			</div>
			<div class="col-md-8"></div>
			<div class="col-md-2 text-right">
				<button class="btn-primary btn step-next">
					<?= L('my-addvisa-btnsubmit') ?> 
					<i class="fas fa-long-arrow-alt-right"></i>
				</button>
			</div>	
		</div>

		<div style="display: none">
			<?= $this->render('my/visa_view.tpl'); ?>
		</div>
	</div>
</div>


<?php






?><style> 


h3{
	font-weight: normal;
	font-size: 24px;

}
.step-nav{
	margin-top: 20px; 
}


.step-country .terms, 
.step-country .form-group-count{
	display: none;
}




.country-form{ 
	margin-bottom: 50px; 
	padding-bottom: 20px; 
	border-bottom: 1px solid #000099;

}

.step-visa .validation-error{display: none}

.visa-form{
}

.visa-form .form-group{
	margin-bottom: 5px;
}
.visa-form .help-block{
	line-height: 15px;
	margin: 5px 0 0;
}

.visa-form .multicheckbox label+label{
	margin-left: 20px; 
}
.visa-form .multicheckbox input{
	margin-right: 5px; 
}
.visa-form .has-error .multicheckbox label{
    color: #a94442;
}
.visa-form .has-error .help-block{
	color: #777;
}

.step-submit .panel-group a{
	text-decoration: none!important;	
}

</style><?php


