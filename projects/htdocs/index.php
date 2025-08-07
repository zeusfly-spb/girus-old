<?php
/**
 * @var array $config
 */
$composerLoader = require '../vendor/autoload.php';
require '../app/settings/config.php';

require '../app/settings/Bootstrap.php';
$bootstrap = new Bootstrap();
$bootstrap->run($config);
