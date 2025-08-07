<?php echo $this->doctype(Zend_View_Helper_Doctype::XHTML1_RDFA); ?>
<html xmlns="http://www.w3.org/1999/xhtml">
	<meta charset="utf-8">
	<link type="text/css" rel="stylesheet" media="screen" href="/css/main.css">
<head>
	<title>Ошибка</title>
</head>
<body>
<center style="padding-top:50px;">
<h1>Сервис временно недоступен</h1>
<div>Произошла ошибка, приносим свои извинения. </div>
<div>Попробуйте через некоторое время обновить страницу.</div>
<div>Перейти на <a href="/">главную страницу</a>.</div>

<?php 
if($this->debug){
	?><div>Отладочная информация (видит только администратор):</div>
	<pre style="text-align:left;padding:10px"><?php 
	echo $this->debug;  
	?></pre><?php 
}  
?>
</center>
</body>
</html>
