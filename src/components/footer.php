<?php

$footer[] = "
    <h2>DESENVOLVIDO POR:&nbsp;</h2>
    <a href='https://victormacedo.dev.br' target='_blank'>victor.macedo2001</a>";

$styleVar[] = "
    --colorToneFooterDarken:" . colorTone($colorP, 20, 'darken');

$style[] = file_get_contents(DIR_BASE . '/assets/css/footer.css');