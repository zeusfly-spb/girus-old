<?php

L('my');
echo $this->myMenu(UserModel::SELLER,'seller_services');


echo $this->partial('seller-service/lang.tpl');

$this->headLink()->appendStylesheet('/css/bootstrap-datetimepicker.min.css');
$this->headScript()->appendFile('/js/moment-with-locales.min.js', 'text/javascript');
$this->headScript()->appendFile('/js/bootstrap-datetimepicker.min.js', 'text/javascript');
$this->headScript()->appendFile("/js/ckeditor/ckeditor.js");



$this->headLink()->appendStylesheet("/css/tour.css".'?t='.time());
$this->headLink()->appendStylesheet("/css/media.css".'?t='.time());

$this->headScript()->prependFile("/js/jquery-ui.min.js");
$this->headScript()->prependFile("/js/media.js");


$this->headScript()->appendFile("/js/ml.js?t=".time());
$this->headScript()->appendFile("/js/tour.js?t=".time());
