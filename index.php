<?php

error_reporting(E_ALL);
ini_set('display_errors', '1');

define("DIR_BASE", __DIR__);

require_once DIR_BASE . '/lib/index.php';
require_once DIR_BASE . '/src/config/config.php';

define("apiImages", dirname(ROOT_PATH_WARANAS_LIB) . "/assets/images/");

$pages = [
    ['for' => 'btCapa', 'content' => 'Capa'],
    ['for' => 'cardapio', 'content' => 'Cardápio']
    //['for' => 'btSobre', 'content' => 'Sobre']
];

$productImg = [];

loadConfig();

$colorP = $_ENV["clrpPage"]; // Cor primária
$colorS = $_ENV["clrsPage"]; // Cor secundária, se necessário
$colorD = $_ENV["clrDPage"]; // Cor de destaque, se necessário

$styleVar[] = "
    --colorP: #{$colorP};
    --colorS: #{$colorS};
    --colorD: #{$colorD};
    ";

    $style[] = file_get_contents(DIR_BASE . '/assets/css/global.css');


$nomePage = $_ENV["nomePage"];

$descPage = $_ENV["descPage"];
$favicon[] = 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEggq-_r_kYnT7dhuo8ZNLXK3AMNCARLITW56EiomoTQTNLIlLmDFgSoZxnWiYqcW9qdZLShrqutdO7ddHNkfBdnpPBNXuKsdCUJl7a-gbhtqsGjZuuuGWxoEMbg6vKet2E9U2RxdBsl5IVL2b2zTi9OWeJLukJZdOEHfkMy8nUYq3mgASh04rRtgqQY9kk/s16000/astronauta%20de%20bermuda%20e%20chinelo.png';

require_once DIR_BASE . '/src/components/header.php';
require_once DIR_BASE . '/src/components/main.php';
require_once DIR_BASE . '/src/components/comanda.php';
require_once DIR_BASE . '/src/components/capa.php';
require_once DIR_BASE . '/src/components/footer.php';

$style[] = file_get_contents(DIR_BASE . '/assets/css/body.css');

    $fonts[] = "
        @import url('https://fonts.googleapis.com/css2?family=Island+Moments&family=Merriweather+Sans:ital,wght@0,300..800;1,300..800&display=swap');

        @font-face {
            font-family: 'svgs';
            src: url('https://victormacedo.dev.br/fonts/svgs.woff2') format('woff2');
        }

        .icon-star {
            font-family: 'svgs';
            font-size: 50px;
            color: {$colorP};
        }
    ";

html("real-time");