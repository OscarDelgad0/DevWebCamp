if(document.querySelector('#mapa')){
    // @20.6755637,-103.3622206
    const lat = 20.6755637;
    const lng = -103.3622206;
    const zoom = 16

    const map = L.map('mapa').setView([lat, lng], zoom);

L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

L.marker([lat, lng]).addTo(map)
    .bindPopup(`
        <h2 class="mapa__heading">DevWebCamp</h2>
        <p class="mapa__texto">Centro de convenciones de Guadalajara</p>
        <p class="mapa__tel">tel: 33 29202930</p>
    `)
    .openPopup();
}