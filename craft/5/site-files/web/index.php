<?php
/**
 * Craft web bootstrap file
 *
 * nxcli: from craftcms/craft 5.9.0. Craft's source is the site root (installed
 * from its tag archive), so web.php is loaded from CRAFT_BASE_PATH rather than
 * vendor/craftcms/cms. web.php sets $appType before Craft's own bootstrap runs.
 */

// Load shared bootstrap
require dirname(__DIR__) . '/bootstrap.php';

// Load and run Craft
/** @var craft\web\Application $app */
$app = require CRAFT_BASE_PATH . '/bootstrap/web.php';
$app->run();
