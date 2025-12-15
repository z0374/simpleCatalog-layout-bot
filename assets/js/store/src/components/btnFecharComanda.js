
function fecharComanda() {
        if (carrinho.length === 0) {
                            alert("Sua comanda está vazia!");
                            return;
                        }
                        toggleModal(modalEndereco, modalComanda);
                    }
                    