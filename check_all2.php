<?php
$dir = 'D:/JIYH/UKK/seralyn-laravel/public/assets/img';
$files = scandir($dir);
$jpgFiles = [];
foreach ($files as $f) {
    if (strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'jpg' && is_file($dir . '/' . $f)) {
        $h = file_get_contents($dir . '/' . $f, false, null, 0, 8);
        $magic = bin2hex($h);
        $jpgFiles[] = $f;
        $isPng = (substr($hex, 0, 8) === '89504E470D0A1A0A');
        echo ($f . " | " . ($isPng ? "PNG" : "not PNG") . " | hex=" . substr($magic,0,8) . "\n");
    }
}
