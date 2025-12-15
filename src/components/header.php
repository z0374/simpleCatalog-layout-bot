<?php

header('Content-Type: text/html; charset=utf-8');

$header[] = '<input id="menu'.$pages[1]["for"].'" type="radio" name="menuLabels" style="display:none;">';
$header[] = menu($pages, $colorP);
$header[] = '<h1>'.$nomePage.'</h1>';
$styleVar[] = "
    --colorToneHeaderDark: " . colorTone($colorP, 20, 'darken') . ";
    --colorToneHeaderLight: " . colorTone($colorP, 20, 'lighten') . ";
";
//$script[] = "document.querySelector('#menu".$pages[0]["for"]."').setAttribute('checked', '');";
$style[] = file_get_contents(DIR_BASE . '/assets/css/header.css');