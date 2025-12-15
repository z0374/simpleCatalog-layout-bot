<?php

require_once DIR_BASE . '/src/components/itemsMenu.php';

$main[] = '<section id="subTitle"><h1>' . $descPage . '</h1></section>';
$main[] = tabs($_pratos, $colorP);

$style[] = file_get_contents(DIR_BASE . '/assets/css/main.css');

$styleVar[] = "
    --colorToneMainDark: " . colorTone($colorP, 10, 'darken') . ";
    --colorToneMainLight: " . colorTone($colorP, 20, 'lighten') . ";
    ";