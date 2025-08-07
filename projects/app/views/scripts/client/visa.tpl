<?php
echo $this->myMenu(UserModel::CLIENT, 'my');

$this->headLink()->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
$hs = $this->headScript();
$hs->appendFile('/js/moment-with-locales.min.js', 'text/javascript');
$hs->appendFile('/js/bootstrap-datetimepicker.min.js', 'text/javascript');
$hs->appendFile('/js/visa.js');






$countries = '<option value="">оформление визы не требуется';
foreach ($this->country as $l)
	$countries .= '<option value="'.$l->id.'" data-visa="'.$l->visa.'">'.$l->name;

?>
<div class="visa-order">
	<form method="post" class="submit" style="display: none">
		<input type="hidden" name="data">
	</form>
	<div class="step step-country"  style="display: none">
		<h3>Оформление визы.</h3>
		<p>Для каждого участника поездки, которому необходимо оформить визу, укажите его страну гражданства:

		<div class="form-country form-horizontal"><?php
			for($i = 1; $i <= $this->order->qty; $i++){
				?><div class="form-group">
					<label for="c<?= $i ?>" class="col-sm-2"><?= $i ?> участник:</label>
					<div class="col-sm-10">
						<select name="c<?= $i ?>" id="c<?= $i ?>" class="form-control">
							<?= $countries ?>
						</select>
					</div>
				</div><?php
			}
		?><div class="form-group form-group-count">
				<label class="col-sm-2">Всего виз:</label>
				<div class="col-sm-10">
					<p class="form-control-static value"></p>
				</div>
			</div>

		</div>
		<div class="terms panel panel-default">
			<div class="panel-heading">Условия оказания услуги</div>
			<div class="panel-body">
				<div class="terms-white">
					Вам необходимо будет оплатить тур целиком (100% стоимости) 
					или внести предоплату по 20€ с человека.
					При полной оплате тура услуга визовой поддержки будет бесплатна.
					В случае аннулирования заказа с оплаченной стоимости 
					будет удержан штраф в размере 20€ с человека.
					По курсу ЦБРФ 20€ = <?= $this->eur20 ?>₽.

				</div>
				<div class="terms-black">
					Вам необходимо будет оплатить тур целиком (100% стоимости).
					В случае аннулирования заказа будет удержан штраф в размере 100% от стоимости заказа.
				</div>
			</div>
			<div class="panel-footer text-center">
				<label><input type="checkbox" class="agree"> Подтверждаю согласие с условиями</label>
			</div>
		</div>
		<div class="row step-nav">
			<div class="col-md-2 text-left">
				<button class="btn-default btn step-prev">
					<i class="fas fa-long-arrow-alt-left"></i>
					Вернуться
				</button>
			</div>
			<div class="col-md-8">
			</div>
			<div class="col-md-2 text-right">
				<button class="btn-primary btn step-next">
					Продолжить 
					<i class="fas fa-long-arrow-alt-right"></i>
				</button>
			</div>	
		</div>
	</div>
	<div class="step step-visa"  style="display: none">
		<h3>Оформление визы. Заполнение анкеты <span class="visa-progress"></span></h3>
		<p>Заполните анкету № <span class="visa-number"></span>, гражданство: <span class="visa-country"></span>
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
			<a href="#" class="form-reset">Очистить форму</a><br>
			<a href="#" class="form-test text-muted small">[заполнить тестовыми данными]</a>
		</div>
		<div class="row step-nav">
			<div class="col-md-2 text-left">
				<button class="btn-default btn step-prev">
					<i class="fas fa-long-arrow-alt-left"></i>
					Вернуться
				</button>
			</div>
			<div class="col-md-8">
				<div class="validation-error text-danger text-center">Форма заполнена с ошибками!</div>
			</div>
			<div class="col-md-2 text-right">
				<button class="btn-primary btn step-next">
					Продолжить 
					<i class="fas fa-long-arrow-alt-right"></i>
				</button>
			</div>	
		</div>
	</div>

	<div class="step step-submit"  style="display: none">
		<h3>Оформление визы. Подтверждение заявки</h3>
		<p>Пожалуйста, проверьте и подтвердите заявку на оформление виз.

		<div class="visa-list"></div>

		<div class="panel panel-default">
			<div class="panel-heading">Условия оказания услуги</div>
			<div class="panel-body terms"></div>
		</div>


		<div class="row step-nav">
			<div class="col-md-2 text-left">
				<button class="btn-default btn step-prev">
					<i class="fas fa-long-arrow-alt-left"></i>
					Вернуться
				</button>
			</div>
			<div class="col-md-8"></div>
			<div class="col-md-2 text-right">
				<button class="btn-primary btn step-next">
					Подтвердить 
					<i class="fas fa-long-arrow-alt-right"></i>
				</button>
			</div>	
		</div>

		<div class="template" style="display: none">
			<div class="panel panel-default">
				<div class="panel-heading"></div>
				<div class="panel-body">
					<div class="group">
						1. Nationality: <span class="value vf1"></span>
					</div>
					<div class="group">
						2. Surname:<span class="value vf2"></span>
					</div>
					<div class="group">
						3. First name, other names, patronymic names :
						<span class="value vf3"></span>
					</div>
					<div class="group">
						4. Date of birth: <span class="value vf4"></span>
					</div>
					<div class="group">
						5. Sex: <span class="value vf5"></span>
					</div>
					<div class="group">
						6. Passport 
							No: <span class="vf61"></span>, 
							Date of issue <span class="value vf62"></span>,
							Expires on <span class="value vf63"></span>
					</div>
					<div class="group">
						7. Purpose of visit: <span class="value vf7"></span>
					</div>
					<div class="group">
						8. Category and type of visa: <span class="value vf8"></span>
					</div>
					<div class="group">
						9. Number of entries: <span class="value vf9"></span>
					</div>
					<div class="group">
						10. Date of entry into Russia: <span class="value vf10"></span>
					</div>
					<div class="group">
						11. Date of exit from Russia: <span class="value vf11"></span>
					</div>
					<div class="group">
						12. How many times have you been to Russia:
						<span class="value vf121"></span>.
						Date of last trip to Russia: 
						from <span class="value vf122"></span>
						till <span class="value vf123"></span>
					</div>
					<div class="group">
						13. Name of host organisation you intend to visit: <span class="value vf13"></span>
					</div>
					<div class="group">
						14. Route of journey: <span class="value vf14"></span>
					</div>
					<div class="group">
						15. Do you have health insurance that is valid in Russia?
						<span class="value vf151"></span>
						<span class="value vf152"></span>	
					</div>
					<div class="group">
						16. Children under 16 years and other relatives 
						written in your passport and travelling with you: <span class="value vf161"></span>

					</div>
					<div class="group">
						Surname, first name, date of birth, your home address: 
						<span class="value vf162"></span>
					</div>
					<div class="group">
						17. Other names used in the past: <span class="value vf17"></span>
					</div>
					<div class="group">
						18. Your permanent address, telephone, fax, email: <span class="value vf18"></span>
					</div>
					<div class="group">
						19. Your place of birth: <span class="value vf19"></span>
					</div>
					<div class="group">
						20. Name of employer, address, tel, fax, email: <span class="value vf20"></span>
					</div>
				</div>
			
			</div>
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
.step-submit .value{
	display: inline-block;
	font-family: Menlo,Monaco,Consolas,"Courier New", monospace;
	margin: 0 5px;
	white-space: pre-line;
	

	padding: 0px 4px;
	border-radius: 4px;
    font-size: 90%;
    color: #31708f;
    background-color: #fcf8e3;
    
}
</style><?php


/*
https://www.kdmid.ru/content/cnslfunk_doc/%D0%B2%D0%B8%D0%B7%D1%8B/LAT_form_A4.pdf

Визовую поддержку оказывает один (единственный в системе) специальный поставщик.
Заказать визовую поддержку можно только вместе с бронированием тура с проживанием
(или при заказе только гостинницы-отеля).  Отдельно эта услуга не оказывается.
Для туров стоимостью менее 20 евро услуга недоступна.


После бронирования тура, в личном кабинете в заказе тура появляется кнопка заказа визовой поддержки.
При нажатии на кнопку открывается форма заказа визовой поддержки.

В форме для каждого человека (по количеству людей в заказе тура) показан выпадающий список.
В этом списке можно либо выбрать страну гражданства, либо оставить вариант "визовая поддержка не требуется".

Пользователь решает, для скольких человек потребуется визовая поддержка, и указывает для них страну гражданства. 

После нажатия на кнопку "Далее" отображаются условия оформления визы - они зависят от выбранных на предыдущем шаге стран.
	Если все страны не из черного списка, в условиях написано, что нужно будет оплатить тур целиком или внести предоплату по 20 евро с человека, а также описаны условия аннулирования (удержание 20 евро с человека).
	Если хотя бы одна выбранная страна - из черного списка, в условиях доступна только полная предоплата тура и написано про штраф за аннулирование 100%.
	В обеих случаях условия будут распространяться на весь заказ в совокупности, включая и тур и визовую поддержку.
Пользователь должен подтвердить согласие с этими условиям нажатием на кнопку "Согласен".

Тогда ему отображается форма с анкетами - по количеству человек, для которых он заказывает визу. 

После заполнения всех анкет он должен внести оплату, после чего анкеты поступают поставщику на обработку.
Оплата (и возможное последующее аннулирование) будет производиться в соответствии с условиями, с которыми согласился выше пользователь. 
Если хотя бы одна страна гражданства из черного списка, то возможна только полная предоплата тура, и штраф за аннулирование 100%. Если все не из черного списка, то можно внести или полную оплату, или по 20 евро с человека, а в случае аннулирования за визовую поддержку удерживается только по 20 евро с человека.



1. Кнопка
2. Форма  - по количеству человек
3. Попап с условиями и предупреждением
4. Последовательтно все формы 
5. сохранить и перейти к оплате


Наверное лучше все на JS, чтоб сервер не мучать.








*/