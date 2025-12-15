<?php
if (basename(path: __FILE__) == basename(path: $_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(response_code: 403);
    exit("Acesso direto proibido.");
}
require_once __DIR__ . "/env.php";

    function loadConfig(): void {
        $envFile = __DIR__ . "/.env";
        if (!file_exists($envFile)) {
            throw new Exception("Arquivo de configuração ausente.");
    }
    loadEnv($envFile);

    $data = getJsonData(
        url: $_ENV["config_url"] ?? '',
        parametro: ['config', 'general'],
        authToken: $_ENV["config_auth"] ?? '',
        pageToken: $_ENV["config_page"] ?? null
    );

    unsetEnv($envFile);

    $defaults = [
        "nomePage"   => "templateCatalog01-CC-BY-NC",
        "telPage"    => "(62)9 9000-0000",
        "cepPage"    => "68980-000",
        "ruaPage"    => "Rua Joaquim Caetano da Silva",
        "bairroPage" => "Centro",
        "nmrAdssPage"=> "591",
        "cidadePage" => "Oiapoque",
        "ufPage"     => "AP",
        "cmptPage"   => "Monumento Extremo Oiapoque",
        "descPage"   => "Catálogo de produtos",
        "clrpPage"   => "304d57ff",
        "clrsPage"   => "FFFFFF",
        "clrDPage"   => "f0f0f099"
    ];

    // Se $data não for string válida, transforma em string usando defaults
    if (!is_string($data)) {
        $data = implode('-|-', $defaults);
    } elseif (is_array($data)) {
        $data = implode('-|-', $data);
    } elseif (empty($data)) {
        $data = implode('-|-', $defaults);
    }

    $dataParts = explode('-|-', $data);
    $dataParts = array_pad($dataParts, count($defaults), null);

    foreach (array_keys($defaults) as $i => $key) {
        $value = $dataParts[$i] ?? $defaults[$key];
        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
}


function logError($message) {
    $logFile = __DIR__ . "/error.log";
    $date = date("Y-m-d H:i:s");
    file_put_contents($logFile, "[$date] $message\n", FILE_APPEND);
}