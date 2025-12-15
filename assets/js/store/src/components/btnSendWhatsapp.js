
function sendWhatsapp() {
    if (semLcl) { alert("A localização deverá ser fornecida no whatsApp, ao enviar o resumo do pedido."); }
    const url = "https://api.whatsapp.com/send?phone=" + tl + "&text=" + encodeURIComponent(mensage);
    console.log(mensage); console.log(url);
    window.open(url, "_blank");
}
