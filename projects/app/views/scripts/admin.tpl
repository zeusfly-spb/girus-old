<?php ?><!DOCTYPE html>
<html lang="ru">
  <head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Get in Russia — администратор</title>

	<!-- Bootstrap -->
	<link href="/css/bootstrap.min.css" rel="stylesheet">
	<link href="/css/awesome.min.css" rel="stylesheet">
	<link href="/fonts/roboto/font.css" rel="stylesheet">

	<?php if(! $this->isNoInternet()): ?>
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,400i,700&display=swap&subset=cyrillic" rel="stylesheet">
	<?php endif; ?>
	<link href="/css/admin.css<?php echo '?t='.time(); ?>" rel="stylesheet">
	<?php echo $this->headLink(); ?>
	<!--[if lt IE 9]>
		<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->

</head>
<body class="preload">

<div class="nav-top">
	<a class="nav-btn nav-toggle"  title="Показать/скрыть меню">
		<i class="fas fa-align-justify nav-hide"></i>
		<i class="fas fa-outdent nav-show"></i>
	</a>
	<?php
		/*
		<i class="fas fa-home"></i>
		<i class="fas fa-external-link-square-alt"></i>
		*/
		$links = $this->siteLink ? $this->siteLink : ['/' => 'Сайт'];
		foreach($links as $url => $link){
			echo '<a class="nav-btn  nav-site" href="'.$url.'" target="_site" title="Открыть страницу сайта">';
			echo '<i class="fas fa-tv" style="font-size:18px"></i> ';
			echo $link.'</a>';
		}

	?>
	<div class="nav-account dropdown" title="Я">
		<a data-toggle="dropdown" class="dropdown-toggle">
			<i class="fas fa-user"></i>
			<span class="username">
				<?php echo $this->auth->user->name; ?>
			</span>
		</a>
		<ul class="dropdown-menu dropdown-menu-right">
			<li class="username"><?php echo $this->auth->user->name; ?></li>
			<li><a href="<?php echo $this->url([], 'admin_passwd'); ?>">Сменить пароль</a></li>
			<li><a href="<?php echo $this->url([], 'admin_logout'); ?>">Выход</a></li>
		</ul>
	</div>
	<?php echo $this->action('counters','admin'); ?>

</div>

<div class="nav-aside">
	<a class="nav-logo" href="<?php echo $this->url([], 'admin'); ?>">
		<img src="/img/logo.svg"> Get in Russia
	</a>
	<ul class="">
		<?php echo $this->adminMenu()->render($this->selectMenu); ?>
	</ul>
	<hr>
	<ul>
		<li><a href="<?php echo $this->url([], 'admin_passwd'); ?>">Мой пароль</a></li>
		<li><a href="<?php echo $this->url([], 'admin_logout'); ?>">Выход</a></li>
	</ul>
</div>
<div class="nav-aside-overlay"></div>
<div class="main">
	<?php echo $this->layout()->content; ?>
</div>
<div class="flash"></div>
<div class="loading"></div>


<script src="/js/jquery-3.4.1.min.js"></script>
<script src="/js/bootstrap.min.js"></script>
<script src="/js/ie10-viewport-bug-workaround.js"></script>
<script src="/js/main.js<?php echo '?z='.time(); ?>"></script>
<?php echo $this->headScript(); ?>
<script>
$(window).on('load', function() {
	$("body").removeClass("preload");
});
$(window).on('resize', function(){
	var wide = window.matchMedia('(min-width: 768px)').matches;
	if(window.wide !== undefined && window.wide != wide){
		$(document.body).addClass("preload").removeClass('nav-flip').removeClass("preload")
	}
	window.wide = wide;
})
$(function() {
	$('.nav-toggle, .nav-aside-overlay').click(function(e){
		$(document.body).toggleClass('nav-flip')
	})
})

$(function(){
	$('.nav-aside .submenu > a').click(function(e){
		e.preventDefault();
		var link = $(this).parent()
		if(link.hasClass('open')){
			link.removeClass('open')
		}else{
			$('.nav-aside .submenu.open').removeClass('open');
			link.addClass('open')
		}

	})
})

</script>
</body>
</html>
