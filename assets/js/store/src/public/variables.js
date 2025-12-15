
let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
const listaCarrinho = document.getElementById("lista-carrinho");

let mensage = "";

const savedInfo = JSON.parse(localStorage.getItem("dadosUsuario"));

const camposUsuario = ["destinatario", "telefone", "rua", "numero", "bairro", "cep", "complemento", "linkMapa"];

//modals
const modalComanda = document.getElementById("modal-comanda");
const modalEndereco = document.getElementById("modal-endereco");
const modalRevisao = document.getElementById("modal-revisao");
const pRevisao = modalRevisao.querySelector("ul");

let semLcl = false;
