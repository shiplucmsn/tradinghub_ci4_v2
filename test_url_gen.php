<?php
require 'vendor/autoload.php';
$app = new \Config\App();
$uri = new \CodeIgniter\HTTP\SiteURI($app, 'asset_aus_hub/css/style.css', 'tradinghub_v2.test');
echo $uri;
