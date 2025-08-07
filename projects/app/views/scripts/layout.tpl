<?php
L('layout');
$services = $this->servicesContent();
$seo_title = "Get in Russia";
$seo_description = "";
if (! empty($this->seo)){
	$seo = $this->seo;
	if (! empty($seo->title))
		$seo_title = $seo->title;
	if (! empty($seo->description))
		$seo_description = $seo->description;
}


?><!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title><?= htmlspecialchars($seo_title) ?></title>
		<meta name="description" content="<?= htmlspecialchars($seo_description) ?>" />


		<!-- Bootstrap -->
		<link href="/css/bootstrap.min.css" rel="stylesheet">
		<?php if(! $this->isNoInternet()): ?>
			<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,800&amp;display=swap&amp;subset=cyrillic" rel="stylesheet">
		<?php endif; ?>

		<link href="/css/awesome.min.css" rel="stylesheet">
		<link href="/css/main.css<?php echo '?t='.time(); ?>" rel="stylesheet">
		<?php echo $this->headLink(); ?>

		<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
			<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->

		<?php
			if(! ($this->isTest() || $this->isNoInternet())){
				$this->counters();
			}
		?>

</head>
<body>
	<?php if(! ($this->isTest() || $this->isNoInternet())): ?>
	<!-- Yandex.Metrika counter -->
	<noscript><div><img src="https://mc.yandex.ru/watch/65475199" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
	<!-- /Yandex.Metrika counter -->

	<!-- Google Tag Manager (noscript) -->
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NS62DS3"
					  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
	<!-- End Google Tag Manager (noscript) -->

	<!-- Facebook Pixel Code -->
	<noscript>
		<img height="1" width="1" src="https://www.facebook.com/tr?id=371917337426869&ev=PageView&noscript=1"/>
	</noscript>
	<!-- End Facebook Pixel Code -->
	<?php endif ?>

	<?php if($this->isTest()): ?>
		<div class="testmark">
			ТЕСТ
		</div>
	<?php endif ?>
	<section id="side-menu" class="container modal fade" data-ym-target="side-menu">
		<div class="menu">
			<div class="burger-menu">
				<div class="burger-wrapper">
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
			<div class="side-menu-wrapper">
				<div class="site-menu">
					<div class="account hidden-md hidden-lg">
						<!-- Ссылка на вход в личный кабинет с переходом на страницу ЛК -->
						<!--<a href="<?= $this->url([], 'client_my') ?>">
							<?= L('my-header-client') ?>
						</a>-->
						<!-- Ссылка на вход в личный кабинет с модальным окном -->
						<a
              href="javascript:void(0);"
              data-toggle="modal"
              data-target="#login-modal"
              onclick="hideAllModal()"
              data-ym-target="login"
            >
							<?= L('my-header-client') ?>
						</a>
					</div>
					<!--<?php
						$lang = ['ru'];
						if($this->isTest())
						$lang = ['ru', 'en', 'es'];
						$lang = htmlentities(json_encode($lang));
					?>
					<div class="language hidden-sm hidden-md hidden-lg" data-lang="<?= $lang ?>"></div>-->

<!--ПОИСК И КОНТАКТЫ ДЛЯ НОВОГО ДИЗАЙНА					-->
<!--					<div class="search-area hidden-lg">-->
<!--						<input type="text">-->
<!--						<span>-->
<!--							Поиск-->
<!--						</span>-->
<!--						<i></i>-->
<!--					</div>-->
<!--					<div class="contacts hidden-lg">-->
<!--						<a href="#">-->
<!--							Контакты-->
<!--						</a>-->
<!--					</div>-->

					<div class="mail hidden-sm hidden-md hidden-lg">
						<a href="mailto:<?= L('layout-contacts-email') ?>" data-ym-target="email">
							<?= L('layout-contacts-email') ?>
						</a>
					</div>
				</div>
				<div class="site-menu">
					<span class="header">
						<?= L('index-footer-sitemenu') ?>
					</span>
					<ul data-ym-target="items">
						<li>
							<a href="/" data-ym-target="home">
								<?= L('index-mainpage') ?>
							</a>
						</li>
						<li>
							<!-- Ссылка на вход в личный кабинет с переходом на страницу ЛК -->
							<!--<a href="<?= $this->url([], 'client_my') ?>">
								<?= L('my-header-client') ?>
							</a>-->
							<!-- Ссылка на вход в личный кабинет с модальным окном -->
							<a
                href="javascript:void(0);"
                data-toggle="modal"
                data-target="#login-modal"
                onclick="hideAllModal()"
                data-ym-target="login"
              >
								<?= L('my-header-client') ?>
							</a>
						</li>
						<li>
							<a href="<?= $this->url([], 'howitworks') ?>">
								<?= L('layout-menu-events') ?>
							</a>
						</li>

						<!-- КОНТАКТЫ ДЛЯ НОВОГО ДИЗАЙНА -->
						<!--<li>
							<a href="#">Контакты</a>
						</li>-->

						<li class="oranged">
							<a href="<?= $this->url([], 'partner') ?>">
								<?= L('layout-menu-partner') ?>
							</a>
						</li>
						<li class="oranged">
							<a href="<?= $this->url([], 'seller') ?>">
								<?= L('layout-menu-seller') ?>
							</a>
						</li>
					</ul>
				</div>
				<div class="site-menu">
					<span class="header">
						<?= L('index-footer-services') ?>
					</span>
					<ul>
						<?php
							foreach($services as $service){
								list($route, $icon, $name) = $service;
								$dotIndex = strpos($icon, '.', 0);
								$imgName = mb_substr($icon, 0, $dotIndex);
								$imgExtension = mb_substr($icon, $dotIndex);
								$newImg = $imgName.'_dark'.$imgExtension;
								$url = empty($route) ? '#' : $this->url([], $route);
						?>
							<li>
								<img src="/img/icons/<?= $newImg ?>"><a href="<?= $url ?>"><?= $name ?></a>
							</li>
						<?php
							}
						?>

						<!-- ПОДБОР ТУРОВ И ФИЛЬТРЫ ДЛЯ НОВОГО ДИЗАЙНА -->
						<!--<li class="oranged">
							<a href="#">Подбор туров</a>
						</li>
						<li class="oranged">
							<a href="#">Фильтры</a>
						</li>-->

					</ul>
				</div>

				<!-- МЕНЮ "ПОДДЕРЖКА" ИЗ ИКОНКИ СОЦСЕТЕЙ ДЛЯ НОВОГО ДИЗАЙНА -->
				<!--<div class="site-menu">
					<span class="header">
						<?= L('index-footer-support') ?>
					</span>
					<ul>
						<li>
							<a href="#">Как устроен сервис</a>
						</li>
						<li>
							<a href="#">Центр помощи</a>
						</li>
						<li>
							<a href="#">Связаться с нами</a>
						</li>
						<li>
							<a href="#">Как заказать</a>
						</li>
						<li>
							<a href="#">Гарантия возврата средств</a>
						</li>
						<li>
							<a href="#">Страховка путешественника</a>
						</li>
					</ul>
					<div class="socials hidden-lg">
						<a class="inst" href="#" target="_blank"></a>
						<a class="fb" href="#" target="_blank"></a>
					</div>
				</div>-->

			</div>
			<div class="close-area hidden-md hidden-lg">
				<span class="close" data-dismiss="modal"></span>
			</div>
		</div>
	</section>

	<section id="whatsapp-modal" class="container modal fade" data-ym-target="whatsapp-modal">
		<div class="form-modal">
			<div class="modal-wrapper">
				<div class="modal-group no-max-width">
					<div class="modal-header">
						<?= L('layout-modal-whatsapp') ?>
					</div>
					<div class="modal-body">
						<div class="whatsapp-call-area">
							<div class="whatsapp-icon"></div>
							<a href="https://wa.me/79015168990" target="_blank" data-ym-target="start">
								<?= L('layout-modal-startdialog') ?>
							</a>
						</div>
					</div>
				</div>
				<div class="close-area">
					<span class="close" data-dismiss="modal" data-ym-target="close"></span>
				</div>
			</div>
		</div>
	</section>

	<!-- Login/Register/Restore modal -->
	<section id="login-modal" class="container modal fade">
		<input type="hidden" value="" name="userType" id="user-type">
		<div class="form-modal">
			<div class="modal-wrapper">
				<div class="modal-buttons-group">
					<div class="modal-header">
						<?= L('layout-modal-registerorenter') ?>
					</div>
					<div class="modal-body">
						<div class="button">
							<a href="javascript:void(0)" onclick="showEnter('client')">
								<?= L('my-button-client') ?>
							</a>
						</div>
						<div class="button">
							<a href="javascript:void(0)" onclick="showEnter('seller')">
								<?= L('my-button-seller') ?>
							</a>
						</div>
						<div class="button">
							<a href="javascript:void(0)" onclick="showEnter('partner')">
								<?= L('my-button-partner') ?>
							</a>
						</div>
					</div>
					<div class="modal-footer">
						<a href="/ru/seller">
							Приглашаем к работе поставщиков
						</a>
						<a href="/ru/partner">
							Как стать партнером
						</a>
					</div>
				</div>

				<form method="post" action="/ru/my" class="modal-enter-group">
					<input type="hidden" value="" name="order" id="order">
					<div class="modal-header">
						<?= L('layout-modal-enter') ?>
					</div>
					<span class="submit-error error-field text-danger"></span>
					<div class="modal-body">
						<div class="form-field">
							<span class="email-error error-field text-danger"></span>
							<input class="email-input" name="email" type="email" required placeholder="Email">
						</div>
						<div class="form-field">
							<input class="password-input" name="password" type="text" required placeholder="Пароль">
						</div>
						<div class="button">
							<button onclick="beforeSubmit('enter')" value="1" name="LOGIN" id="LOGIN">
								<?= L('auth-login-button') ?>
							</button>
						</div>
					</div>
					<div class="modal-footer">
						<a href="javascript:void(0)" onclick="showRestore()">
							<?= L('auth-restore-button') ?>
						</a>
						<a href="javascript:void(0)" onclick="showRegister()" class="dark">
							<?= L('layout-modal-newregister') ?>
						</a>
						<a href="javascript:void(0)" onclick="hideAllModal()">
							<?= L('layout-modal-back') ?>
						</a>
					</div>
				</form>

				<form method="post" action="/ru/my" class="modal-restore-group">
					<div class="modal-header">
						<?= L('auth-restore-button') ?>
					</div>
					<span class="submit-success error-field text-info"></span>
					<span class="submit-error error-field text-danger"></span>
					<div class="modal-body">
						<div class="form-field">
							<span class="email-error error-field text-danger"></span>
							<input class="email-input" name="email" type="email" required placeholder="Email">
						</div>
						<div class="button">
							<button onclick="beforeSubmit('restore')" value="1" name="RESTORE" id="RESTORE">
								<?= L('layout-modal-restore') ?>
							</button>
						</div>
					</div>
					<div class="modal-footer">
						<a href="javascript:void(0)" onclick="showRegister()" class="dark">
							<?= L('layout-modal-newregister') ?>
						</a>
						<a href="javascript:void(0)" onclick="hideAllModal()">
							<?= L('layout-modal-back') ?>
						</a>
					</div>
				</form>

				<form method="post" action="/ru/my" class="modal-register-group">
					<div class="modal-header">
						<?= L('auth-register-header') ?>
					</div>
					<span class="submit-success error-field text-info"></span>
					<span class="submit-error error-field text-danger"></span>
					<div class="modal-body">
						<div class="form-field company-field">
							<span class="company-error error-field text-danger"></span>
							<input class="company-input" name="company" type="text" required placeholder="Название компании">
						</div>
						<div class="form-field inn-field">
							<span class="inn-error error-field text-danger"></span>
							<input class="inn-input" name="inn" type="text" required placeholder="ИНН">
						</div>
						<div class="form-field">
							<span class="fio-error error-field text-danger"></span>
							<input class="fio-input" name="fio" type="text" required placeholder="Фамилия, Имя, Отчество">
						</div>
						<div class="form-field">
							<span class="email-error error-field text-danger"></span>
							<input class="email-input" name="email" type="email" required placeholder="Email">
						</div>
						<div class="form-field">
							<span class="phone-error error-field text-danger"></span>
							<input class="phone-input phone-mask" name="phone" type="text" required placeholder="Телефон">
						</div>
						<div class="form-field">
							<span class="password-error error-field text-danger"></span>
							<input name="password" class="password-input" type="text" required placeholder="Придумайте пароль">
						</div>
						<div class="form-field agreement">
							<span class="agree-error error-field text-danger"></span>
							<input class="agree" type="checkbox" required>
							<div>
								Даю согласие на обработку моих
								<a class="oranged" href="/ru/privacy">персональных данных</a>
							</div>
						</div>
						<div class="button">
							<button onclick="beforeSubmit('register')" value="1" name="REGISTER" id="REGISTER">
								<?= L('layout-modal-register') ?>
							</button>
						</div>
					</div>
					<div class="modal-footer">
						<a href="javascript:void(0)" onclick="showEnter()" class="dark">
							<?= L('layout-modal-login') ?>
						</a>
						<a href="javascript:void(0)" onclick="hideAllModal()">
							<?= L('layout-modal-back') ?>
						</a>
					</div>
				</form>

				<div class="close-area">
					<span class="close" data-dismiss="modal"></span>
				</div>
			</div>
		</div>
	</section>

	<section id="help-modal" class="container modal fade">
		<div class="form-modal">
			<div class="modal-wrapper">
				<div class="modal-mail_or_call-group no-max-width">
					<div class="modal-header">
						<?= L('orderform-needhelp') ?>
					</div>
					<div class="modal-body row">
						<div class="modal-text">
							<?= L('layout-modal-helptext') ?>
						</div>
						<div class="button col-xs-12 col-sm-6 col">
							<a href="javascript:void(0)" onclick="showEmail()">
								<?= L('layout-modal-sendmessage') ?>
							</a>
						</div>
						<div class="button col-xs-12 col-sm-6 col">
							<a href="javascript:void(0)" onclick="showCall()">
								<?= L('layout-modal-callrequest') ?>
							</a>
						</div>
					</div>
					<div class="modal-footer">
						<a href="javascript:void(0)" onclick="showWarranties()">
							<?= L('orderform-warranties-header') ?>
						</a>
					</div>
				</div>

				<div class="modal-call-group">
					<div class="modal-header">
						<?= L('layout-modal-callrequest') ?>
					</div>
					<div class="modal-body">
						<div class="form-field">
							<input type="text" placeholder="Ваше Имя">
						</div>
						<div class="form-field">
							<input type="text" class="phone-mask" placeholder="Ваш телефон">
						</div>
						<div class="form-field">
							<input type="text" placeholder="Удобное время для звонка">
						</div>
						<div class="button">
							<a href="javascript:void(0)" onclick="showSuccess('phone')">
								<?= L('layout-modal-request') ?>
							</a>
						</div>
					</div>
					<div class="modal-footer">
						<a href="javascript:void(0)" onclick="showEmail()" class="dark">
							<?= L('layout-modal-sendmessage') ?>
						</a>
						<a href="javascript:void(0)" onclick="openHelpModal()">
							<?= L('layout-modal-back') ?>
						</a>
					</div>
				</div>

				<div class="modal-email-group">
					<div class="modal-header">
						<?= L('layout-modal-sendmessage') ?>
					</div>
					<div class="modal-body">
						<div class="form-field">
							<input type="text" placeholder="Ваше Имя">
						</div>
						<div class="form-field">
							<input type="text" placeholder="Email">
						</div>
						<div class="form-field">
							<textarea rows="5" placeholder="Напишите нам свой вопрос..."></textarea>
						</div>
						<div class="button">
							<a href="javascript:void(0)" onclick="showSuccess('email')">
								<?= L('my-msg-button') ?>
							</a>
						</div>
					</div>
					<div class="modal-footer">
						<a href="javascript:void(0)" onclick="showCall()" class="dark">
							<?= L('layout-modal-callrequest') ?>
						</a>
						<a href="javascript:void(0)" onclick="openHelpModal()">
							<?= L('layout-modal-back') ?>
						</a>
					</div>
				</div>

				<div class="modal-success-group no-max-width">
					<div class="modal-body">
						<div class="modal-text dark">
							<?= L('layout-modal-helpsuccess') ?>
						</div>
					</div>
					<div class="modal-footer">
						<a href="javascript:void(0)" onclick="showEmail()" class="mail-link oranged">
							<?= L('layout-modal-sendmessage') ?>
						</a>
						<a href="javascript:void(0)" onclick="showCall()" class="phone-link oranged">
							<?= L('layout-modal-callrequest') ?>
						</a>
					</div>
				</div>

				<div class="modal-warranties-group">
					<div class="modal-header">
						<h2><?= L('orderform-warranties-header') ?></h2>
					</div>
					<div class="modal-body row">
						<div class="modal-text">
							<?= L('orderform-warranties-text') ?>
						</div>
					</div>
					<div class="modal-footer">
						<a href="javascript:void(0)" onclick="openHelpModal()">
							<?= L('layout-modal-back') ?>
						</a>
					</div>
				</div>

				<div class="close-area">
					<span class="close" data-dismiss="modal"></span>
				</div>
			</div>
		</div>
	</section>

<!--	<section id="enter-modal" class="container modal fade">
		<div class="form-modal">
			<div class="modal-wrapper">
				<div class="modal-header">
					<?= L('layout-modal-enter') ?>
				</div>
				<div class="modal-body">
					<div class="button">
						<a href="javascript:void(0)" data-toggle="modal" data-target="#enter-modal">
							<?= L('my-button-client') ?>
						</a>
					</div>
					<div class="button">
						<a href="javascript:void(0)" data-toggle="modal" data-target="#enter-modal">
							<?= L('my-button-seller') ?>
						</a>
					</div>
					<div class="button">
						<a href="javascript:void(0)">
							<?= L('auth-login-button') ?>
						</a>
					</div>
				</div>
				<div class="modal-footer">
					<a href="#">
						<?= L('auth-restore-button') ?>
					</a>
					<a href="#">
						Нет аккаунта. Зарегистрироваться
					</a>
				</div>
				<div class="close-area">
					<span class="close" data-dismiss="modal"></span>
				</div>
			</div>
		</div>
	</section>-->

	<section class="search-section container" data-ym-target="header">
		<div class="container gradient">
			<div class="container smoke">
				<header>
					<div class="row">
						<div class="header_wrapper col-xs-12 col">
							<div class="burger-menu" data-toggle="modal" data-target="#side-menu" data-ym-target="burger">
								<div class="burger-wrapper">
									<span></span>
									<span></span>
									<span></span>
								</div>
							</div>
							<div class="nav_wrapper">
								<nav>
									<div class="logo-wrapper">
										<a class="logo-link" href="<?= $this->url([], 'default')?>">
											<img src="/img/logo.svg">
										</a>
									</div>
									<div class="phone-wrapper">
										<span>
											<?= L('layout-contacts-phone') ?>
										</span>
										<a class="hidden-xs" href="mailto:<?= L('layout-contacts-email') ?>" data-ym-target="email">
											<?= L('layout-contacts-email') ?>
										</a>
									</div>

<!--ПОИСК И КОНТАКТЫ ДЛЯ НОВОГО ДИЗАЙНА-->
<!--									<div class="contacts-wrapper hidden-xs hidden-sm hidden-md">-->
<!--										<div class="search-area">-->
<!--											<input type="text">-->
<!--											<span>-->
<!--												Поиск-->
<!--											</span>-->
<!--											<i></i>-->
<!--										</div>-->
<!--										<div class="contacts">-->
<!--										<a href="#">-->
<!--												Контакты-->
<!--											</a>-->
<!--										</div>-->
<!--									</div>-->

									<div class="currency-wrapper">
										<?php
											$curr =  Model::getInstance()->course()->getSiteList();
											$curr = array_values($curr);
											$rub = (object)['sym'=>'₽','code'=>'RUB', 'nominal'=> 1,'value'=> 1, 'val'=>1];
											array_unshift($curr, $rub);
											$curr = htmlentities(json_encode($curr));
										?>
										<!--<div data-curr="<?= $curr ?>"></div>-->
										<!--<div class="language hidden-xs" data-lang="<?= $lang ?>"></div>-->
										<div class="account hidden-xs hidden-sm">
											<!-- Ссылка на вход в личный кабинет с переходом на страницу ЛК -->
											<!--<a href="<?= $this->url([], 'client_my') ?>">
												<?= L('my-header-client') ?>
											</a>-->
											<!-- Ссылка на вход в личный кабинет с модальным окном -->
											<a
                        href="javascript:void(0);"
                        data-toggle="modal"
                        data-target="#login-modal"
                        onclick="hideAllModal()"
                        data-ym-target="login"
                      >
												<?= L('my-header-client') ?>
											</a>
										</div>
									</div>
								</nav>
							</div>
						</div>
					</div>
				</header>
				<div class="search-form-wrapper">
					<div class="row">
						<?php echo $this->placeholder('top'); ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="content-section container">
		<?php echo $this->layout()->content; ?>
	</section>

	<footer data-ym-target="footer">
		<div class="container">
			<div class="row">
				<div class="left-part">
					<div class="logo-wrapper">
						<a class="logo-link" href="<?= $this->url([], 'default')?>">
							<img src="/img/logo.svg">
						</a>
					</div>
					<div class="footer-info">
						<?= L('index-footer-text') ?>
					</div>
				</div>
				<div class="menu hidden-xs hidden-sm">
					<div class="site-menu legal-info">
						<?= L('index-footer-legalinfo') ?>
					</div>
					<div class="site-menu">
						<span class="header">
							<?= L('index-footer-services') ?>
						</span>
						<ul>
							<?php
								foreach($services as $service){
									list($route, $icon, $name) = $service;
									$url = empty($route) ? '#' : $this->url([], $route);
							?>
							<li>
								<a href="<?= $url ?>"><?= $name ?></a>
							</li>
							<?php
								}
							?>
						</ul>
					</div>
					<div class="site-menu">
						<span class="header">
							<?= L('index-footer-sitemenu') ?>
						</span>
						<ul>
							<li>
								<a href="javascript:void(0);" data-toggle="modal" data-target="#login-modal" onclick="hideAllModal()">
									<?= L('my-header-client') ?>
								</a>
							</li>
							<li>
								<a href="<?= $this->url([], 'articles') ?>">
									<?= L('layout-menu-events') ?>
								</a>
							</li>
							<li class="oranged">
								<a href="<?= $this->url([], 'partner') ?>">
									<?= L('layout-menu-partner') ?>
								</a>
							</li>
							<li class="oranged">
								<a href="<?= $this->url([], 'seller') ?>">
									<?= L('layout-menu-seller') ?>
								</a>
							</li>
						</ul>
						<div class="socials">
							<a class="inst" href="http://instagram.com/getinrussia.ru" target="_blank"></a>
							<a class="fb" href="http://facebook.com/getinrussia.ru" target="_blank"></a>
						</div>
					</div>
				</div>
			</div>
			<div class="bottom-part row">
				<div class="left-part col-xs-12 col-md-4 col">
					<div><?= L('index-footer-getinrussia') ?>&nbsp;<?php echo date("Y"); ?></div>
					<div>
						<a href="http://j-vista.ru/" target="_blank"><?= L('index-footer-linktovista') ?></a>
					</div>
				</div>
				<div class="link-part col-xs-12 col-md-8 hidden-xs hidden-sm col">
					<a href="/ru/privacy"><?= L('index-footer-policy') ?></a>
					<a href="/ru/conditions"><?= L('index-footer-refund') ?></a>
					<a href="/ru/termsofuse"><?= L('index-footer-terms') ?></a>
				</div>
			</div>
		</div>
	</footer>
<?php
	$user_agent = ($_SERVER['HTTP_USER_AGENT'])??'Chrome';

	if (stripos($user_agent, 'Safari') === false || stripos($user_agent, 'Chrome') !== false
	|| stripos($user_agent, 'OPR') !== false || stripos($user_agent, 'YaBrowser')
	|| stripos($user_agent, 'Yowser') !== false || stripos($user_agent, 'Edge') !== false) {
		echo '<script src="/js/jquery-3.4.1.min.js"></script>';
	}
	else {
        echo '<script src="/js/jquery-1.12.4.min.js"></script>';
	}
?>
	<script src="/js/bootstrap.min.js"></script>
	<script src="/js/ie10-viewport-bug-workaround.js"></script>
	<script src="/js/main.js<?php echo '?z='.time(); ?>"></script>
	<script src="/js/jquery.maskedinput.min.js"></script>

	<?php echo $this->headScript(); ?>
	<script src="//cdn.callibri.ru/callibri.js" type="text/javascript" charset="utf-8"></script>

</body>
</html>
<script>
$(function(){
	// переключение языка
	// показываем только по флагу и на локализованных страницах
	// определяем их по префиксу url
	// при переключении меняем ссылку
	$('[data-lang]').each(initLang);
	function initLang(){
		var elem  = $(this), list = elem.data('lang');
		// текущий язык из url
		var href = location.pathname.split('/');
		href.shift();
		var lang = href.shift();
		// показываем толко на локализованных страницах
		if(list.indexOf(lang) < 0)
			return;
		href = '/' + href.join('/') + location.search + location.hash;
		var dd = $('<div class="dropdown">').appendTo(elem);
		var btn = $('<a class="dropdown-toggle" data-toggle="dropdown">').appendTo(dd);
		btn.append('<span>'+lang.toUpperCase()+'</span>');
		var downArrowImg = elem.parent().hasClass('site-menu') ? '/img/dd_black.svg' : '/img/dd.svg';
		btn.append('<img src="' + downArrowImg + '">');
		var menu = $('<ul class="dropdown-menu dropdown-menu-right">').appendTo(dd);
		for(var i = 0; i < list.length; i++){
			var l = list[i];
			var a = $('<a>').text(l.toUpperCase()).attr('href', '/' + l + href);
			$('<li>').append(a).appendTo(menu)
		}
	}

	// переключение валюты
	// список валют фиксированный, показываем везде
	// по клику обрабатываем dom без перезагрузки
	$('[data-curr]').each(initCurr);
	function initCurr(){
		var elem  = $(this), list = elem.data('curr');
		console.log("LIST", list);
		// берем валюту из кук, по умолчанию рубли
		var value = list[0];
		var curr = getCookie('curr');
		var index = {};
		for(var i = 0; i < list.length; i++){
			var l = list[i];
			index[l.sym] = l;
			if(curr === l.code) value = l;
		}
		console.log('curr', curr, list, value)
		// рисуем дропдаун
		var dd = $('<div class="dropdown">').appendTo(elem);
		var btn = $('<a class="dropdown-toggle" data-toggle="dropdown">').appendTo(dd)
		var label = $('<span>'+value.sym+'</span>').appendTo(btn)
		$('<img src="/img/dd.svg">').appendTo(btn)
		var menu = $('<ul class="dropdown-menu dropdown-menu-right">').appendTo(dd)
		for(var i = 0; i < list.length; i++){
			$('<li><a href="#">'+list[i].sym+'</a></li>').appendTo(menu)
		}

		menu.on('click', 'a', function(e){
			console.log('click')
			e.preventDefault();
			var curr = $(this).text()
			if(curr == value.syn) return;
			var val = index[curr]
			if(val == null) return;
			setCurrency(val)
		})

		function setCurrency(val){
			console.log('setCurrency', val)
			value = val
			// кнопка
			label.text(value.sym)
			// запоминаем код в куках
			var date  = new Date(Date.now() + 60*60*24*365);
			document.cookie = 'curr='+value.code+'; expires=' +date .toUTCString()
			// обрабатываем страницу
			$('.curr').each(function(){
				updateValue($(this), value)
			})
		}

		function updateValue(elem, value){
			var r = elem.data('rub')
			if(r == null){
				r = parseInt(elem.text().replace(/[^0-9]/g, ''));
				elem.data('rub', r)
			}
			var text;
			if(value.sym == '₽')
				text = r + ' ₽';
			else
				text =  value.sym + ' '+Math.round(r * value.val);
			elem.text(text)
		}

		setCurrency(value)
	}

	function createDropdown(elem, list, value, callback) {

	}

	function setCurr(val){

	}

	function getCookie(name) {
		var rex = "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)";
		var matches = document.cookie.match(new RegExp(rex));
		return matches ? decodeURIComponent(matches[1]) : null;
	}
})
</script>
