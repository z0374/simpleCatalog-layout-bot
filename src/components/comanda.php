<?php



// MODAL COMANDA : contém os items do carrinho.
$comanda = '
    <div id="modal-comanda" class="modal active">
        <h1>🧾 Resumo do pedido:</h1>
        <ul id="lista-carrinho"></ul>
        <button title="Limpar Comanda" id="btn-limpar-carrinho" class="limpar-carrinho" type="button">🗑️</button>
        <h3>Total: <p id="total-carrinho">R$00,00</p></h3>
        <button id="fechar_comanda">🛒 Confirmar e continuar</button>
    </div>
    ';

// MODAL ENDEREÇO : contém o formulário de endereço e pagamento.
$regexRua = "^[A-Za-z0-9\s.,()\"'ÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝàáâãäåçèéêëìíîïñòóôõöùúûüýÿ\/-]{3,64}$";
$comanda .= '
    <div id="modal-endereco" class="modal">
        <h1> ✨ Confirmar Pedido </h1>
        <form id="form">
            <div class="formGroup" id="localizacao">
                <button id="usar_localizacao" type="button">🌍 Usar Minha Localização Atual</button>
                <p id="linkMapa"></p>
            </div>
            <div class="formGroup" id="_nome">
                <label class="left" for="destinatario">🔤 Nome do Destinatário</label>
                <input id="destinatario" type="text" placeholder="Ex: João da Silva" pattern="[A-Za-zÀ-ÿ\s]{3,100}" required />
            </div>
            <div class="formGroup" id="_ctto">
                <label class="right" for="telefone">📞 Número para Contato</label>
                <input id="telefone" type="tel" placeholder="Ex: (62) 9 8888-8888" pattern="^\+\d{1,3}\s\d{2}\s9\d{4}-\d{4}$" minlength="17" maxlength="19" required />
            </div>
            <div class="formGroup" id="_lgdr">
                <label class="left" for="rua">🛣️ Logradouro / Rua</label>
                <input id="rua" type="text" placeholder="Ex: Rua das Flores" pattern="'.$regexRua.'" required />
            </div>
            <div class="formGroup" id="_cep">
                <label class="right" for="cep">🏷️ CEP</label>
                <input id="cep" type="text" placeholder="Ex: 12345-678" pattern="^\d{5}-?\d{3}$" required />
            </div>
            <div class="formGroup" id="_brro">
                <label class="left" for="bairro">🏘️ Bairro</label>
                <input id="bairro" type="text" placeholder="Ex: Centro" required />
            </div>
            <div class="formGroup" id="_nmro">
                <label class="right" for="numero">🏠 Número</label>
                <input id="numero" type="number" placeholder="Número da residência" required />
            </div>
            <div class="formGroup" id="_cmpm">
                <label for="complemento">🏢 Complemento</label>
                <input id="complemento" type="text" placeholder="Apto, bloco, quadra, etc." required />
            </div>
            
            <div id="metodos-pagamento" class="formGroup">
                <input type="radio" id="dinheiro" name="pagamento" value="Dinheiro" required>
                <label for="dinheiro" class="labelPag">💵 Dinheiro</label><br>
                <input type="radio" id="pix" name="pagamento" value="PIX" checked>
                <label for="pix" class="labelPag">📲 PIX</label><br>
                <input type="radio" id="debito" name="pagamento" value="Débito">
                <label for="debito" class="labelPag">🏧 Débito</label><br>
                <input type="radio" id="credito" name="pagamento" value="Crédito">
                <label for="credito" class="labelPag">💳 Crédito</label>
            </div>
        </form>
        <div class="formGroup" id="_saveInfo">
            <input type="checkbox" id="saveInfo" class="saveInfo" name="saveInfo" value="saveInfo">
            <label for="saveInfo" class="saveInfo">Quer salvar pro próximo pedido?</label>
        </div>
        <button class="voltar">⬅️ Voltar</button>
        <button id="confirmar-pedido" class="confirm-button">📝 Revisar e Enviar</button>
    </div>
';

// MODAL REVISÃO : contém o resumo do pedido e botão de envio.
$comanda .= '
    <div id="modal-revisao" class="modal">
            <h1> 😋 Revisar Pedido </h1>
            <div id="rev">
                <ul></ul>
                <div id="turnstile-widget"></div>
            </div>
            <button class="voltar">⬅️ Voltar</button>
            <button id="enviar-whatsapp" class="enviar-whatsapp">Enviar e Saborear</button>
    </div>
';
$styleVar[] = "
    --colorToneComandaLight: " . colorTone($colorP, 30, 'lighten') . ";
    --colorToneComandaDarken: " . colorTone($colorS, 51, 'darken') . ";
";
$style[] = file_get_contents(DIR_BASE . '/assets/css/comanda.css');

$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/public/variables.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/events/listenners.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/components/btnVoltarModal.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/components/clearCart.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/components/btnAddItem.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/utils/cart.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/components/btnFecharComanda.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/components/btnUseLocation.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/components/saveInfo.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/components/btnConfirmarPedido.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/components/btnSendWhatsapp.js');
$script[] = file_get_contents(DIR_BASE . '/assets/js/store/src/utils/modals.js');

$body[] = modal('comanda', $comanda, $colorP);