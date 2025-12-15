<?php

//$outrasRedes = [$ifood, $uberEats, $rappi];
$insta = '@instagram';
$endereco = $_ENV["ruaPage"].", ".$_ENV["nmrAdssPage"].", ".$_ENV["cmptPage"].", ".$_ENV["bairroPage"].", ".$_ENV["cidadePage"]." - ".$_ENV["ufPage"].", ".cepFormat($_ENV["cepPage"]);
//$endereço = $ruaPage . ", " . $nmrAdssPage . ", " . $cmptPage . ", " . $bairroPage . ", " . $cidadePage . " - " . $ufPage . ", " . cepFormat($cepPage);
if(!$productImg){$productImg=" ";}
$body[] = '<input id="menu' . $pages[0]["for"] . '" type="radio" name="menuLabels" style="display:none;" checked>
                    <div id="menuContent' . $pages[0]["for"] . '" class="capa">
                            <h1 id="nomeCapa">' . $_ENV["nomePage"] . '</h1>
                            <section  id="slideCapa">' . slideshow('capaSlide', $productImg, 10, 3) . '</section>
                            <section id="credCapa"></section>
                            <section id="infCapa">
                                    <h1 id="ttlInfCapa">Delivery</h1>
                                    <a class="telCapa" href="data:text/vcard;charset=utf-8,BEGIN:VCARD%0AVERSION:3.0%0AN:' . $_ENV["nomePage"] . ';%0ATEL:%0AEND:VCARD" download="Abra para Salvar o telefone - ' . $_ENV["nomePage"] . '.vcf"></a>
                                    <a href="#instagram" class="instCapa">' . $insta . '</a>
                                    <aside></aside>
                                    <marquee>'.$endereco.'</marquee><p>'.$endereco.'</p>
                                    <label class="menuLabel" id="capaLabelCardápio" for="menucardapio">Abrir Cardápio</label>
                                        </section>
                                            </div>';

$styleVar[] = "
    --colorToneCapaDarken30P: " . colorTone($colorP, 30, 'darken') . ";
    --colorToneCapalighten30S: ".colorTone($colorS, 30, 'lighten').";
    --colorToneCapalighten60P: " . colorTone($colorP, 60, 'lighten') . ";
    --colorToneCapalighten30D: " . colorTone($colorD, 30, 'lighten') . ";
    --colorToneCapaDarken30D: " . colorTone($colorD, 30, 'darken') . ";
    --colorToneCapaDarken96S: " . colorTone($colorS, 96, 'darken') . ";
    ";

$style[] = file_get_contents(DIR_BASE . '/assets/css/capa.css');
$mobile[] = file_get_contents(DIR_BASE . '/assets/css/capaM.css');