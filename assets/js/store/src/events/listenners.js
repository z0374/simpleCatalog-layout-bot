
document.getElementById("usar_localizacao").addEventListener("click", 
  usarLocalizacaoAtual
);

document.querySelectorAll(".addItem").forEach(element => {
  element.addEventListener("click", addItem);
});

document.querySelectorAll('.voltar').forEach(btn => {
    btn.addEventListener("click", voltarModal);
});

document.getElementById('fechar_comanda').addEventListener("click",
  fecharComanda
);

document.getElementById('btn-limpar-carrinho').addEventListener("click",
  limparCarrinho
);

document.getElementById('confirmar-pedido').addEventListener("click",
  reviewOrder
);

document.getElementById('enviar-whatsapp').addEventListener("click",
    sendWhatsapp
);