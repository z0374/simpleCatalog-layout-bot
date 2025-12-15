
function voltarModal(){
    if (modalEndereco.style.display === "grid") {
            toggleModal(modalComanda, modalEndereco);
        } else if (modalRevisao.style.display === "grid") {
            toggleModal(modalEndereco, modalRevisao);
        }                        
}
