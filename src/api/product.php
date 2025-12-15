<?php

// src/api/product.php (ou similar)

// 1. Injeção de Contexto e Verificação de Segurança
// As funções BRL e normalize são necessárias. getJsonData é a função de API.
// Assumindo que DIR_BASE está definido no index.php.

// Use @ para suprimir warnings caso o arquivo não exista e a biblioteca principal não esteja carregada.
@require_once DIR_BASE . '/src/config/env.php';
// Assumindo que funções globais (BRL, normalize, getJsonData, modal) são definidas na lib/index.php.
// Se não estiverem, devem ser adicionadas aqui.


if (basename(path: __FILE__) == basename(path: $_SERVER["SCRIPT_FILENAME"])) {
    http_response_code(response_code: 403);
    exit("Acesso direto proibido.");
}

// 2. Performance: Carrega o ambiente UMA VEZ
$envFile = DIR_BASE . '/src/config/.env';

try {
    loadEnv($envFile); // Carrega variáveis de ambiente (config_url, config_auth, etc.)
    $configUrl = $_ENV["config_url"] ?? '';
    $configAuth = $_ENV["config_auth"] ?? '';
    $configPage = $_ENV["config_page"] ?? null;

    // 3. A. Consulta as Categorias/Rótulos (Lista de "tipo"s)
    $dataLabelsRaw = getJsonData(
        url: $configUrl,
        parametro: ['produtos', 'categoryProductMenu'], // tbl=produtos, tipo=categoryProductMenu
        authToken: $configAuth,
        pageToken: $configPage
    );

} catch (Exception $e) {
    // Em caso de falha na leitura inicial, trata como lista vazia.
    // logError("Erro na consulta de categorias: " . $e->getMessage()); // Assumindo logError está definido
    $dataLabelsRaw = '';
}

$dataLabels = [];
if (is_string($dataLabelsRaw) && !empty($dataLabelsRaw) && strpos($dataLabelsRaw, 'D1_ERROR') === false) {
    // Separa a string de categorias [|] em um array
    $dataLabels = array_filter(explode('[|]', $dataLabelsRaw));
}

// 4. Processamento Principal dos Produtos

$_pratos = [];
$producsError = 'Erro ao consultar a base de dados: D1_ERROR: no such table: produtos: SQLITE_ERROR';

if (!empty($dataLabels)) {
    // Itera sobre cada nome de categoria
    foreach ($dataLabels as $categoryName) {

        $content = []; // Array para armazenar o HTML dos cards de produtos
        $cntSeach = []; // Array para tags de busca
        $productImg = []; // Array para imagens do slideshow
        $id = 0;
        
        // 4. B. Consulta de Produtos para a Categoria Atual
        try {
            // Consulta todos os produtos que pertencem a esta categoria
            $productsRaw = getJsonData(
                url: $configUrl,
                parametro: ['produtos', $categoryName], // tbl=produtos, tipo=$categoryName
                authToken: $configAuth,
                pageToken: $configPage
            );
        } catch (Exception $e) {
            continue; // Se falhar, pula para a próxima categoria.
        }

        $products = [];
        if (is_string($productsRaw) && strpos($productsRaw, $producsError) !== false) {
            $products = []; // Produto vazio se for erro de tabela D1
        } elseif (is_string($productsRaw)) {
            $products = array_filter(explode('[|]', trim($productsRaw, '[|]'))); // Separa produtos [|]
        }
        
        // Itera sobre cada produto (que é uma string de IDs de assets: id1,id2,id3,id4)
        foreach ($products as $rawProductAssetIds) {
            $assetIds = explode(',', $rawProductAssetIds);
            $product = []; // Detalhes do produto (Nome, Imagem URL, Descrição, Preço)
            
            // 4. C. Consulta de Detalhes (Assets)
            // Itera sobre cada ID de asset de UM produto (padrão esperado: 4 IDs)
            foreach ($assetIds as $prdId) {
                if (empty($prdId)) continue; 

                try {
                    // Consulta o valor real do asset (Nome, URL, Descrição e Preço)
                    $assetValue = getJsonData(
                        url: $configUrl,
                        parametro: ['assets', $prdId], // tbl=assets, id=prdId
                        authToken: $configAuth,
                        pageToken: $configPage
                    );
                    
                    // CORREÇÃO DE TIPAGEM: Aceita STRING OU NUMÉRICO, e converte NUMÉRICO para STRING.
                    if ((is_string($assetValue) || is_numeric($assetValue)) && !empty($assetValue) && strpos($assetValue, 'Erro') === false) {
                        
                        // ❗ Correção para evitar que o PHP converta o valor para INT
                        $valueToAdd = is_numeric($assetValue) ? (string)$assetValue : $assetValue;
                        $product[] = $valueToAdd; 
                    } else {
                        $product[] = ''; // Se falhar ou for outro tipo, insere valor vazio
                    }
                } catch (Exception $e) {
                    $product[] = '';
                }
            }

            // 5. Montagem Final e Validação de Dados
            $product = array_pad($product, 5, ''); // Garante que o array tenha 5 posições

            // Atribuição de variáveis para clareza
            $productName = $product[0];
            $productImgUrl = $product[1];
            $productDesc = $product[2];
            // Usa o índice [3] (Preço) ou o índice [4] (se o preço tiver sido empurrado)
            $productPrice = $product[3]; 
            // Apenas processa se o Nome e o Preço não estiverem vazios
            if (!empty($productName) && !empty($productPrice)) { 
                
                // Montagem do HTML
                $productImg[] = ['url' => $productImgUrl, 'image' => $productImgUrl];
                $stuff = modal('Ingredientes', $productDesc, $colorP); // Assumindo $colorP está definido
                
                $contentHTML = "<div id='card". $id++ . "' class='cards'>
                    <h3 class='pratoIMG' style='background: url({$product[1]}) no-repeat; background-size:99%; background-position:0 50%;'></h3>
                    <h1 class='name'>{$product[0]}</h1>
                    {$stuff}
                    <button class='addItem' data-nome='{$product[0]}' data-preco='{$product[3]}'>Incluir na Comanda</button>
                    <p class='preco'>" . BRL($product[3]) . "</p>
                </div>";;
                
                $content[] = $contentHTML;

//var_dump($content);
                // Montagem das Tags de Busca
                $strTag = normalize($productName) . ',' . normalize($productDesc) . ',' . normalize($productPrice);
                $cntSeach[] = ['tags' => $strTag, 'ttl' => $contentHTML, 'lgd' => '', 'cnt' => '', 'anc' => ''];
            }
        } // Fim: foreach $products (IDs de asset)

        // 6. Montagem da Categoria Final
        $_pratos[] = [
            'title' => $categoryName,
            'content' => implode('', $content)
        ];
    } // Fim: foreach $dataLabels (Categorias)
}

//var_dump($_pratos);
// Limpeza das variáveis de ambiente no final da execução global
unsetEnv($envFile); // Descomente esta linha se este for o último script PHP a ser executado.