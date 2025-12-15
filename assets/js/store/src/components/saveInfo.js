
function saveInfo() {
    if (savedInfo) {
        camposUsuario.forEach(id => {
            const campo = document.getElementById(id);
            if (campo && savedInfo[id] && id !== "linkMapa") campo.value = savedInfo[id];
            if (campo && savedInfo[id] && id === "linkMapa") campo.innerHTML = savedInfo[id];
        });
        document.getElementById('saveInfo').checked = true;
    }

    camposUsuario.forEach(id => {
        const campo = document.getElementById(id);
        if (campo) {
            campo.addEventListener("input", function () {
                if (document.getElementById('saveInfo').checked) {
                    const dados = {};
                    camposUsuario.forEach(id => {
                        if (id == "linkMapa") { dados[id] = document.getElementById(id).innerHTML; }
                        else {
                            dados[id] = document.getElementById(id).value;
                        }
                    });
                    localStorage.setItem("dadosUsuario", JSON.stringify(dados));
                }
            });
        }
    });

    document.getElementById('saveInfo').addEventListener("change", function () {
        if (this.checked) {
            const dados = {};
            camposUsuario.forEach(id => {
                if (id == "linkMapa") {
                    dados[id] = document.getElementById(id).innerHTML;
                } else { dados[id] = document.getElementById(id).value; }
            });
            localStorage.setItem("dadosUsuario", JSON.stringify(dados));
        } else {
            localStorage.removeItem("dadosUsuario");
        }
    });
}

saveInfo();
