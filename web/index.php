<?php
/**
 * Craft CMS bootstrap file
 */

// Load shared bootstrap
require dirname(__DIR__) . '/vendor/craftcms/cms/bootstrap/web.php';

// Load and run Craft
/** @var craft\web\Application $app */
$app = require dirname(__DIR__) . '/vendor/craftcms/cms/bootstrap/web.php';
$app->run();

