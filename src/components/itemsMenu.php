<?php

require_once DIR_BASE . '/src/api/product.php';

$style[] = file_get_contents(DIR_BASE . '/assets/css/itemsMenu.css');

$styleVar[] = "
--colorToneMainLight15P: " . colorTone($colorP, 15, 'lighten') . ";
"; 