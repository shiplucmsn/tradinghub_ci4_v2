<?php
require 'vendor/autoload.php';

use CodeIgniter\HTTP\SiteURI;
use Config\App;

// Create dummy config
$config = new App();
$config->baseURL = 'http://localhost/';
$config->allowedHostnames = ['tradinghub_v2.test'];

$uri = new SiteURI($config, 'asset_aus_hub/css/style.css', 'tradinghub_v2.test');

echo $uri . "\n";
