<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>Get in Russia</title>

		<!-- Bootstrap -->
		<link href="/css/bootstrap.min.css" rel="stylesheet">
		<?php if(! $this->isNoInternet()): ?>
			<link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,800&amp;display=swap&amp;subset=cyrillic" rel="stylesheet">
		<?php endif; ?>

		<link href="/css/awesome.min.css" rel="stylesheet">
		<link href="/css/main.css" rel="stylesheet">
		<?php echo $this->headLink(); ?>

		<!--[if lt IE 9]>
			<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
			<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->
	

</head>
<body>
	<div class="container">
		<?php echo $this->layout()->content; ?>
	</div>
	
<?php
	$user_agent = $_SERVER['HTTP_USER_AGENT'];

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
	<?php echo $this->headScript(); ?>

</body>
</html>
