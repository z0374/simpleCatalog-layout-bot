
function usarLocalizacaoAtual() {
                    if (!navigator.geolocation) {
                        alert("Seu navegador não suporta geolocalização.");
                        return;
                    }
                    document.getElementById('usar_localizacao').disabled = true;
                    document.getElementById('usar_localizacao').textContent = "Obtendo localização...";
                    navigator.geolocation.getCurrentPosition(
                        function (position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            const linkMapa = `https://www.google.com/maps?q=${lat},${lng}`;
                            const linkElement = document.getElementById("linkMapa");
                            if (linkElement) {
                                linkElement.innerHTML = `📍 <a href="${linkMapa}" target="_blank">Ver no Google Maps</a>`;
                                linkElement.style.display = "block";
                            }

                            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                                .then(res => res.json())
                                .then(data => {
                                    const addr = data.address || {};
                                    document.getElementById("rua").value = addr.road || "";
                                    document.getElementById("bairro").value = addr.suburb || "";
                                    document.getElementById("numero").value = addr.house_number || "";
                                    document.getElementById("cep").value = addr.postcode || "";
                                })
                                .finally(() => {
                                    document.getElementById('usar_localizacao').disabled = false;
                                    document.getElementById('usar_localizacao').textContent = "🌍 Localização obtida!";
                                });
                        },
                        function (error) {
                            alert("Erro ao obter localização: " + error.message);
                            document.getElementById('usar_localizacao').disabled = false;
                            document.getElementById('usar_localizacao').textContent = "🌍 Usar Minha Localização Atual";
                        }
                    );
                }
