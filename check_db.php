<?php
require_once 'app/Config/Database.php';
require_once 'vendor/autoload.php';

$config = new \Config\Database();
$db = \Config\Database::connect($config->default);
$query = $db->query('DESCRIBE clark');
foreach($query->getResult() as $row) {
    echo $row->Field . " - " . $row->Type . "\n";
}
