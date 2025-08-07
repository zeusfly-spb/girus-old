<?php
$this->headLink()->appendStylesheet("/css/service-page.css".'?t='.time());
$this->headScript()->appendFile('/js/service-gallery.js?t='.time());

$t = $this->srv;
$type  = $t->type;
# язык, на котором доступен тур
# в текущей языковой версии сайта
# (язык тура может не совпадать с сайтом)
$showLang = $t->showLang;
$lang = mb_strtolower($showLang->code);

function fl($obj, $field = 'name'){
	global $lang;
	return LF($obj, $field, $lang);
}

$isTrip = ServiceModel::isTrip($type);
$isTour = ServiceModel::isTour($type);
$isExcursion = ServiceModel::isExcursion($type);

// список параметров
$params = [];
if($isTrip){
	$params['town'] = fl($t->_town);
	$params['target'] = fl($t->_target);
	if(! empty($t->_duration))
		$params['time'] = $t->_duration;
	if($isExcursion)
		$params['food'] = $t->_food->code;
}else{
	$params['town'] = fl($t->_town);

}

#$langs = [];
#foreach ($t->_langs as $l) $langs[] = $l->code;
#$params['lang'] = implode(', ', $langs);

// иконки параметров
$icons = [
	'town'=>'/img/i/aero.svg',
	'target'=>'/img/i/geo.svg',
	'time'=>'/img/i/time.svg',
	'hotel'=>'/img/i/hotel.svg',
	'food'=>'/img/i/coffe.svg',
	#'lang'=>'/img/i/talk.svg',
];

// шапка
$this->placeholder('top')->captureStart();
?><div class="tour-cover has-columns">
	<!--<div class="tour-cover-rating">
		<div class="rating"><?= $t->rating ?></div>
	</div>-->
	<h1><?= $isTrip? fl($t->_target) : ServiceModel::getTypeName($type) ?></h1><?php
	$target = $isTrip ? fl($t->_target) : ServiceModel::getTypeName($type);

	if($t?->_name->ru !== $target and !empty($t?->_name->ru))
	{ ?>
	<div class="tour-cover-subtitle"><?= $t->_name->ru ?></div>
	<?php
	}
	if($isTour){
		?><div class="tour-cover-duration"><?= $t->_duration ?></div><?php
	}
	$isOutOfStock = $this->srv->isOutOfStock;
?><div class="tour-cover-price-wrapper">
		<div class="tour-cover-price"><?= $isOutOfStock ? L('orderform-outofstock') : '' ?></div>
	</div>
	<div class="aside">
		<?php
			echo $this->render('index/booking-form.tpl');
		//echo $this->render('index/order-form.tpl');
		?>
	</div>
</div><?php
if($isTrip){
	?><style>
		.cover{
			background:
				linear-gradient(0deg, rgba(51,51,51,0.5), rgba(51,51,51,0.5)),
				url(<?= $t->_img ?>);
			background-size: cover;
		    background-position: center;
		    background-repeat: no-repeat;
		}

	.breadcrumbs a.not-link{
		text-decoration: none;
		cursor: default;
	}
	</style><?php
}
$this->placeholder('top')->captureEnd();

// справа  форма заказа, слева описание услуги
?><div class="order-call-plate" data-ym-target="order-call-plate">
	<a href="javascript:void(0)" data-toggle="modal" data-target="#help-modal" onclick="openHelpModal()">
		<?= L('layout-modal-callrequest') ?>
	</a>
</div>
<div class="tour clearfix has-columns">
	<div class="breadcrumbs-wrapper hidden-xs hidden-sm hidden-md">
		<div class="breadcrumbs">
			<ul>
				<li>
					<a href="/ru">Главная</a>
				</li>
				<li>
					<?php if($t->type != 'excursion'){ ?>
					<a href="/ru/tour">Туры</a>
					<?php }  else { ?>
					<a href="/ru/excursion">Экскурсии</a>
					<?php } ?>
				</li>
				<li>
					<a class="not-link"><?= $t->_name->ru ?></a>
				</li>
				<li>
					<a class="not-link active">Бронирование</a>
				</li>
			</ul>
		</div>
		<!--<div class="share">
			<div><?= L('tour-share') ?>:</div>
			<div class="icons">
				<a class="fb" href="http://facebook.com/getinrussia.ru" target="_blank"></a>
				<a class="vk" href="https://vk.com/getinrussia" target="_blank"></a>
				<a class="inst" href="http://instagram.com/getinrussia.ru" target="_blank"></a>
			</div>
		</div>-->
	</div>
	<div class="help-link_wrapper hidden-lg">
		<a class="help-link" href="javascript:void(0)" data-toggle="modal" data-target="#help-modal" onclick="openHelpModal()" >
			<?= L('orderform-needhelpintoursearch') ?>
		</a>
	</div>
	<div class="main">
		<div class="tour-main-info">
			<!--<div class="tour-rate">
				<div>7,8</div>
			</div>-->
			<div class="tour-info-headers">
				<h3><?= $isTrip? fl($t->_target) : ServiceModel::getTypeName($type) ?></h3>
				<h5><?=  L($type.'-info') ?></h5>
			</div>
		</div>
		<div class="anchors hidden-xs">
			<a href="#photo">Фото</a>
			<a href="#description">Описание</a>
			<a href="#program">
				<?php if($t->type != 'excursion'){ ?>
				Программа тура
				<?php } else { ?>
				Программа экскурсии
				<?php } ?>
			</a>
			<?php if($t->type != 'excursion'){ ?>
			<a href="#accommodation">Проживание</a>
			<?php } ?>
			<a href="#what-to-see">Что посмотреть</a>
		</div>
		<input type="hidden" id="coverImage" value="<?= $t->_img ?>">
		<?php
		if(! empty($t->_gallery)){
			?><div class="gallery" id="photo" data-gallery=""><?php
			foreach ($t->_gallery as $g)
				echo '<img src="'.$g->_img.'" >';
			?></div><?php
		}
		//echo "<hr>";print_r($t->_info); echo "<hr>";die();
		?><div class="tour-info cms" id="description"><?= fl($t, 'info') ?>
			<!--<div class="included" onclick="expandIncluded()">
				<div class="title-line">
					<div class="title-icon"></div>
					<div class="title">Входит в стоимость тура</div>
				</div>
				<div class="text">Tранспортное  обслуживание:
					Маршрут Санкт-Петербург - Карелия - Санкт-Петербург
					Проживание:
					Отель «Карелия»*** (г. Кондопога, пл. Ленина 5) - 1 сутки
					Питание:
					Завтрак - шведский стол, обед - шведский стол, чаепитие с калитками.
					Экскурсии:
					Водопад Кивач, центр по производству шунгита, горный парк «РУСКЕАЛА» (входной билет), обзорная по городу Петрозаводску, музей авангардных скульптур на Онежской набережной, посещение питомника ездовых собак, фото-сессия с хаски.
					Анимационные программы:
					2 национальных мастер-класса «КАЛИТКА», "ОБЕРЕГ".
					+ Услуги гида на территории Республики Карелия.</div>
			</div>
			<div class="not-included" onclick="expandNotIncluded()">
				<div class="title-line">
					<div class="title-icon"></div>
					<div class="title">За дополнительную плату</div>
				</div>
				<div class="text">Питание:
					Обеды и ужины от 270 руб.чел.
					Варианты экскурсий в 1 день тура (БРОНИРУЮТСЯ ПРИ ПОКУПКЕ ТУРА):
					* ВАРИАНТ № 1.  Водная экскурсия на остров Кижи.
					Стоимость водного трансфера до острова Кижи: взрослый - 3 200 руб.чел., ребенок до 12 лет (включительно) - 2 500 руб.чел.
					Дополнительно в Карелии оплачивается входная плата и экскурсионное обслуживание на острове: взрослый - 600 руб.чел., пенсионер/студент/ребенок - 300 руб.чел.
					* ВАРИАНТ № 2. Безопасный сплав на рафтах по реке Шуя + пикник + дегустация национальных напитков для взрослых и морс для детей или просто пикник и отдых на реке.
					Стоимость, включая пикник с дегустацией алкоголя для взрослых и морс для детей:
					1700 рублей. Стоимость пикника с дегустацией: 1300 руб.чел.
					Варианты экскурсий во 2 день тура (БРОНИРУЮТСЯ ПРИ ПОКУПКЕ ТУРА):
					* ВАРИАНТ № 1. Экскурсия «Легендарный Северный Афон» (остров Валаам).
					Стоимость: 3 150  руб.чел, ребенок до 12 лет включительно - 1 600 руб.чел
					(Необходимые  обязательные документы - копия свидетельства о рождении).
					* ВАРИАНТ № 2. Экскурсия "А зори здесь тихие... ".
					Стоимость: взрослый - 1 500 руб.чел., ребенок - 1 350 руб.чел.
					Начало / окончание маршрута: 00:15/ 02:00 (ночь со 2 дня на 3 день) - город Санкт-Петербург (ст.метро Ломоносовская, напротив бывшего ТЦ «Спутник»).
				</div>
			</div>
			<div class="important" onclick="expandImportant()">
				<div class="title-line">
					<div class="title-icon"></div>
					<div class="title">Важно!</div>
				</div>
				<div class="text">Внимание! Забронировать тур с поездкой на Кижи возможно только с момента открытия навигации - 15.05.2021. До этой даты осуществить поездку на Кижи невозможно.
					Услуги под знаком * приобретаются в туре за дополнительную оплату. Варианты экскурсий в туре бронируются вместе с покупкой тура. Оплата доп. питания на всех маршрутах в Карелии производится администратору отеля проживания (г.Кондопога)
					Компания оставляет за собой право вносить изменения в экскурсионную программу в зависимости от объективных обстоятельств с сохранением объема и качества предоставляемых услуг.
					Время в пути, продолжительность экскурсий, выезд на экскурсии  и прибытие в города по маршруту являются ориентировочными и зависят от многих факторов, на которые компания не может влиять (Эпидобстановка в регионе, пробки и аварийные ситуации на дорогах, ухудшение погодных условий, проведение ремонтных работ по трассе следования и т.п.; изменения графика движения водных перевозок. ПОЭТОМУ рекомендуем брать билеты на ж/д поезда, самолеты далее по пути вашего следования не ранее чем ЧЕРЕЗ 3 ЧАСА после времени, указанного в программе тура)
					Водные трансферы на острова осуществляются: Кижи - скоростные крытые катера из г. Кондопога по Онежскому озеру, Валаам - метеоры из г.Сортавала по Ладожскому озеру.
					При выезде в Карелию желательно иметь: дождевик, удобную обувь, крем от комаров и солнечных ожогов, надувную подушечку для отдыха в автобусе,  таблетки от укачивания.
					При плохой погоде (высота волны более 1,5 метра) водные экскурсии могут быть отменены или перенесены на следующий день. При отмене - возврат денежных средств осуществляется в полном объеме. Способ возврата аналогичен оплате.
					Паспортные данные туристов и мобильные телефоны! В связи с ужесточением контроля перевозки пассажиров, необходимо бронировать туры с полными данными туристов.  (ФИО; серия и номер паспорта; дата рождения; если турист иностранец, в примечании необходимо прописать гражданство).Мобильный телефон туристов для связи указывать в определенной графе при бронировании тура.
					Согласно Постановлению Правительства РФ от 18.11.2020 №1853 "Об утверждении Правил предоставления гостиничных услуг в Российской Федерации", которое вступило в силу с 1 января 2021 г. заселение в гостиницу несовершеннолетних граждан, не достигших 18-летнего возраста, в сопровождении лиц, не являющихся законными представителями ребенка, осуществляется при предъявлении нотариально заверенного согласия от одного из законных представителей ребенка (родителя, усыновителя, опекуна).
				</div>
			</div>-->
		</div><?php
		// программа
		if(! empty($t->_program)){
		?><h2 id="program"><?= L($type.'-program') ?></h2>
		<div class="program" ><?php
			//echo $t->program; die();
			if(is_array($t->_program))
			foreach ($t->_program as $p){
			$title = empty($p->title->$lang) ? '' : $p->title->$lang;
			$text = empty($p->text->$lang) ? '' : $p->text->$lang;
			$img = empty($p->_img) ? '' : $p->_img;

			?><div class="program-day clearfix">
				<div class="program-border">
					<div class="big-grey-dot">
						<div class="small-white-dot"></div>
					</div>
					<div class="dotted-border"></div>
				</div>
				<div class="program-info" onclick="expandProgram()">
					<div class="title"><?= $title ?></div>
					<div class="text cms"><?= $text ?></div>
				</div>
			</div><?php
				}
			?></div><?php
		}

		if($isTour){

			?><h2 id="accommodation"><?= L($type.'-hotel') ?></h2>
		<div class="hotels row" > <?php
			foreach($t->_hotels as $h){
		if(empty($h->name) || empty($h->_star) || empty($h->_food))
		continue;
		?><div class="hotel col-xs-12 col-sm-6 col">
			<!--<div class="hotel-photo"></div>-->
			<div class="params">
				<div class="hotel-name">
					<?=  fl($h). ' '.fl($h->_star) ?>
				</div>
			</div>
			<div class="hotel-info">
				<span class="info-text"><?= fl($h, 'info') ?></span>
				<span class="read-more" onclick="expandHotelInfo()"><?= L('tour-readmore') ?></span>
				<span class="read-less" onclick="expandHotelInfo()"><?= L('tour-readless') ?></span>
			</div>
		</div><?php
			}
		}?>
		</div><?php
		if(! empty($t->_sights)){
			?><h2 id="what-to-see"><?= L('tour-sights') ?></h2>
		<div class="sight-list row clearfix"><?php
			$urlSearch = $this->url([], 'tours');
			foreach ($t->_sights as $l){
				$url = $urlSearch.'?sight='.$l->id;
				$elem = 'sight'.$l->id;
				$data = [
					'name'=> fl($l),
					'text'=> fl($l, 'info'),
					'img'=>$l->_img,
					'url'=> $url,
					'geo'=> $l->geo,
					'elem'=> $elem,
				];
				$data = htmlentities(json_encode($data, JSON_UNESCAPED_UNICODE));

				?><a class="sight col-xs-6 col" data-toggle="modal" data-target="#sight-modal" data-sight="<?= $data; ?>">
				<div class="sight-wrapper">
					<div class="sight-img round" style="background-image:url(<?= $l->_img ?>)"></div>
				</div>
				<div class="info">
					<div class="sight-name"><?= fl($l) ?></div>
				</div>
				</a><?php
			}
			?></div>
			<div class="sight-modal modal fade" id="sight-modal">
				<div class="content">
					<div class="img cover"></div>
					<div class="info">
						<div class="close-area">
							<span class="close" data-dismiss="modal"></span>
						</div>
						<div class="name"></div>
						<div class="text"></div>
					</div>
				</div>
			</div>
			<script><?php $this->jsStart(); ?>
			$(function(){
				$('.sight-list').on('click', 'a', function(e){
					e.preventDefault();
					var data = $(this).data('sight')
					$('.sight-modal .name').text(data.name)
					$('.sight-modal .text').text(data.text)
					$('.sight-modal .count').text(data.count)
					$('.sight-modal .img').css('background-image', 'url('+data.img+')')
					$('.sight-modal .sale a').attr('href', data.url)
					$('.sight-modal').show();

				})
				$('.sight-modal').click(function(){
					$(this).hide();
				});
			})
			<?php $this->jsEnd(); ?></script>
			<?php
		}?>
		<!--<div class="facts grey-panel hidden-lg">
			<h3>Интересные факты</h3>
			<div class="fact">
				Респу́блика Каре́лия — субъект Российской Федерации, республика в её составе.
				Входит в состав Северо -Западного федерального округа, является частью Северного экономического района.
				Респу́блика Каре́лия — субъект Российской Федерации, республика в её составе.
				Входит в состав Северо -Западного федерального округа, является частью Северного экономического района.
				Респу́блика Каре́лия — субъект Российской Федерации, республика в её составе.
				Входит в состав Северо -Западного федерального округа, является частью Северного экономического района.
				Респу́блика Каре́лия — субъект Российской Федерации, республика в её составе.
				Входит в состав Северо -Западного федерального округа, является частью Северного экономического района.
				Респу́блика Каре́лия — субъект Российской Федерации, республика в её составе.
				Входит в состав Северо -Западного федерального округа, является частью Северного экономического района.
			</div>
			<span class="read-more" onclick="expandFacts()"><?= L('tour-readmore') ?></span>
			<span class="read-less" onclick="expandFacts()"><?= L('tour-readless') ?></span>
		</div>-->
		<div class="contacts grey-panel hidden-lg">
			<h2><?= L('orderform-expert') ?></h2>
			<div class="phone"><?= L('layout-contacts-phone') ?></div>
			<div class="email">
				<?= L('orderform-ourmail') ?>&nbsp;<a href="mailto:sales@getinrussia.ru"><?= L('layout-contacts-email') ?></a>
			</div>
		</div>
		<div class="contacts grey-panel hidden-lg">
			<h2><?= L('orderform-warranties-header') ?></h2>
			<div><?= L('orderform-warranties-text') ?></div>
		</div>
		</div>
</div><?php
