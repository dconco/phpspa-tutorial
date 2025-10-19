<?php

require_once 'vendor/autoload.php';
require_once 'components/Button.php';

use PhpSPA\App;

$app = new App(require 'layout/Layout.php');

$app
   ->attach(require 'pages/HomePage.php')
   ->run();