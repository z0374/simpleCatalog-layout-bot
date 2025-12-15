function salvarCarrinho() {
    localStorage.setItem("carrinho", JSON.stringify(carrinho));
}

function removerItem(nome) {
    const i = carrinho.findIndex(item => item.nome === nome);
    if (i !== -1) {
        carrinho[i].quantidade--;
        if (carrinho[i].quantidade <= 0) carrinho.splice(i, 1);
        salvarCarrinho();
        atualizarCarrinho();
    }
}

function removerTudo(nome) {
    carrinho = carrinho.filter(item => item.nome !== nome);
    salvarCarrinho();
    atualizarCarrinho();
}

function adicionarItem(nome, preco) {
                    const item = carrinho.find(item => item.nome === nome);
                    if (item) {
                        item.quantidade++;
                    } else {
                        carrinho.push({ nome, preco, quantidade: 1 });
                    }
                    salvarCarrinho();
                    atualizarCarrinho();
                }

function atualizarCarrinho() {
    document.getElementById("lista-carrinho").innerHTML = "";
    let total = 0;
    carrinho.forEach(item => {
        total += item.preco * item.quantidade;
        const li = document.createElement("li");
        li.className = "item-carrinho";
        li.innerHTML = `
                            <span class="item-nome">${item.nome}</span><br>
                            <div class="item-controls">
                                <button class="diminuir-item qntbtn" data-nome="${item.nome}">-</button>
                                <span>${item.quantidade}x</span>
                                <button class="aumentar-item qntbtn" data-nome="${item.nome}">+</button>
                                <span>R$ ${(item.preco * item.quantidade).toFixed(2)}</span>
                            </div>
                            <button class="remover-tudo" data-nome="${item.nome}">🔴</button>
                        `;
        li.querySelector(".diminuir-item").addEventListener("click", () => removerItem(item.nome));
        li.querySelector(".aumentar-item").addEventListener("click", () => adicionarItem(item.nome, item.preco));
        li.querySelector(".remover-tudo").addEventListener("click", () => removerTudo(item.nome));
        document.getElementById("lista-carrinho").appendChild(li);
    });
    document.getElementById("total-carrinho").textContent = `R$ ${total.toFixed(2)}`;
}