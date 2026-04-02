<?php
$urls = [
    'http://localhost/tradinghub_v2/public/',
    'http://tradinghub_v2.test/',
    'http://tradinghub-v2.test/',
    '/',
];
foreach ($urls as $url) {
    echo "$url : " . (filter_var($url, FILTER_VALIDATE_URL) ? "VALID" : "INVALID") . "\n";
}
