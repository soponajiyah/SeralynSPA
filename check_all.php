<?php
$dir = 'D:/JIYH/UKK/seralyn-laravel/public/assets/img';
$files = scandir($dir);
$count = 0;
foreach ($files as $f) {
    if (strtolower(pathinfo($f, PATHINFO_EXTENSION)) !== 'jpg') continue;
    $p = $dir . '/' . $f;
    if (!is_file($p)) continue;
    $size = filesize($p);
    $h = file_get_contents($p, false, null, 0, 4);
    $magic = bin2hex($h);
    $isPng = ($magic === '89504e47');
    if ($isPng) {
        echo $f . "\n";
        $count++;
    }
}
echo "Total PNG-mislabeled-as-JPG: " . $count . "\n";
