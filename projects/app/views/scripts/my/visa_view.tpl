<?php
/*
https://www.kdmid.ru/content/cnslfunk_doc/%D0%B2%D0%B8%D0%B7%D1%8B/LAT_form_A4.pdf
*/
?>
<div class="panel panel-default visa-template">
	
	<div class="panel-heading">
			<?= L('my-addvisa-text2') ?> № <span class="visa-number"></span>, 
			<?= L('my-addvisa-country') ?>: <span class="visa-country"></span>
	</div>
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
<style> 
.visa-template .value{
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
</style>