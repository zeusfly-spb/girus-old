<?php
require '../../vendor/autoload.php';
require '../settings/config.php';
require '../settings/Bootstrap.php';
$bootstrap = new Bootstrap();
$bootstrap->init($config);
