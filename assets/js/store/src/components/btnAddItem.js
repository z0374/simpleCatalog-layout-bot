
function addItem(event) {
                    if (event.target.classList.contains("addItem")) {
                        const nome = event.target.dataset.nome;
                        const preco = parseFloat(event.target.dataset.preco);
                        adicionarItem(nome, preco);
                    }
                }
                