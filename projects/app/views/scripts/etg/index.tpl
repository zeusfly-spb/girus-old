<?php 
$this->headScript()->appendFile('/js/etg.js?t='.time());
$this->headScript()->appendFile('/js/etg_form.js?t='.time());
$this->headLink()->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
$this->headScript()->appendFile('/js/moment-with-locales.min.js', 'text/javascript');
$this->headScript()->appendFile('/js/bootstrap-datetimepicker.min.js', 'text/javascript');
?>

<h1>Отели</h1>

<div class="etg-form clearfix">
	<div class="target">
		<div class="key">Направление</div>
		<input type="text" class="value"  autocomplete="off"
			placeholder="Город, отель или аэропорт" 
		>
		<div class="suggests">
			<div class="regions">
				<div class="title">Регионы:</div>
				<ul></ul>
			</div>
			<div class="hotels">
				<div class="title">Отели:</div>
				<ul></ul>
			</div>
		</div>
	</div>
	<div class="checkin">
		<div class="key">Заезд</div>
		<input type="text" class="value" name="checkin" autocomplete="off">
	</div>
	<div class="checkout">
		<div class="key">Выезд</div>
		<input type="text" class="value" name="checkout" autocomplete="off">
	</div>
	<div class="guests">
		<div class="key"></div>
		<button class="value"></button>
		<div class="gdialog">
			<div class="rooms clearfix"></div>
			<div class="ready">
				<a class="btn btn-default addroom">+ номер</a>		
				<a class="btn btn-primary roomsready">Готово</a>		
			</div>

		</div>		
	</div>
	<div class="submit">
		<div class="key">&nbsp;</div>
		<a class="btn btn-primary search">Поиск</a>
	</div>
	
</div>

<div class="etg-content">
	<div class="message" style="display: none">
		<div class="text"></div>
		<img src="/img/progress.gif">
	</div>
	<div class="pages">
		<div class="init">
			<p>Выберите направление, даты заезда и выезда, количество номеров и гостей
		</div>
		<div class="result">
			<div class="title"></div>
			<div class="count"></div>
			<div class="list"></div>
			<div class="text-center">
				<a class="btn btn-primary next-hotels" href="#">Показать ещё</a>
			</div>
		</div>
		<div class="page">
			<div class="back"><a href="#">Вернуться к результатам поиска</a></div>
			<div class="content"></div>
		</div>
		<div class="booking">
			<div class="back"><a href="#">Вернуться на страницу отеля</a></div>
			<div class="content"></div>
		</div>
		<div class="complete">
			<div class="content"></div>
		</div>
		
	</div>
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/xregexp/3.2.0/xregexp-all.min.js"></script>
<style>
.etg-form{
	margin-bottom: 30px;
}

.etg-form input::placeholder {
	Qcolor:red;
	font-weight: 400;
}

.etg-form > div{
	float: left;
	width:16%;
	padding: 5px;
	position: relative;
}
.etg-form > div+div{
	border-left: 1px solid #ddd
}
.etg-form > div.target{	width:33%;}
.etg-form > div.submit{ border: none;}


.etg-form .key{
	font-size: 90%;
	padding: 5px 5px 0 5px;
}
.etg-form .value{
	display: block;
	width: 100%;
	border: none;
	background: transparent;
	text-align: left;
	padding: 5px;
	font-weight: bold;
	cursor: pointer;
}

.etg-form .submit a{
	display: block;
}


.suggests{
	display: none;
	position: absolute;
	left: 0; 
	background: #fff;
	border: 1px solid #eee;
	box-shadow: 0px 4px 12px rgba(0,0,0,.4);
    border-radius: 8px;
    margin-top: 4px;
    min-width: 350px;
    z-index: 1000;
}
.suggests .title{
	font-size: 85%;
	padding: 5px 10px 1px;
} 
.suggests ul{
	list-style: none;
	padding: 0;
}
.suggests li{
	padding: 1px 15px;
	cursor:pointer;
}
.suggests li:hover{
    background: #ddd;
}


.gdialog{
	display: none;
	position: absolute;
	left: 0; 
	background: #fff;
	border: 1px solid #eee;
	box-shadow: 0px 4px 12px rgba(0,0,0,.4);
    border-radius: 8px;
    margin-top: 4px;
    min-width: 350px;
    z-index: 1000;

}
.gdialog .rooms{
	 padding: 10px;
}
.gdialog .ready{
	border-top: 1px solid #ddd;
	padding: 10px;	
}
.room{
	margin-bottom: 10px;
}
.room .left{
	float: left;
	width: 30%;
}

.room .right{
	float: left;
	width: 70%;
}
.room .right .c2{
	float: left;
	width:50%;
	padding: 2px;
}

.spinner{
	position: relative;
	border: 1px solid #ddd;
	border-radius: 5px;
	text-align: center;
}
.spinner .inc, .spinner .dec{
	position: absolute;
	top:0;bottom: 0;
	width: 30px;
	background: #eee; 
	cursor: pointer;
	user-select: none;
}
.spinner .dec{left: 0;}
.spinner .inc{right: 0;}

/*****************************/

.etg-content{
	position: relative;
}

.message{
	text-align: center;
	position: absolute;
	top: -30px;  left: 0; right: 0; bottom: 0;
	background: rgba(255,255,255,0.9);
	Qbackground: rgba(0,0,0,0.5);
	z-index: 1000;
	display: none;
}

.pages > div{
	display: none;
}

.result{
	margin-bottom: 30px;
}

.result .next-hotels{
	display: none;
}
.result .title{
	font-size: 20px;
	font-weight: bold;
	margin:  20px 0 10px;
	text-align: center;
}
.result .count{
	text-align: center;
	margin-bottom: 10px;
}
.result .hotel{
	background: #F2F2F2;
    border-radius: 8px;
    padding: 30px 30px 15px;
    margin-bottom: 30px;
}





.result  .gallery{
	float: left;
}
.result  .hotel_info{
	margin-left: 300px;
}
.result .hotel_name{
	display: block;
	font-size: 20px;
	font-weight: bold;
	text-decoration: none!important;
}
.result .rate{
	margin: 10px 0;
 	border-top: 1px solid #ddd;
 	border-bottom: 1px solid #ddd;
}
.result .room_name{
	font-weight: bold
}
.result .options{
	font-size:14px; 
	line-height: 16px;
}
.result .price{
	font-weight: bold
}
.pages .gallery{
	width:  240px;
	height: 240px;
	position: relative;
}

.gallery .controls{
	position: absolute;
	bottom: 15px;
	left: 0;
	right: 0;
	text-align: center;	
	color: #fff;
	text-shadow: 1px 1px 2px #000;
}
.gallery .controls a{
	width: 50px;
	display: inline-block;
	text-decoration: none!important;
	color: #fff;
	opacity: 0.7;
	font-size: 18px;
}
.gallery .controls a:hover{
	opacity: 1;
}




.slider{
	height: 240px;
	position: relative;
}
.slider .scroll{
	height: 240px;
	width: 100%;
	overflow: hidden;	
	Qborder: 1px solid green;
}
.slider .view{
	height: 240px;
}


.slider .controls{
	position: absolute;
	top: 110px;
	left: 0;
	right: 0;
	text-align: center;	
	color: #fff;
	text-shadow: 1px 1px 2px #000;
	Qborder: 1px solid red;
}
.slider .controls a{
	width: 50px;
	display: block;
	position: absolute;
	text-decoration: none!important;
	color: #fff;
	opacity: 0.7;
	font-size: 18px;
}
.slider .controls a:hover{
	opacity: 1;
}
.slider .controls .prev{
	left: 0px;
}
.slider .controls .next{
	right: 0px;
}





.page .back{
	text-align: center;
	margin-bottom: 10px;
}


.page .hotel_name{
	font-size: 20px;
	font-weight: bold;
}
.page .gallery{
	width:  240px;
	height: 240px;
	margin: 30px 0;
}


.page .rate{
	margin: 10px 0;
 	border-top: 1px solid #ddd;
}
.page .rates{
 	border-bottom: 1px solid #ddd;
}

.page .norates{
	color: #be0000;
	font-weight: bold;
	margin-top: 10px;
	padding-top: 10px;
	border-top: 1px solid #ddd;
}

.page .room_name{
	
	font-weight: bold;
	margin: 10px 0;
}
.page .room_opt{
	font-size:14px; 
	line-height: 16px;
}
.page .price{
	font-weight: bold
}
.page .hotel_desc, 
.page .hotel_amenity,
.page .hotel_policy
{
	margin: 30px 0;
}
.page  .title{
	font-size: 20px;
	font-weight: bold;
	margin-bottom: 10px; 
}
.subtitle{	
	font-weight: bold;
	margin: 5px 0;
}
.page .columns{
	column-width: 210px;
    column-gap: 20px;
    column-count: 3;
}
.page .columns ul{
	padding-left: 20px; 
}

.popover-title{
	white-space: nowrap;
}
.popover-content{
	white-space: pre-line;
}

.has-popover{
	cursor: pointer;
	color: #337ab7;
}
.has-popover:hover{
	text-decoration: underline;
}



.booking{

}
.booking .back{
	margin: 30px 0;
	text-align: center;
}
.booking h1{
	text-align: center;	
}

.booking .hotel_name,
.booking .room_name{
	font-weight: 700;
}


.etg-booking-form{
	max-width: 500px;
	margin:  10px auto;
}

.etg-booking-form .part{
	margin: 20px 0 5px;
	font-weight: 700;
}

.etg-booking-form .submit{
	text-align: center;
	margin-top: 15px;

}
.card-date{
	float: left;
	width: 60%;
}
.card-cvc{
	float: right;
	width: 30%;
}
.card-date .form-control{
	display: block;
	float: left;
	width: 45%; 
}
.card-date span{
	display: block;
	float: left;
	width: 10%; 
	text-align: center;
	padding-top: 6px;
}



.guest-room{
	border-top: 1px solid #ddd;
}
.guest-man{
	margin-top: 10px;
}

</style>