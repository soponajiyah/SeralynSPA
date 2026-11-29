<?php
$files = [
    "Japanese Sakura Healing Ritual.jpg",
    "Korean Ginseng Scalp Rejuvenation.jpg",
    "Thai Harmony Massage.jpg",
    "Serenity Head & Shoulder Escape.jpg",
    "Foot Harmony Reflexology.jpg",
    "Royal Bamboo Harmony Massage.jpg",
    "Sakura Head Spa Ritual.jpg",
    "Ginseng Scalp Rejuvenation.jpg",
    "Royal Harmony Massage.jpg",
];
foreach ($files as $f) {
    $p = "public/assets/img/" . $f;
    if (!file_exists($p)) {
        echo $f . " | MISSING\n";
        continue;
    }
    $h = file_get_contents($p);
    $hex = bin2hex($h);
    $first8 = strtoupper(substr($hex, 0, 8));
    $type = "OTHER";
    if ($first8 === "89504E470D0A1A0A") $type = "PNG";
    elseif (substr($hex, 0, 6) === "FFD8FF") $type = "JPEG";
    echo str_pad($f, 42) . " | " . $type . " | hex16=" . $first8 . "\n";
}
