<?php
$dir = __DIR__ . '/Views';
$it = new RecursiveDirectoryIterator($dir);
$replacements = [
    '$this->commonsetting(' => 'commonsetting(',
    '$this->Companydata(' => 'Companydata(',
    '$this->querycatdata(' => 'querycatdata(',
    '$this->bannersliderFooter(' => 'bannersliderFooter(',
    '$this->cart->contents(' => 'cart_contents('
];

foreach (new RecursiveIteratorIterator($it) as $file) {
    if ($file->getExtension() === 'php') {
        $path = $file->getRealPath();
        $content = file_get_contents($path);
        
        $newContent = str_replace(array_keys($replacements), array_values($replacements), $content);
        
        if ($content !== $newContent) {
            file_put_contents($path, $newContent);
            echo "Processed: $path\n";
        }
    }
}
echo "Replacement completed!\n";
