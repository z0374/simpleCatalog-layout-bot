
function reviewOrder() {

    const nome = document.getElementById("destinatario").value.trim();
    const telefone = document.getElementById("telefone").value.trim().replace(/\D/g, "");
    const rua = document.getElementById("rua").value.trim();
    const numero = document.getElementById("numero").value.trim().replace(/\D/g, "");;
    const bairro = document.getElementById("bairro").value.trim();
    const cep = document.getElementById("cep").value.trim().replace(/\D/g, "");;
    const complemento = document.getElementById("complemento").value.trim();
    const linkMapa = document.getElementById("linkMapa")?.querySelector("a")?.href || "NÃO FORNECIDO. POR FAVOR, ENVIE SUA LOCALIZAÇÃO UTILIZANDO A FUNÇÃO DO WHATSAPP.";
    const formaPagamento = document.querySelector("input[name=\'pagamento\']:checked")?.value || "Não informado";


    //Validações do formulário.
    if (linkMapa == "NÃO FORNECIDO. POR FAVOR, ENVIE SUA LOCALIZAÇÃO UTILIZANDO A FUNÇÃO DO WHATSAPP.") {
        alert("A localização deverá ser fornecida no whatsApp, ao enviar o resumo do pedido.");
        semLcl = true;
    }

    const regexNome = /^[A-Za-zÀ-ÿ\s]{3,100}$/;
    if (!regexNome.test(nome)) {
        if (nome.length < 3) {
            console.log(nome.length);
            console.log(nome);
            alert("O nome deve ter no mínimo 3 caracteres."); return;
        } else if (nome.length > 64) {
            alert("O nome deve ter no máximo 64 caracteres."); return;
        } else {
            alert("O nome não pode conter números nem símbolos."); return;
        }
    }

    const regexTel = /^\d{10,14}$/;
    if (!regexTel.test(telefone)) {
        if (telefone.length < 10) {
            alert("O telefone deve ter no mínimo 10 caracteres."); return;
        } else if (telefone.length > 14) {
            alert("O telefone deve ter no máximo 14 caracteres."); return;
        } else {
            alert("O telefone possue caracteres inválidos. Digite apenas números!"); return;
        }
    }

    const regexRua = /^[A-Za-zÀ-ÿ0-9\s\.,\-\/()]{3,64}$/;
    if (!regexRua.test(rua)) {
        if (rua.length < 3) {
            alert("A Rua deve ter no mínimo 3 caracteres."); return;
        } else if (rua.length > 64) {
            alert("A Rua deve ter no máximo 64 caracteres."); return;
        } else {
            alert("A Rua possui caracteres inválidos."); return;
        }
    }

    const regexBairro = /^[A-Za-zÀ-ÿ0-9\s\.,\-\/()]{3,64}$/;
    if (!regexBairro.test(bairro)) {
        if (bairro.length < 4) {
            alert("O bairro deve ter no mínimo 3 caracteres."); return;
        } else if (bairro.length > 64) {
            alert("O bairro deve ter no máximo 64 caracteres."); return;
        } else {
            alert("O bairro possui caracteres inválidos."); return;
        }
    }

    const regexComp = /^[A-Za-zÀ-ÿ0-9\s\.,\-\/()]{3,64}$/;
    if (!regexComp.test(complemento)) {
        if (complemento.length < 3) {
            alert("O complemento deve ter no mínimo 3 caracteres."); return;
        } else if (complemento.length > 64) {
            alert("O complemento deve ter no máximo 64 caracteres."); return;
        } else {
            alert("O complemento possui caracteres inválidos."); return;
        }
    }

    const regexCep = /^\d{5}-?\d{3}$/;
    if (!regexCep.test(cep)) {
        if (cep.length < 8) {
            alert("O cep deve ter no mínimo 8 caracteres."); return;
        } else if (cep.length > 9) {
            alert("O cep deve ter no máximo 9 caracteres."); return;
        } else {
            alert("O cep possui caracteres inválidos."); return;
        }
    }

    const regexNum = /^\d+$/;
    if (!regexNum.test(numero)) {
        if (numero.length < 8) {
            alert("O Número deve ter no mínimo 8 caracteres."); return;
        } else if (numero.length > 9) {
            alert("O Número deve ter no máximo 9 caracteres."); return;
        } else {
            alert("O Número possui caracteres inválidos."); return;
        }
    }

    if (formaPagamento == "Não informado") {
        alert("Informe uma forma de pagamento no formulário. Ou informe ao atendente após o envio do formulário."); return;
    }


    let resumo = "";
    resumo += "<h2 class=subtitulos>📋 Informações da entrega:</h2>";
    resumo += "<li class=revInfo><p>🔤 Nome: " + nome + "&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;📞 Telefone: " + telefone + " </p>";
    resumo += "<li class=revInfo><p>🛣️ Endereço: " + rua + "&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;🏠Nº " + numero + " </p>";
    resumo += "<li class=revInfo><p>🏘️ Bairro: " + bairro + "&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;🏷️ CEP: " + cep + " </p>";
    resumo += "<li class=revInfo><p>🏢 Complemento: " + complemento + "</p></li>";
    resumo += "<li class=revInfo><p>💳 Pagamento: &nbsp;&nbsp;&nbsp;<u>" + formaPagamento + "</u></p></li>";
    if (semLcl) { resumo += "<li class=revInfo><p>📍 Localização:  &nbsp;&nbsp;&nbsp;<u> NÃO FORNECIDO. FORNEÇA A LOCALIZAÇÃO NO CHAT DO WHATSAPP.</u></p></li>"; } else {
        resumo += "<li class=revInfo><p>📍 Localização: &nbsp;&nbsp;&nbsp;<a href=" + linkMapa + " target=_blank>ver no Google Maps</a></p></li>";
    }
    // Adiciona os itens da comanda
    resumo += "<h2 class=subtitulos>🧾 Itens da Comanda:</h2><br>";
    let total = 0;
    let _mensage = "";
    carrinho.forEach(item => {
        let subtotal = item.preco * item.quantidade;
        resumo += `<li class=revPratos> <p class=first>${item.nome}</p> <p class=second>- ${item.quantidade}x (R$ ${item.preco.toFixed(2)}) </p><p class=third>= R$ ${subtotal.toFixed(2)}</p></li><br>`;

        _mensage += "🍴 _*" + item.nome + "*_ | " + item.quantidade + "X (R$" + item.preco.toFixed(2) + ") = R$" + subtotal.toFixed(2) + "\n";

        total += subtotal;
    });
    resumo += `<br> <h3 class=subtitulos><strong>💰Total: R$ ${total.toFixed(2)}</strong><br></h3>`;


    // Exibe os dados de revisão
    pRevisao.innerHTML = resumo;

    // Altera a visualização dos modais saveInfo
    modalEndereco.style.display = "none";
    modalRevisao.style.display = "grid";
    modalRevisao.scrollIntoView({ behavior: "smooth" });

    mensage = "";
    if (semLcl) { mensage += "_*POR GENTILEZA NOS ENVIE SUA LOCALIZAÇÃO USANDO A FUNÇÂO DO WHATSAPP*_ \n\n"; }
    mensage += "* *📋 Informações da entrega:* *\n";
    mensage += "🔤 Nome: " + nome + "   |   📞 Telefone: " + telefone + "\n\n";
    mensage += "🛣️ Endereço: " + rua + "   |   Nº " + numero + "\n";
    mensage += "🏘️ Bairro: " + bairro + "   |   🏷️ CEP: " + cep + "\n";
    mensage += "🏢 Complemento: " + complemento + "\n";
    mensage += "💳 Pagamento:   " + formaPagamento + "\n";

    mensage += "📍 Localização:   _" + linkMapa + "_\n\n\n";

    mensage += "* *🧾 Itens da Comanda:* *\n";
    mensage += _mensage;
    mensage += "💰 Total: R$ " + total.toFixed(2) + " no " + formaPagamento;
    if (semLcl) { mensage += "\n\n\n*POR GENTILEZA NOS ENVIE SUA LOCALIZAÇÃO USANDO A FUNÇÂO DO WHATSAPP*\n\n"; }
    resumo = "";
}
