#!/usr/bin/env php
<?php

if(php_sapi_name() !== 'cli') {
    exit('This script can only be run from the command line.');
}

require_once __DIR__ . '/vendor/autoload.php';

use GildedRose\GildedRose;

$app = new \GildedRose\App();

$app->run();